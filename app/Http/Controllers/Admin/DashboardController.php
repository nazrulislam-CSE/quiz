<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\BalanceRequest;
use App\Models\BalanceTransfer;
use App\Models\BookOrder;
use App\Models\CourseOrder;
use App\Models\Ebook;
use App\Models\Eproduct;
use App\Models\EproductOrder;
use App\Models\Mcq;
use App\Models\Rank;
use App\Models\Recharge;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Withdraw;
use App\Models\Commission;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $pageTitle = 'Dashboard';
        $settings  = Setting::latest()->get();

        /* ============================================================
           1. BOOK SECTION
        ============================================================ */
        $totalBooks      = Ebook::where('status', 'active')->count();
        $totalBookSales  = BookOrder::where('payment_status', 'paid')->sum('paid_amount');
        $totalBookOrders = BookOrder::where('payment_status', 'paid')->count();

        // Actual Commission Distributed
        $bookCommission = Transaction::where('out', 'referral')
            ->where('status', 'success')
            ->where('purpose', 'like', '%Book%Commission%')
            ->sum('amount');

        // Expected Commission (প্রতিটি order এর ebook->commission)
        $bookExpectedCommission = 0;
        foreach (BookOrder::where('payment_status', 'paid')->with('ebook')->get() as $order) {
            if ($order->ebook) {
                $bookExpectedCommission += (float) $order->ebook->commission;
            }
        }

        // Paid = Actual Distributed (বিতরণ হয়েছে)
        $bookPaidCommission = $bookCommission;

        // Flash = Expected − Actual (লেভেল খালি থাকলে যা বাকি)
        $bookFlash = max(0, $bookExpectedCommission - $bookCommission);

        /* ============================================================
           2. PRODUCT SECTION
        ============================================================ */
        $totalProducts      = Eproduct::where('status', 'active')->count();
        $totalProductSales  = EproductOrder::where('payment_status', 'paid')->sum('paid_amount');
        $totalProductOrders = EproductOrder::where('payment_status', 'paid')->count();

        $productCommission = Transaction::where('out', 'referral')
            ->where('status', 'success')
            ->where('purpose', 'like', '%Eproduct%')
            ->sum('amount');

        $productExpectedCommission = 0;
        foreach (EproductOrder::where('payment_status', 'paid')->with('eproduct')->get() as $order) {
            if ($order->eproduct) {
                $productExpectedCommission += (float) $order->eproduct->commission;
            }
        }

        $productPaidCommission = $productCommission;
        $productFlash = max(0, $productExpectedCommission - $productCommission);

      /* ============================================================
        3. USER SECTION
        ============================================================ */

        $totalUsers = User::count();

        // Active User: Minimum 100 Taka Successful Deposit
        $activeUsers = User::where('status', 1)
            ->whereIn('id', Transaction::where('status', 'success')
                ->where('out', 'in')
                ->where('purpose', 'EPS Balance Deposit')
                ->where('amount', '>=', 100)
                ->distinct()
                ->pluck('user_id'))
            ->count();

        $inactiveUsers = $totalUsers - $activeUsers;


        // Total EPS Balance Deposit
        $totalUserPayment = Transaction::where('status', 'success')
            ->where('out', 'in')
            ->where('purpose', 'EPS Balance Deposit')
            ->sum('amount');


        // Dynamic Commission Percentage
        $commissionRate = Commission::selectRaw('
            COALESCE(SUM(refer1), 0) +
            COALESCE(SUM(refer2), 0) +
            COALESCE(SUM(refer3), 0) as total
        ')->value('total') ?? 0;


        // Total Refer Balance
        $userTotalCommission = ($totalUserPayment * $commissionRate) / 100;


        // Paid Commission: All Referral Levels
        $userPaidCommission = Transaction::where('status', 'success')
            ->where('out', 'referral')
            ->whereIn('purpose', [
                'Direct Referral Commission',
                '1st Generation Referral Commission',
                '2nd Generation Referral Commission',
            ])
            ->sum('amount');


        // Company Profit / Flash
        $userFlash = max(0, $userTotalCommission - $userPaidCommission);
        /* ============================================================
           4. DEPOSIT SECTION
        ============================================================ */
        $totalDeposit      = BalanceRequest::where('status', 'approved')->sum('amount');
        $totalDepositCount = BalanceRequest::where('status', 'approved')->count();

        $depositCommission = Transaction::where('out', 'referral')
            ->where('status', 'success')
            ->where('purpose', 'like', '%Recharge%')
            ->sum('amount');

        $depositPaidCommission = $depositCommission;

        // Expected = Deposit × 20% (company profit rule)
        $depositExpectedCommission = $totalDeposit * 0.20;
        $depositFlash = max(0, $depositExpectedCommission - $depositCommission);

        /* ============================================================
           5. COURSE SECTION
        ============================================================ */
        $totalCourseSales  = CourseOrder::where('payment_status', 'paid')->count();
        $totalCourseAmount = CourseOrder::where('payment_status', 'paid')->sum('paid_amount');

        $courseCommission = Transaction::where('out', 'referral')
            ->where('status', 'success')
            ->where('purpose', 'like', '%Course%Commission%')
            ->sum('amount');

        $coursePaidCommission = $courseCommission;

        // Expected = Course Price × 35% (Buyer 20% + Direct 10% + 1st Gen 5%)
        $courseExpectedCommission = 0;
        foreach (CourseOrder::where('payment_status', 'paid')->with('course')->get() as $order) {
            if ($order->course) {
                $coursePrice = (float) ($order->course->discount_price ?? $order->course->price);
                $courseExpectedCommission += $coursePrice * 0.35;
            }
        }

        $courseFlash = max(0, $courseExpectedCommission - $courseCommission);

        /* ============================================================
           6. TOP UP SECTION
        ============================================================ */
        $totalTopUp       = Recharge::where('status', 'success')->count();
        $totalTopUpAmount = Recharge::where('status', 'success')->sum('amount');

        $topUpCommission = Transaction::where('out', 'deposit')
            ->where('status', 'success')
            ->where('purpose', 'like', '%Recharge%')
            ->sum('amount');

        $topUpPaidCommission = $topUpCommission;

        // Expected = 5% of top up amount
        $topUpExpectedCommission = $totalTopUpAmount * 0.05;
        $topUpFlash = max(0, $topUpExpectedCommission - $topUpCommission);

        /* ============================================================
           7. WITHDRAW SECTION
        ============================================================ */
        $totalWithdrawApproved = Withdraw::where('status', 'approve')->sum('amount');
        $totalWithdrawPending  = Withdraw::where('status', 'pending')->sum('amount');
        $totalWithdrawRejected = Withdraw::where('status', 'rejected')->sum('amount');
        $totalWithdrawCount    = Withdraw::where('status', 'approve')->count();
        $totalWithdrawRequests = Withdraw::count();

        // Withdraw Flash = Refer Balance − Withdraw Approved
        $withdrawFlash = max(0, $userTotalCommission - $totalWithdrawApproved);

        /* ============================================================
           OTHER STATS
        ============================================================ */
        $totalBalanceTransfer = BalanceTransfer::where('status', 'success')->sum('amount');
        $totalTransactions    = Transaction::where('status', 'success')->count();
        $totalMcqs            = Mcq::count();
        $totalAdmissions      = Admission::where('status', 1)->count();
        $totalRanks           = Rank::where('status', 1)->count();

        /* ============================================================
           RECENT DATA
        ============================================================ */
        $recentBookOrders    = BookOrder::with('ebook')->latest()->take(5)->get();
        $recentProductOrders = EproductOrder::with('eproduct')->latest()->take(5)->get();
        $recentCourseOrders  = CourseOrder::with('course')->latest()->take(5)->get();
        $recentUsers         = User::latest()->take(5)->get();
        $recentWithdraws     = Withdraw::with('user')->latest()->take(5)->get();

        return view('admin.dashboard.index', compact(
            'pageTitle', 'settings',

            // Book
            'totalBooks', 'totalBookSales', 'totalBookOrders',
            'bookCommission', 'bookExpectedCommission', 'bookPaidCommission', 'bookFlash',

            // Product
            'totalProducts', 'totalProductSales', 'totalProductOrders',
            'productCommission', 'productExpectedCommission', 'productPaidCommission', 'productFlash',

            // User
            'totalUsers', 'activeUsers', 'inactiveUsers',
            'totalUserPayment', 'userTotalCommission', 'userPaidCommission', 'userFlash',

            // Deposit
            'totalDeposit', 'totalDepositCount',
            'depositCommission', 'depositExpectedCommission', 'depositPaidCommission', 'depositFlash',

            // Course
            'totalCourseSales', 'totalCourseAmount',
            'courseCommission', 'courseExpectedCommission', 'coursePaidCommission', 'courseFlash',

            // Top Up
            'totalTopUp', 'totalTopUpAmount',
            'topUpCommission', 'topUpExpectedCommission', 'topUpPaidCommission', 'topUpFlash',

            // Withdraw
            'totalWithdrawApproved', 'totalWithdrawPending', 'totalWithdrawRejected',
            'totalWithdrawCount', 'totalWithdrawRequests', 'withdrawFlash',

            // Others
            'totalBalanceTransfer', 'totalTransactions',
            'totalMcqs', 'totalAdmissions', 'totalRanks',
            'recentBookOrders', 'recentProductOrders',
            'recentCourseOrders', 'recentUsers', 'recentWithdraws'
        ));
    }
}