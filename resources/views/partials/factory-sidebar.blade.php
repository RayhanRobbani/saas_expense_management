<!-- Sidebar Start -->
<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="{{ route('dashboard') }}" class="text-nowrap logo-img">
                <img src="{{ asset('user-panel/images/logos/deliver-e.svg') }}" class="dark-logo" width="180"
                    alt="" />
                <img src="{{ asset('user-panel/images/logos/deliver-e.svg') }}" class="light-logo" width="180"
                    alt="" />
            </a>
            <div class="close-btn d-lg-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-8 text-muted"></i>
            </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar>
            <ul id="sidebarnav">
                <!-- ============================= -->
                <!-- SUPERADMIN -->
                <!-- ============================= -->
                @role('superadmin')
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                        <span class="hide-menu">Superadmin</span>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="#" aria-expanded="false">
                            <span>
                                <i class="ti ti-dashboard"></i>
                            </span>
                            <span class="hide-menu">Dashboard</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link @if (request()->is('superadmin/business/*')) active @endif"
                            href="{{ route('superadmin.business.index') }}" aria-expanded="false">
                            <span>
                                <i class="ti ti-briefcase"></i>
                            </span>
                            <span class="hide-menu">Businesses</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link @if (request()->is('superadmin/subscription/*')) active @endif"
                            href="{{ route('superadmin.subscription.index') }}" aria-expanded="false">
                            <span>
                                <i class="ti ti-credit-card"></i>
                            </span>
                            <span class="hide-menu">Subscriptions</span>
                        </a>
                    </li>
                @endrole

                <!-- ============================= -->
                <!-- FACTORIES -->
                <!-- ============================= -->
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">{{ __('Home') }}</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('dashboard') }}" aria-expanded="false">
                        <span>
                            <i class="ti ti-dashboard"></i>
                        </span>
                        <span class="hide-menu">{{ __('Dashboard') }}</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('factory.dashboard', factory_id()) }}" aria-expanded="false">
                        <span>
                            <i class="ti ti-building"></i>
                        </span>
                        <span class="hide-menu text-uppercase">{{ factory_name() }}</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link has-arrow" href="#" aria-expanded="false">
                        <span class="d-flex">
                            <i class="ti ti-user"></i>
                        </span>
                        <span class="hide-menu">{{ __('Employees') }}</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
                        <li class="sidebar-item">
                            <a href="{{ route('employees.index') }}" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle"></i>
                                </div>
                                <span class="hide-menu">{{ __('List Employees') }}</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('employee-salaries.index') }}" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle"></i>
                                </div>
                                <span class="hide-menu">{{ __('Salaries') }}</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('employee-salary-payments.index') }}" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle"></i>
                                </div>
                                <span class="hide-menu">{{ __('Payment History') }}</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link has-arrow" href="#" aria-expanded="false">
                        <span class="d-flex">
                            <i class="ti ti-package"></i>
                        </span>
                        <span class="hide-menu">{{ __('Products') }}</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
                        <li class="sidebar-item">
                            <a href="{{ route('products.index') }}" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle"></i>
                                </div>
                                <span class="hide-menu">{{ __('List Products') }}</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('product-stocks.index') }}" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle"></i>
                                </div>
                                <span class="hide-menu">{{ __('Stock History') }}</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('manufacture-batches.index') }}" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle"></i>
                                </div>
                                <span class="hide-menu">{{ __('Enlist Manufacturing') }}</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('expenses.index') }}" aria-expanded="false">
                        <span>
                            <i class="ti ti-wallet"></i>
                        </span>
                        <span class="hide-menu">{{ __('Expenses') }}</span>
                    </a>
                </li>
                @role('admin')
                    <div class="unlimited-access hide-menu bg-light-primary position-relative my-7 rounded">
                        <div class="d-flex">
                            <div class="unlimited-access-title">
                                @php
                                    $user = app\Models\User::find(business_id());
                                @endphp
                                @if (!$user->last_subscription)
                                    <h6 class="fw-semibold fs-4 mb-6 text-dark w-85">
                                        {{ __('You have no subscription, please contact FourBIT.') }}
                                    </h6>
                                @else
                                    @if ($user->last_subscription->end_date < now())
                                        <h6 class="fw-semibold fs-4 mb-6 text-dark w-85">
                                            {{ __('Your subscription has expired, please contact FourBIT.') }}
                                        </h6>
                                    @else
                                        @php
                                            $date_diff =
                                                strtotime($user->last_subscription->end_date) - strtotime(now());
                                            $days = ceil($date_diff / (60 * 60 * 24));
                                        @endphp
                                        <h6 class="fw-semibold fs-4 mb-6 text-dark w-85">
                                            {{ __('Subscription validity remaining:', ['days' => $days]) }}
                                        </h6>
                                    @endif
                                @endif
                            </div>
                            <div class="unlimited-access-img">
                                <img src="{{ asset('user-panel/images/backgrounds/rocket.png') }}" alt=""
                                    class="img-fluid">
                            </div>
                        </div>
                    </div>
                @endrole
                <div class="p-4 text-center hide-menu">
                    <b>Developed by <a href="https://fourbitbd.com">FourBIT</a></b>
                </div>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>
<!--  Sidebar End -->
