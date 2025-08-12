<!--  Header Start -->
<header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link sidebartoggler nav-icon-hover ms-n3" id="headerCollapse" href="javascript:void(0)">
                    <i class="ti ti-menu-2"></i>
                </a>
            </li>
        </ul>
        <div class="d-block d-lg-none">
            <img src="{{ asset('user-panel/images/logos/deliver-e.svg') }}" class="dark-logo" width="180"
                alt="" />
            <img src="{{ asset('user-panel/images/logos/deliver-e.svg') }}" class="light-logo" width="180"
                alt="" />
        </div>
        <button class="navbar-toggler p-0 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="p-2">
                <i class="ti ti-dots fs-7"></i>
            </span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <div class="d-flex align-items-center justify-content-between">
                <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-center">
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            @if (App::isLocale('en'))
                                <img src="{{ asset('user-panel/images/svgs/icon-flag-en.svg') }}" alt=""
                                    class="rounded-circle object-fit-cover round-20">
                            @endif

                            @if (App::isLocale('bn'))
                                <img src="{{ asset('user-panel/images/svgs/icon-flag-bn.svg') }}" alt=""
                                    class="rounded-circle object-fit-cover round-20">
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                            <div class="message-body" data-simplebar>
                                <a href="{{ route('app-setting.change-locale', 'en') }}"
                                    class="d-flex align-items-center gap-2 py-3 px-4 dropdown-item">
                                    <div class="position-relative">
                                        <img src="{{ asset('user-panel/images/svgs/icon-flag-en.svg') }}" alt=""
                                            class="rounded-circle object-fit-cover round-20">
                                    </div>
                                    <p class="mb-0 fs-3">English (US)</p>
                                </a>
                                <a href="{{ route('app-setting.change-locale', 'bn') }}"
                                    class="d-flex align-items-center gap-2 py-3 px-4 dropdown-item">
                                    <div class="position-relative">
                                        <img src="{{ asset('user-panel/images/svgs/icon-flag-bn.svg') }}" alt=""
                                            class="rounded-circle object-fit-cover round-20">
                                    </div>
                                    <p class="mb-0 fs-3">বাংলা (Bangla)</p>
                                </a>
                            </div>
                        </div>
                    </li>
                    {{-- <li class="nav-item dropdown">
                        <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-bell-ringing"></i>
                            <div class="notification bg-primary rounded-circle"></div>
                        </a>
                        <div class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up"
                            aria-labelledby="drop2">
                            <div class="d-flex align-items-center justify-content-between py-3 px-7">
                                <h5 class="mb-0 fs-5 fw-semibold">Notifications</h5>
                                <span class="badge bg-primary rounded-4 px-3 py-1 lh-sm">5 new</span>
                            </div>
                            <div class="message-body" data-simplebar>
                                <a href="javascript:void(0)" class="py-6 px-7 d-flex align-items-center dropdown-item">
                                    <span class="me-3">
                                        <img src="{{ asset('user-panel/images/profile/placeholder.jpg') }}"
                                            alt="user" class="rounded-circle" width="48" height="48" />
                                    </span>
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Roman Joined the Team!</h6>
                                        <span class="d-block">Congratulate him</span>
                                    </div>
                                </a>
                            </div>
                            <div class="py-6 px-7 mb-1">
                                <button class="btn btn-outline-primary w-100"> See All Notifications
                                </button>
                            </div>
                        </div>
                    </li> --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link pe-0" href="javascript:void(0)" id="drop1" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <div class="d-flex align-items-center">
                                <div class="user-profile-img">
                                    <img src="{{ asset('user-panel/images/profile/placeholder.jpg') }}"
                                        class="rounded-circle" width="35" height="35" alt="" />
                                </div>
                            </div>
                        </a>
                        <div class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up"
                            aria-labelledby="drop1">
                            <div class="profile-dropdown position-relative" data-simplebar>
                                <div class="py-3 px-7 pb-0">
                                    <h5 class="mb-0 fs-5 fw-semibold">{{ __('User Profile') }}</h5>
                                </div>
                                <div class="d-flex align-items-center py-9 mx-7 border-bottom">
                                    {{-- @role('admin')
                                        <a href="{{ route('disguise') }}">
                                            <img src="{{ asset('user-panel/images/profile/placeholder.jpg') }}"
                                                class="rounded-circle" width="80" height="80" alt="" />
                                        </a>
                                    @else --}}
                                        <img src="{{ asset('user-panel/images/profile/placeholder.jpg') }}"
                                            class="rounded-circle" width="80" height="80" alt="" />
                                    {{-- @endrole --}}
                                    <div class="ms-3">
                                        <h5 class="mb-1 fs-3">{{ auth()->user()->business_name }}</h5>
                                        <span
                                            class="mb-1 d-block text-dark">{{ auth()->user()->business_location }}</span>
                                        <p class="mb-0 d-flex text-dark align-items-center gap-2">
                                            <i class="ti ti-user fs-4"></i> {{ auth()->user()->username }}
                                        </p>
                                    </div>
                                </div>
                                {{-- @role('admin')
                                    <div class="message-body">
                                        <a href="{{ route('password.change') }}"
                                            class="py-8 px-7 mt-8 d-flex align-items-center">
                                            <span
                                                class="d-flex align-items-center justify-content-center bg-light rounded-1 p-6">
                                                <img src="{{ asset('user-panel/images/svgs/icon-account.svg') }}"
                                                    alt="" width="24" height="24">
                                            </span>
                                            <div class="w-75 d-inline-block v-middle ps-3">
                                                <h6 class="mb-1 bg-hover-primary fw-semibold">{{ __('Change Password') }}
                                                </h6>
                                                <span class="d-block text-dark">{{ __('Account Settings') }}</span>
                                            </div>
                                        </a>
                                    </div>
                                @endrole --}}
                                <div class="d-grid py-4 px-7 pt-8">
                                    @role('admin')
                                        <div
                                            class="upgrade-plan bg-light-primary position-relative overflow-hidden rounded-4 p-4 mb-9">
                                            <div class="row">
                                                <div class="col-6">
                                                    @php
                                                        $user = app\Models\User::find(business_id());
                                                    @endphp
                                                    @if (!$user->last_subscription)
                                                        <h5 class="fs-4 mb-3 w-50 fw-semibold text-dark">
                                                            {{ __('You have no subscription, please contact FourBIT.') }}
                                                        </h5>
                                                    @else
                                                        @if ($user->last_subscription->end_date < now())
                                                            <h5 class="fs-4 mb-3 w-50 fw-semibold text-dark">
                                                                {{ __('Your subscription has expired, please contact FourBIT.') }}
                                                            </h5>
                                                        @else
                                                            @php
                                                                $datediff =
                                                                    strtotime($user->last_subscription->end_date) -
                                                                    strtotime(now());
                                                                $days = ceil($datediff / (60 * 60 * 24));
                                                            @endphp
                                                            <h5 class="fs-4 mb-3 w-50 fw-semibold text-dark">
                                                                {{ __('Subscription validity remaining:', ['days' => $days]) }}
                                                            </h5>
                                                        @endif
                                                    @endif
                                                </div>
                                                <div class="col-6">
                                                    <div class="m-n4">
                                                        <img src="{{ asset('user-panel/images/backgrounds/unlimited-bg.png') }}"
                                                            alt="" class="w-100">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endrole
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-outline-primary col-12">{{ __('Log Out') }}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<!--  Header End -->
