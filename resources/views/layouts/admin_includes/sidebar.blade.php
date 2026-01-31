<div class="nk-sidebar nk-sidebar-fixed is-dark" data-content="sidebarMenu">
    <div class="nk-sidebar-element nk-sidebar-head">
        <div class="nk-menu-trigger">
            <a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu">
                <em class="icon ni ni-arrow-left"></em>
            </a>
            <a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex" data-target="sidebarMenu">
                <em class="icon ni ni-menu"></em>
            </a>
        </div>
        <div class="nk-sidebar-brand">
            <a href="{{ route('home') }}" class="logo-link nk-sidebar-logo">
                <img class="logo-light2 logo-img2" src="{{ asset('assets/img/LOGO_RXMCF2.png') }}" alt="logo" style="width: 100%; max-width: 200px; height: auto;">
                <img class="logo-dark2 logo-img2" src="{{ asset('assets/img/LOGO_RXMCF2.png') }}" alt="logo" style="width: 100%; max-width: 0px; height: auto;">
                <div class="text-center mt-2">
                    <h6 class="text-white">Royal X (Pvt) Ltd</h6>
                </div>
            </a>
        </div>
    </div>

    <div class="nk-sidebar-element nk-sidebar-body">
        <div class="nk-sidebar-content">
            <div class="nk-sidebar-menu" data-simplebar>
                <ul class="nk-menu">
                    <!-- Dashboard -->
                    <li class="nk-menu-item">
                        <a href="{{ route('home') }}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-dashboard"></em></span>
                            <span class="nk-menu-text">Dashboard</span>
                        </a>
                    </li>

                    <!-- Royal X Micro Credit Finance -->
                    <li class="nk-menu-heading mt-3">
                        <h6 class="overline-title text-primary">🏦 Royal X Micro Credit Finance</h6>
                    </li>
                    
                    <!-- Loan Management -->
                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-wallet"></em></span>
                            <span class="nk-menu-text">Loan Management</span>
                        </a>
                        <ul class="nk-menu-sub">

                        
                            <li class="nk-menu-item">
                                <a href="{{ route('client.index') }}" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-users"></em></span>
                                    <span class="nk-menu-text">Clients</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{ route('guarantor.index') }}" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-user-check"></em></span>
                                    <span class="nk-menu-text">Guarantors</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{ route('loan.index') }}" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-coin"></em></span>
                                    <span class="nk-menu-text">Loans</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{ route('repayment.index') }}" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-repeat"></em></span>
                                    <span class="nk-menu-text">Repayments</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Royal X Gems and Gold -->
                    <li class="nk-menu-heading mt-3">
                        <h6 class="overline-title text-warning">💎 Royal X Gems & Gold</h6>
                    </li>
                    
                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-diamond"></em></span>
                            <span class="nk-menu-text">Gems & Gold</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-invest"></em></span>
                                    <span class="nk-menu-text">Inventory</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-bag"></em></span>
                                    <span class="nk-menu-text">Sales</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-import"></em></span>
                                    <span class="nk-menu-text">Procurement</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-archive"></em></span>
                                    <span class="nk-menu-text">Stock Management</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Royal X Tours -->
                    <li class="nk-menu-heading mt-3">
                        <h6 class="overline-title text-info">✈️ Royal X Tours</h6>
                    </li>
                    
                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-globe"></em></span>
                            <span class="nk-menu-text">Tour Management</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-calendar"></em></span>
                                    <span class="nk-menu-text">Tour Packages</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-users"></em></span>
                                    <span class="nk-menu-text">Customers</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-calendar-check"></em></span>
                                    <span class="nk-menu-text">Bookings</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-bus"></em></span>
                                    <span class="nk-menu-text">Transport</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Financial Management -->
                    <li class="nk-menu-heading mt-3">
                        <h6 class="overline-title text-success">📊 Financial Management</h6>
                    </li>
                    
                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-graph"></em></span>
                            <span class="nk-menu-text">Financial Reports</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{ route('reports.index') }}" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-reports"></em></span>
                                    <span class="nk-menu-text">Financial Statements</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-calculator"></em></span>
                                    <span class="nk-menu-text">Financial Ratios</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-chart-bar"></em></span>
                                    <span class="nk-menu-text">Performance Metrics</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-cash"></em></span>
                                    <span class="nk-menu-text">Cash Flow</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Investment Management -->
                    <li class="nk-menu-heading mt-3">
                        <h6 class="overline-title text-purple">💹 Investment Management</h6>
                    </li>
                    
                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-growth"></em></span>
                            <span class="nk-menu-text">Investments</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{ route('investor.index') }}" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-user"></em></span>
                                    <span class="nk-menu-text">Investors</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{ route('investment_plans.index') }}" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-layers"></em></span>
                                    <span class="nk-menu-text">Investment Plans</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{ route('profits.index') }}" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-trend-up"></em></span>
                                    <span class="nk-menu-text">Profits</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{ route('withdrawals.index') }}" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-arrow-from-right"></em></span>
                                    <span class="nk-menu-text">Withdrawals</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- System Administration -->
                    <li class="nk-menu-heading mt-3">
                        <h6 class="overline-title text-danger">⚙️ System Administration</h6>
                    </li>
                    
                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-setting"></em></span>
                            <span class="nk-menu-text">System Settings</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-user"></em></span>
                                    <span class="nk-menu-text">Users</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-lock"></em></span>
                                    <span class="nk-menu-text">Roles & Permissions</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-setting-alt"></em></span>
                                    <span class="nk-menu-text">System Configuration</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="#" class="nk-menu-link">
                                    <span class="nk-menu-icon"><em class="icon ni ni-bell"></em></span>
                                    <span class="nk-menu-text">Audit Logs</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>



