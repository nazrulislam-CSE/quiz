@extends('layouts.admin.app', ['pageTitle' => $pageTitle])

@section('content')

<style>
    .dash-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(0,0,0,.06);
        transition: transform .25s ease, box-shadow .25s ease;
        overflow: hidden;
        height: 100%;
        background: #fff;
    }
    .dash-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(79,70,229,.15);
    }
    .dash-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #fff;
        flex-shrink: 0;
    }
    .dash-icon.blue   { background: linear-gradient(135deg,#3b82f6,#2563eb); }
    .dash-icon.green  { background: linear-gradient(135deg,#10b981,#059669); }
    .dash-icon.orange { background: linear-gradient(135deg,#f59e0b,#ea580c); }
    .dash-icon.purple { background: linear-gradient(135deg,#8b5cf6,#7c3aed); }
    .dash-icon.pink   { background: linear-gradient(135deg,#ec4899,#db2777); }
    .dash-icon.red    { background: linear-gradient(135deg,#ef4444,#dc2626); }
    .dash-icon.cyan   { background: linear-gradient(135deg,#06b6d4,#0891b2); }
    .dash-icon.indigo { background: linear-gradient(135deg,#6366f1,#4f46e5); }
    .dash-icon.teal   { background: linear-gradient(135deg,#14b8a6,#0d9488); }
    .dash-icon.amber  { background: linear-gradient(135deg,#fbbf24,#f59e0b); }
    .dash-icon.slate  { background: linear-gradient(135deg,#64748b,#475569); }

    .dash-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .6px;
        color: #94a3b8;
        margin-bottom: 4px;
    }
    .dash-value {
        font-size: 22px;
        font-weight: 800;
        color: #1e293b;
        line-height: 1.1;
    }
    .dash-sub {
        font-size: 12px;
        color: #64748b;
        margin-top: 6px;
    }
    .section-title {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 24px 0 14px;
        padding-left: 12px;
        border-left: 4px solid #4f46e5;
    }
</style>

<div class="container-fluid py-3">

    {{-- ============ HEADER ============ --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-light">Welcome back, {{ Auth::user()->full_name ?? 'Admin' }} 👋</h4>
            <p class="text-light small mb-0">Here's your business overview</p>
        </div>
        <small class="text-light">
            <i class="fas fa-calendar-alt"></i> {{ now()->format('l, d M Y') }}
        </small>
    </div>

    {{-- ============================================================
         SECTION 1: USERS
    ============================================================ --}}
    <h6 class="section-title text-light"><i class="fas fa-users text-light"></i> Users Overview</h6>
    <div class="row g-3 mb-3">

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon blue"><i class="fas fa-users"></i></div>
                        <div>
                            <div class="dash-label">Total Users</div>
                            <div class="dash-value">{{ number_format($totalUsers) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">
                        <span class="text-success">Active: {{ number_format($activeUsers) }}</span>
                        ·
                        <span class="text-danger">Inactive: {{ number_format($inactiveUsers) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon green"><i class="fas fa-user-check"></i></div>
                        <div>
                            <div class="dash-label">Active Users</div>
                            <div class="dash-value">{{ number_format($activeUsers) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">
                        {{ $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100, 1) : 0 }}% of total
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon red"><i class="fas fa-user-slash"></i></div>
                        <div>
                            <div class="dash-label">Inactive Users</div>
                            <div class="dash-value">{{ number_format($inactiveUsers) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">Need attention</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon indigo"><i class="fas fa-wallet"></i></div>
                        <div>
                            <div class="dash-label">Refer Balance</div>
                            <div class="dash-value">৳{{ number_format($totalReferBalance, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">All users income wallet</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         SECTION 2: SALES
    ============================================================ --}}
    <h6 class="section-title"><i class="fas fa-chart-line text-success"></i> Sales Overview</h6>
    <div class="row g-3 mb-3">

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon orange"><i class="fas fa-box-open"></i></div>
                        <div>
                            <div class="dash-label">Product Sales</div>
                            <div class="dash-value">৳{{ number_format($totalProductSales, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">
                        <i class="fas fa-shopping-bag"></i> {{ number_format($totalProductOrders) }} orders
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon cyan"><i class="fas fa-book-open"></i></div>
                        <div>
                            <div class="dash-label">Book Sales</div>
                            <div class="dash-value">৳{{ number_format($totalBookSales, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">
                        <i class="fas fa-book"></i> {{ number_format($totalBookOrders) }} orders
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon pink"><i class="fas fa-graduation-cap"></i></div>
                        <div>
                            <div class="dash-label">Exam Sales</div>
                            <div class="dash-value">৳{{ number_format($totalExamSales, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">
                        <i class="fas fa-book-reader"></i> {{ number_format($totalExamOrders) }} orders
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon amber"><i class="fas fa-battery-full"></i></div>
                        <div>
                            <div class="dash-label">Total Recharge</div>
                            <div class="dash-value">৳{{ number_format($totalRecharge, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">
                        <i class="fas fa-check-circle"></i> {{ number_format($totalRechargeCount) }} requests
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         SECTION 3: COMMISSION & REFERRAL
    ============================================================ --}}
    <h6 class="section-title"><i class="fas fa-hand-holding-usd text-warning"></i> Commission & Referral</h6>
    <div class="row g-3 mb-3">

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon purple"><i class="fas fa-box"></i></div>
                        <div>
                            <div class="dash-label">Product Commission</div>
                            <div class="dash-value">৳{{ number_format($totalProductCommission, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">Distributed to referrers</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon teal"><i class="fas fa-book"></i></div>
                        <div>
                            <div class="dash-label">Book Commission</div>
                            <div class="dash-value">৳{{ number_format($totalBookCommission, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">Distributed to referrers</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon indigo"><i class="fas fa-share-alt"></i></div>
                        <div>
                            <div class="dash-label">Exam Commission</div>
                            <div class="dash-value">৳{{ number_format($totalExamCommission, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">Distributed to referrers</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon slate"><i class="fas fa-sitemap"></i></div>
                        <div>
                            <div class="dash-label">Refer Count</div>
                            <div class="dash-value">{{ number_format($totalReferCount) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">Total: ৳{{ number_format($totalReferAmount, 0) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         SECTION 4: WITHDRAW & BALANCE
    ============================================================ --}}
    <h6 class="section-title"><i class="fas fa-money-check-alt text-danger"></i> Withdraw & Balance</h6>
    <div class="row g-3 mb-3">

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon red"><i class="fas fa-money-check-alt"></i></div>
                        <div>
                            <div class="dash-label">Total Withdraw</div>
                            <div class="dash-value">৳{{ number_format($totalWithdraw, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">Approved withdrawals</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon amber"><i class="fas fa-hourglass-half"></i></div>
                        <div>
                            <div class="dash-label">Withdraw Pending</div>
                            <div class="dash-value">৳{{ number_format($withdrawPending, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">Need approval</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon blue"><i class="fas fa-list"></i></div>
                        <div>
                            <div class="dash-label">Total Balance Requests</div>
                            <div class="dash-value">৳{{ number_format($totalBalanceRequest, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">
                        Pending: ৳{{ number_format($pendingBalanceRequest, 0) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon green"><i class="fas fa-check-circle"></i></div>
                        <div>
                            <div class="dash-label">Approved Balance</div>
                            <div class="dash-value">৳{{ number_format($approvedBalanceRequest, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">Approved requests</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         SECTION 5: TRANSACTIONS & TRANSFERS
    ============================================================ --}}
    <h6 class="section-title"><i class="fas fa-exchange-alt text-info"></i> Transactions</h6>
    <div class="row g-3 mb-3">

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon cyan"><i class="fas fa-receipt"></i></div>
                        <div>
                            <div class="dash-label">Total Transactions</div>
                            <div class="dash-value">{{ number_format($totalTransactions) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">Success only</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon green"><i class="fas fa-arrow-down"></i></div>
                        <div>
                            <div class="dash-label">Total Income</div>
                            <div class="dash-value">৳{{ number_format($totalIncome, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">Purchase transactions</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon indigo"><i class="fas fa-arrow-up"></i></div>
                        <div>
                            <div class="dash-label">Referral Distributed</div>
                            <div class="dash-value">৳{{ number_format($totalReferral, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">Commission paid out</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="dash-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="dash-icon amber"><i class="fas fa-paper-plane"></i></div>
                        <div>
                            <div class="dash-label">Balance Transfers</div>
                            <div class="dash-value">৳{{ number_format($totalBalanceTransfer, 0) }}</div>
                        </div>
                    </div>
                    <div class="dash-sub">{{ number_format($totalBalanceTransferCount) }} transfers</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         SECTION 6: CONTENT & ACADEMIC
    ============================================================ --}}
    <h6 class="section-title"><i class="fas fa-book text-primary"></i> Content & Academic</h6>
    <div class="row g-3 mb-3">

        <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="dash-card">
                <div class="card-body text-center">
                    <div class="dash-icon blue mx-auto mb-2"><i class="fas fa-question-circle"></i></div>
                    <div class="dash-label">Total MCQs</div>
                    <div class="dash-value">{{ number_format($totalMcqs) }}</div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="dash-card">
                <div class="card-body text-center">
                    <div class="dash-icon green mx-auto mb-2"><i class="fas fa-university"></i></div>
                    <div class="dash-label">Admissions</div>
                    <div class="dash-value">{{ number_format($totalAdmissions) }}</div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="dash-card">
                <div class="card-body text-center">
                    <div class="dash-icon purple mx-auto mb-2"><i class="fas fa-info-circle"></i></div>
                    <div class="dash-label">Admission Info</div>
                    <div class="dash-value">{{ number_format($totalAdmissionInfos) }}</div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="dash-card">
                <div class="card-body text-center">
                    <div class="dash-icon orange mx-auto mb-2"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="dash-label">Branches</div>
                    <div class="dash-value">{{ number_format($totalBranches) }}</div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="dash-card">
                <div class="card-body text-center">
                    <div class="dash-icon amber mx-auto mb-2"><i class="fas fa-trophy"></i></div>
                    <div class="dash-label">Ranks</div>
                    <div class="dash-value">{{ number_format($totalRanks) }}</div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="dash-card">
                <div class="card-body text-center">
                    <div class="dash-icon teal mx-auto mb-2"><i class="fas fa-building"></i></div>
                    <div class="dash-label">Departments</div>
                    <div class="dash-value">{{ number_format($totalDepartments) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         SECTION 7: RECENT ORDERS
    ============================================================ --}}
    <h6 class="section-title"><i class="fas fa-clock text-warning"></i> Recent Activity</h6>
    <div class="row g-3">

        {{-- Recent Product Orders --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fas fa-box text-warning"></i> Recent Product Orders</h6>
                    <a href="{{ route('admin.eproduct.order.index') }}" class="small text-decoration-none">View All →</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr><th class="ps-3">Product</th><th>Amount</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($recentProductOrders as $order)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="small fw-semibold">{{ Str::limit($order->eproduct->product_name ?? 'N/A', 25) }}</div>
                                            <div class="text-muted" style="font-size:11px;">{{ $order->buyer_name }}</div>
                                        </td>
                                        <td class="fw-bold" style="color:#ea580c;">৳{{ number_format($order->paid_amount, 0) }}</td>
                                        <td>
                                            @if ($order->payment_status === 'paid')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:10px;">Paid</span>
                                            @elseif ($order->payment_status === 'pending')
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle" style="font-size:10px;">Pending</span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size:10px;">{{ ucfirst($order->payment_status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted small py-3">No orders yet</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Book Orders --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fas fa-book text-primary"></i> Recent Book Orders</h6>
                    <a href="{{ route('admin.ebook.order.index') }}" class="small text-decoration-none">View All →</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr><th class="ps-3">Book</th><th>Amount</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($recentBookOrders as $order)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="small fw-semibold">{{ Str::limit($order->ebook->book_name ?? 'N/A', 25) }}</div>
                                            <div class="text-muted" style="font-size:11px;">{{ $order->buyer_name }}</div>
                                        </td>
                                        <td class="fw-bold text-primary">৳{{ number_format($order->paid_amount, 0) }}</td>
                                        <td>
                                            @if ($order->payment_status === 'paid')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:10px;">Paid</span>
                                            @elseif ($order->payment_status === 'pending')
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle" style="font-size:10px;">Pending</span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size:10px;">{{ ucfirst($order->payment_status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted small py-3">No orders yet</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Course Orders --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fas fa-graduation-cap text-pink"></i> Recent Course Orders</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr><th class="ps-3">Course</th><th>Amount</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($recentCourseOrders as $order)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="small fw-semibold">{{ Str::limit($order->course->title ?? 'N/A', 25) }}</div>
                                            <div class="text-muted" style="font-size:11px;">{{ $order->buyer_name }}</div>
                                        </td>
                                        <td class="fw-bold text-pink">৳{{ number_format($order->paid_amount, 0) }}</td>
                                        <td>
                                            @if ($order->payment_status === 'paid')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:10px;">Paid</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle" style="font-size:10px;">{{ ucfirst($order->payment_status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted small py-3">No orders yet</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Users --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fas fa-user-plus text-success"></i> Recent Users</h6>
                    <a href="javascript:;" onclick="comingSoon();" class="small text-decoration-none">View All →</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr><th class="ps-3">User</th><th>Phone</th><th>Joined</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($recentUsers as $user)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="small fw-semibold">{{ $user->full_name ?? 'N/A' }}</div>
                                            <div class="text-muted" style="font-size:11px;">{{ $user->email ?? '' }}</div>
                                        </td>
                                        <td class="small">{{ $user->phone ?? '—' }}</td>
                                        <td class="small text-muted">{{ $user->created_at->format('d M, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted small py-3">No users yet</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection