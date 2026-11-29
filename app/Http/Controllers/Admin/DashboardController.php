<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\AdmissionInfo;
use App\Models\BalanceRequest;
use App\Models\BalanceTransfer;
use App\Models\BookOrder;
use App\Models\Branch;
use App\Models\Commission;
use App\Models\CourseOrder;
use App\Models\Department;
use App\Models\EproductOrder;
use App\Models\Generation;
use App\Models\Mcq;
use App\Models\Rank;
use App\Models\Recharge;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Withdraw;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $pageTitle = 'Dashboard';
        $settings  = Setting::latest()->get();

        /* ============================================================
           USER STATS
        ============================================================ */
        $totalUsers    = User::count();
        $activeUsers   = User::where('status', 1)->count();
        $inactiveUsers = User::where('status', 0)->count();

        /* ============================================================
           PRODUCT SALES
        ============================================================ */
        $totalProductSales = EproductOrder::where('payment_status', 'paid')
            ->sum('paid_amount');

        $totalProductCommission = Transaction::where('out', 'referral')
            ->where('status', 'success')
            ->where('purpose', 'like', '%Eproduct%')
            ->sum('amount');

        $totalProductOrders = EproductOrder::where('payment_status', 'paid')->count();

        /* ============================================================
           BOOK SALES
        ============================================================ */
        $totalBookSales = BookOrder::where('payment_status', 'paid')
            ->sum('paid_amount');

        $totalBookCommission = Transaction::where('out', 'referral')
            ->where('status', 'success')
            ->where('purpose', 'like', '%Book%Commission%')
            ->sum('amount');

        $totalBookOrders = BookOrder::where('payment_status', 'paid')->count();

        /* ============================================================
           EXAM / COURSE SALES
        ============================================================ */
        $totalExamSales = CourseOrder::where('payment_status', 'paid')
            ->sum('paid_amount');

        $totalExamCommission = Transaction::where('out', 'referral')
            ->where('status', 'success')
            ->where('purpose', 'like', '%Course%Commission%')
            ->sum('amount');

        $totalExamOrders = CourseOrder::where('payment_status', 'paid')->count();

        /* ============================================================
           REFER / COMMISSION
        ============================================================ */
        $totalReferBalance = User::sum('income_wallet');
        $totalReferCount   = Generation::where('status', 1)->count();
        $totalReferAmount  = Generation::where('status', 1)->sum('commission');

        /* ============================================================
           WITHDRAW
        ============================================================ */
        $totalWithdraw = 0;
        if (class_exists(Withdraw::class)) {
            $totalWithdraw = Withdraw::where('status', 'approve')->sum('amount');
        }

        $withdrawPending = 0;
        if (class_exists(Withdraw::class)) {
            $withdrawPending = Withdraw::where('status', 'pending')->sum('amount');
        }

        /* ============================================================
           RECHARGE / BALANCE REQUEST
        ============================================================ */
        $totalRecharge = BalanceRequest::where('status', 'approved')
            ->sum('amount');

        $totalRechargePaid = BalanceRequest::where('payment_status', 'paid')
            ->sum('amount');

        $totalBalanceRequest    = BalanceRequest::sum('amount');
        $approvedBalanceRequest = BalanceRequest::where('status', 'approved')->sum('amount');
        $pendingBalanceRequest  = BalanceRequest::where('status', 'pending')->sum('amount');

        $totalRechargeCount = Recharge::where('status', 'success')->count();
        $totalRechargeAmount = Recharge::where('status', 'success')->sum('amount');

        /* ============================================================
           BALANCE TRANSFER
        ============================================================ */
        $totalBalanceTransfer = BalanceTransfer::where('status', 'success')
            ->sum('amount');

        $totalBalanceTransferCount = BalanceTransfer::where('status', 'success')->count();

        /* ============================================================
           TRANSACTION SUMMARY
        ============================================================ */
        $totalTransactions = Transaction::where('status', 'success')->count();
        $totalIncome       = Transaction::where('status', 'success')->where('out', 'in')->sum('amount');
        $totalReferral     = Transaction::where('status', 'success')->where('out', 'referral')->sum('amount');

        /* ============================================================
           MCQs / ADMISSIONS / RANKS
        ============================================================ */
        $totalMcqs       = Mcq::count();
        $totalAdmissions = Admission::where('status', 1)->count();
        $totalAdmissionInfos = AdmissionInfo::where('status', 1)->count();
        $totalBranches   = Branch::where('status', 1)->count();
        $totalRanks      = Rank::where('status', 1)->count();
        $totalDepartments = Department::where('status', 1)->count();

        /* ============================================================
           RECENT DATA
        ============================================================ */
        $recentProductOrders = EproductOrder::with('eproduct')->latest()->take(5)->get();
        $recentBookOrders    = BookOrder::with('ebook')->latest()->take(5)->get();
        $recentCourseOrders  = CourseOrder::with('course')->latest()->take(5)->get();
        $recentUsers         = User::latest()->take(5)->get();
        $recentBalanceRequests = BalanceRequest::with('user')->latest()->take(5)->get();

        /* ============================================================
           CHART DATA (Last 7 days revenue)
        ============================================================ */
        $chartDays = [];
        $chartProduct = [];
        $chartBook = [];
        $chartCourse = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartDays[] = $date->format('d M');

            $chartProduct[] = (float) EproductOrder::where('payment_status', 'paid')
                ->whereDate('paid_at', $date)->sum('paid_amount');

            $chartBook[] = (float) BookOrder::where('payment_status', 'paid')
                ->whereDate('paid_at', $date)->sum('paid_amount');

            $chartCourse[] = (float) CourseOrder::where('payment_status', 'paid')
                ->whereDate('paid_at', $date)->sum('paid_amount');
        }

        return view('admin.dashboard.index', compact(
            'pageTitle',
            'settings',
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'totalProductSales',
            'totalProductCommission',
            'totalProductOrders',
            'totalBookSales',
            'totalBookCommission',
            'totalBookOrders',
            'totalExamSales',
            'totalExamCommission',
            'totalExamOrders',
            'totalReferBalance',
            'totalReferCount',
            'totalReferAmount',
            'totalWithdraw',
            'withdrawPending',
            'totalRecharge',
            'totalRechargePaid',
            'totalBalanceRequest',
            'approvedBalanceRequest',
            'pendingBalanceRequest',
            'totalRechargeCount',
            'totalRechargeAmount',
            'totalBalanceTransfer',
            'totalBalanceTransferCount',
            'totalTransactions',
            'totalIncome',
            'totalReferral',
            'totalMcqs',
            'totalAdmissions',
            'totalAdmissionInfos',
            'totalBranches',
            'totalRanks',
            'totalDepartments',
            'recentProductOrders',
            'recentBookOrders',
            'recentCourseOrders',
            'recentUsers',
            'recentBalanceRequests',
            'chartDays',
            'chartProduct',
            'chartBook',
            'chartCourse'
        ));
    }
}