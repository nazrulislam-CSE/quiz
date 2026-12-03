@extends('layouts.admin.app', ['pageTitle' => $pageTitle])

@section('content')

<style>
    .overview-card {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 20px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 5px 20px rgba(30, 50, 90, 0.06);
        transition: all .3s ease;
    }

    .overview-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(30, 50, 90, 0.12);
    }

    .overview-header {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 17px 20px;
    }

    .overview-icon {
        width: 58px;
        height: 58px;
        min-width: 58px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        color: #fff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .12);
    }

    .overview-title {
        font-size: 20px;
        font-weight: 800;
        color: #17243b;
        margin: 0;
    }

    .overview-body {
        display: flex;
        padding: 15px;
        gap: 12px;
        min-height: 175px;
    }

    .overview-details {
        flex: 1;
        min-width: 0;
    }

    .overview-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding: 7px 3px;
        border-bottom: 1px dashed #e9edf3;
        font-size: 14px;
    }

    .overview-row:last-child {
        border-bottom: none;
    }

    .overview-label {
        color: #536176;
        font-weight: 600;
    }

    .overview-value {
        color: #17243b;
        font-weight: 800;
        text-align: right;
        white-space: nowrap;
    }

    .flash-box {
        width: 130px;
        min-width: 130px;
        border-radius: 15px;
        background: linear-gradient(145deg, #fff8c7, #ffdb70);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 12px 8px;
        border: 1px solid #ffe39a;
    }

    .flash-title {
        font-size: 16px;
        font-weight: 900;
        color: #453400;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .flash-icon {
        font-size: 34px;
        color: #f59e0b;
        margin: 4px 0;
    }

    .flash-amount {
        font-size: 17px;
        font-weight: 900;
        color: #302400;
        text-align: center;
        white-space: nowrap;
    }

    .flash-subtitle {
        font-size: 10px;
        color: #7a5a00;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-top: 3px;
        font-weight: 700;
    }

    /* Themes */
    .theme-blue .overview-header {
        background: linear-gradient(110deg, #d9eaff, #a8d1ff);
    }

    .theme-blue .overview-icon {
        background: linear-gradient(135deg, #0875ed, #1648ae);
    }

    .theme-blue {
        border-bottom: 4px solid #2196f3;
    }

    .theme-green .overview-header {
        background: linear-gradient(110deg, #d6f9ed, #b3eddd);
    }

    .theme-green .overview-icon {
        background: linear-gradient(135deg, #13c879, #008c4e);
    }

    .theme-green {
        border-bottom: 4px solid #20c997;
    }

    .theme-purple .overview-header {
        background: linear-gradient(110deg, #eee1ff, #d8c2ff);
    }

    .theme-purple .overview-icon {
        background: linear-gradient(135deg, #a855f7, #6415b8);
    }

    .theme-purple {
        border-bottom: 4px solid #a855f7;
    }

    .theme-cyan .overview-header {
        background: linear-gradient(110deg, #d5f7ff, #b1eaf5);
    }

    .theme-cyan .overview-icon {
        background: linear-gradient(135deg, #16b9d5, #087c9f);
    }

    .theme-cyan {
        border-bottom: 4px solid #17c1d9;
    }

    .theme-teal .overview-header {
        background: linear-gradient(110deg, #d4f8ed, #b0eadc);
    }

    .theme-teal .overview-icon {
        background: linear-gradient(135deg, #18b99c, #087c70);
    }

    .theme-teal {
        border-bottom: 4px solid #16b99c;
    }

    .theme-pink .overview-header {
        background: linear-gradient(110deg, #fbe0f4, #edc5ed);
    }

    .theme-pink .overview-icon {
        background: linear-gradient(135deg, #d946ef, #9411a4);
    }

    .theme-pink {
        border-bottom: 4px solid #e83eaa;
    }

    .theme-red .overview-header {
        background: linear-gradient(110deg, #ffe0e0, #ffc5c5);
    }

    .theme-red .overview-icon {
        background: linear-gradient(135deg, #ef4444, #b91c1c);
    }

    .theme-red {
        border-bottom: 4px solid #ef4444;
    }

    .dashboard-footer {
        background: linear-gradient(100deg, #dceaff, #c3d7ff);
        border-radius: 16px;
        padding: 17px;
        text-align: center;
        margin-top: 25px;
        color: #173a80;
        font-size: 22px;
        font-weight: 800;
    }

    .dashboard-footer i {
        margin-right: 10px;
        color: #164da7;
    }

    @media(max-width: 576px) {
        .overview-header {
            padding: 14px;
        }

        .overview-title {
            font-size: 17px;
        }

        .overview-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            font-size: 21px;
        }

        .overview-body {
            padding: 10px;
            gap: 7px;
            flex-direction: column;
        }

        .overview-row {
            font-size: 12px;
        }

        .flash-box {
            width: 100%;
            min-width: 100%;
        }

        .flash-title,
        .flash-amount {
            font-size: 16px;
        }

        .flash-icon {
            font-size: 30px;
        }

        .dashboard-footer {
            font-size: 16px;
        }
    }
</style>

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-light">Welcome back, {{ Auth::user()->full_name ?? 'Admin' }} 👋</h4>
            <p class="text-light small mb-0">Here's your business overview</p>
        </div>
        <small class="text-light">
            <i class="fas fa-calendar-alt"></i> {{ now()->format('l, d M Y') }}
        </small>
    </div>

    <div class="row g-4">



        {{-- 1. BOOK SECTION --}}
        <div class="col-12 col-xl-6">
            <div class="overview-card theme-blue">

                <div class="overview-header">
                    <div class="overview-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h5 class="overview-title">1. Book Section</h5>
                </div>

                <div class="overview-body">

                    <div class="overview-details">

                        {{-- Total Book --}}
                        <div class="overview-row">
                            <span class="overview-label">Total Book</span>
                            <span class="overview-value">
                                {{ number_format($totalBooks) }}
                            </span>
                        </div>

                        {{-- Total Book Sales --}}
                        <div class="overview-row">
                            <span class="overview-label">Total Book Sales</span>
                            <span class="overview-value">
                                ৳ {{ number_format($totalBookSales, 2) }}
                            </span>
                        </div>

                        {{-- Total Orders --}}
                        <div class="overview-row">
                            <span class="overview-label">Total Orders</span>
                            <span class="overview-value">
                                {{ number_format($totalBookOrders) }}
                            </span>
                        </div>

                        {{-- Total Commission --}}
                        <div class="overview-row">
                            <span class="overview-label">Total Commission</span>
                            <span class="overview-value text-success">
                                ৳ {{ number_format($bookTotalCommission, 2) }}
                            </span>
                        </div>

                        {{-- Paid Commission --}}
                        <div class="overview-row">
                            <span class="overview-label">Paid Commission</span>
                            <span class="overview-value text-primary">
                                ৳ {{ number_format($bookPaidCommission, 2) }}
                            </span>
                        </div>

                        {{-- Company Profit --}}
                        <div class="overview-row">
                            <span class="overview-label">Company Profit</span>
                            <span class="overview-value text-success">
                                ৳ {{ number_format($bookCompanyProfit, 2) }}
                            </span>
                        </div>

                        {{-- Book Net Cost --}}
                        <div class="overview-row">
                            <span class="overview-label">Book Net Cost</span>
                            <span class="overview-value text-primary">
                                ৳ {{ number_format($bookNetCost, 2) }}
                            </span>
                        </div>

                    </div>

                    {{-- Flash --}}
                    <div class="flash-box">
                        <div class="flash-title">
                            Flash
                        </div>

                        <i class="fas fa-bolt flash-icon"></i>

                        <div class="flash-amount">
                            ৳ {{ number_format($bookFlash, 2) }}
                        </div>
                    </div>

                </div>
            </div>
        </div>



        {{-- 2. PRODUCT SECTION --}}
        <div class="col-12 col-xl-6">
            <div class="overview-card theme-green">

                <div class="overview-header">
                    <div class="overview-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h5 class="overview-title">2. Product Section</h5>
                </div>

                <div class="overview-body">

                    <div class="overview-details">

                        {{-- Total Product --}}
                        <div class="overview-row">
                            <span class="overview-label">Total Product</span>
                            <span class="overview-value">
                                {{ number_format($totalProducts) }}
                            </span>
                        </div>

                        {{-- Total Product Sales --}}
                        <div class="overview-row">
                            <span class="overview-label">Total Product Sales</span>
                            <span class="overview-value">
                                ৳ {{ number_format($totalProductSales, 2) }}
                            </span>
                        </div>

                        {{-- Total Orders --}}
                        <div class="overview-row">
                            <span class="overview-label">Total Orders</span>
                            <span class="overview-value">
                                {{ number_format($totalProductOrders) }}
                            </span>
                        </div>

                        {{-- Total Commission --}}
                        <div class="overview-row">
                            <span class="overview-label">Total Commission</span>
                            <span class="overview-value text-success">
                                ৳ {{ number_format($productTotalCommission, 2) }}
                            </span>
                        </div>

                        {{-- Paid Commission --}}
                        <div class="overview-row">
                            <span class="overview-label">Paid Commission</span>
                            <span class="overview-value text-primary">
                                ৳ {{ number_format($productPaidCommission, 2) }}
                            </span>
                        </div>

                        {{-- Company Profit --}}
                        <div class="overview-row">
                            <span class="overview-label">Company Profit</span>
                            <span class="overview-value text-success">
                                ৳ {{ number_format($productCompanyProfit, 2) }}
                            </span>
                        </div>

                        {{-- Product Net Cost --}}
                        <div class="overview-row">
                            <span class="overview-label">Product Net Cost</span>
                            <span class="overview-value text-primary">
                                ৳ {{ number_format($productNetCost, 2) }}
                            </span>
                        </div>

                    </div>

                    {{-- Flash --}}
                    <div class="flash-box">
                        <div class="flash-title">
                            Flash
                        </div>

                        <i class="fas fa-bolt flash-icon"></i>

                        <div class="flash-amount">
                            ৳ {{ number_format($productFlash, 2) }}
                        </div>
                    </div>

                </div>
            </div>
        </div>


        {{-- 3. USER --}}
        <div class="col-12 col-xl-6">
            <div class="overview-card theme-purple">
                <div class="overview-header">
                    <div class="overview-icon"><i class="fas fa-users"></i></div>
                    <h5 class="overview-title">3. User Section</h5>
                </div>
                <div class="overview-body">
                    <div class="overview-details">
                        <div class="overview-row">
                            <span class="overview-label">Total User</span>
                            <span class="overview-value">{{ number_format($totalUsers) }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Active User</span>
                            <span class="overview-value text-success">{{ number_format($activeUsers) }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Inactive User</span>
                            <span class="overview-value text-danger">{{ number_format($inactiveUsers) }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Total Refer Balance</span>
                            <span class="overview-value text-success">৳ {{ number_format($userTotalCommission, 2)
                                }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Paid Commission</span>
                            <span class="overview-value text-primary">৳ {{ number_format($userPaidCommission, 2)
                                }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Company Net Profit</span>
                            <span class="overview-value text-success">
                                ৳ {{ number_format($userUnpaidCommission, 2) }}
                            </span>
                        </div>
                    </div>
                    <div class="flash-box">
                        <div class="flash-title">Flash</div>
                        <i class="fas fa-bolt flash-icon"></i>
                        <div class="flash-amount">
                            ৳ {{ number_format($userFlash, 2) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. DEPOSIT --}}
        <div class="col-12 col-xl-6">
            <div class="overview-card theme-cyan">
                <div class="overview-header">
                    <div class="overview-icon"><i class="fas fa-wallet"></i></div>
                    <h5 class="overview-title">4. Deposit Section</h5>
                </div>
                <div class="overview-body">
                    <div class="overview-details">
                        <div class="overview-row">
                            <span class="overview-label">Total Deposit</span>
                            <span class="overview-value">৳ {{ number_format($totalDeposit, 2) }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Total Requests</span>
                            <span class="overview-value">{{ number_format($totalDepositCount) }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Total Commission</span>
                            <span class="overview-value text-success">৳ {{ number_format($depositCommission, 2)
                                }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Paid Commission</span>
                            <span class="overview-value text-primary">৳ {{ number_format($depositPaidCommission, 2)
                                }}</span>
                        </div>
                    </div>
                    <div class="flash-box">
                        <div class="flash-title">Flash</div>
                        <i class="fas fa-bolt flash-icon"></i>
                        <div class="flash-amount">৳ {{ number_format($depositFlash, 2) }}</div>
                        <div class="flash-subtitle">Company Profit</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 5. COURSE --}}
        <div class="col-12 col-xl-6">
            <div class="overview-card theme-teal">
                <div class="overview-header">
                    <div class="overview-icon"><i class="fas fa-graduation-cap"></i></div>
                    <h5 class="overview-title">5. Course Section</h5>
                </div>
                <div class="overview-body">
                    <div class="overview-details">
                        <div class="overview-row">
                            <span class="overview-label">Total Course Sales</span>
                            <span class="overview-value">{{ number_format($totalCourseSales) }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Course Sales Amount</span>
                            <span class="overview-value">৳ {{ number_format($totalCourseAmount, 2) }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Total Commission</span>
                            <span class="overview-value text-success">৳ {{ number_format($courseCommission, 2) }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Paid Commission</span>
                            <span class="overview-value text-primary">৳ {{ number_format($coursePaidCommission, 2)
                                }}</span>
                        </div>
                    </div>
                    <div class="flash-box">
                        <div class="flash-title">Flash</div>
                        <i class="fas fa-bolt flash-icon"></i>
                        <div class="flash-amount">৳ {{ number_format($courseFlash, 2) }}</div>
                        <div class="flash-subtitle">Company Profit</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 6. TOP UP --}}
        <div class="col-12 col-xl-6">
            <div class="overview-card theme-pink">
                <div class="overview-header">
                    <div class="overview-icon"><i class="fas fa-mobile-alt"></i></div>
                    <h5 class="overview-title">6. Top Up Section</h5>
                </div>
                <div class="overview-body">
                    <div class="overview-details">
                        <div class="overview-row">
                            <span class="overview-label">Total Top Up</span>
                            <span class="overview-value">{{ number_format($totalTopUp) }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Total Amount</span>
                            <span class="overview-value">৳ {{ number_format($totalTopUpAmount, 2) }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Total Commission</span>
                            <span class="overview-value text-success">৳ {{ number_format($topUpCommission, 2) }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Paid Commission</span>
                            <span class="overview-value text-primary">৳ {{ number_format($topUpPaidCommission, 2)
                                }}</span>
                        </div>
                    </div>
                    <div class="flash-box">
                        <div class="flash-title">Flash</div>
                        <i class="fas fa-bolt flash-icon"></i>
                        <div class="flash-amount">৳ {{ number_format($topUpFlash, 2) }}</div>
                        <div class="flash-subtitle">Company Profit</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 7. WITHDRAW --}}
        <div class="col-12 col-xl-6">
            <div class="overview-card theme-red">
                <div class="overview-header">
                    <div class="overview-icon"><i class="fas fa-money-check-alt"></i></div>
                    <h5 class="overview-title">7. Withdraw Section</h5>
                </div>
                <div class="overview-body">
                    <div class="overview-details">
                        <div class="overview-row">
                            <span class="overview-label">Total Requests</span>
                            <span class="overview-value">{{ number_format($totalWithdrawRequests) }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Approved Count</span>
                            <span class="overview-value text-success">{{ number_format($totalWithdrawCount) }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Total Approved</span>
                            <span class="overview-value text-success">৳ {{ number_format($totalWithdrawApproved, 2)
                                }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Pending Amount</span>
                            <span class="overview-value text-warning">৳ {{ number_format($totalWithdrawPending, 2)
                                }}</span>
                        </div>
                        <div class="overview-row">
                            <span class="overview-label">Rejected Amount</span>
                            <span class="overview-value text-danger">৳ {{ number_format($totalWithdrawRejected, 2)
                                }}</span>
                        </div>
                    </div>
                    <div class="flash-box">
                        <div class="flash-title">Flash</div>
                        <i class="fas fa-bolt flash-icon"></i>
                        <div class="flash-amount">৳ {{ number_format($withdrawFlash, 2) }}</div>
                        <div class="flash-subtitle">Company Profit</div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FOOTER --}}
    <div class="dashboard-footer">
        <i class="fas fa-chart-line"></i>
        Chalkboard – Your Learning & Earning Platform
    </div>
</div>
@endsection