<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <!--  Title -->
    <title>@yield('title') - {{ config('app.name', 'Deliver-E') }}</title>
    <!--  Required Meta Tag -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="handheldfriendly" content="true" />
    <meta name="MobileOptimized" content="width" />
    <meta name="description" content="Deliver-E - Transportation Management System" />
    <meta name="author" content="FourBIT | Rayhan Robbani | rayhanrobbani1@gmail.com" />
    <meta name="keywords" content="Deliver-E, Transportation Management System" />
    <!--  Favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ asset('user-panel/images/logos/favicon.ico') }}" />
    <!-- Core Css -->
    @if (auth()->user()->app_setting->theme == 'light')
        <link id="themeColors" rel="stylesheet" href="{{ asset('user-panel/css/style.min.css') }}" />
    @endif

    @if (auth()->user()->app_setting->theme == 'dark')
        <link id="themeColors" rel="stylesheet" href="{{ asset('user-panel/css/style-dark.min.css') }}" />
    @endif

    @stack('style')
</head>

<body>
    <!-- Preloader -->
    <div class="preloader">
        <img src="{{ asset('user-panel/images/logos/favicon.ico') }}" alt="loader" class="lds-ripple img-fluid" />
    </div>
    <!-- Preloader -->
    <div class="preloader">
        <img src="{{ asset('user-panel/images/logos/favicon.ico') }}" alt="loader" class="lds-ripple img-fluid" />
    </div>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        @include('partials.factory-sidebar')

        <!--  Main wrapper -->
        <div class="body-wrapper">

            @include('partials.navbar')

            <div class="container-fluid">

                @yield('content')

                <!-- Vertically centered modal -->
                <div class="modal fade" id="al-danger-alert" data-bs-backdrop="static" data-bs-keyboard="false"
                    tabindex="-1" aria-labelledby="vertical-center-modal" aria-hidden="true">
                    <div class="modal-dialog modal-sm modal-dialog-centered">
                        <div class="modal-content modal-filled bg-light-warning">
                            <div class="modal-body p-4">
                                <div class="text-center text-warning">
                                    <i class="ti ti-alert-octagon fs-7"></i>
                                    <h4 class="mt-2">{{ __('Attention!') }}</h4>
                                    <p class="mt-3">
                                        {{ __('Your subscription is about to expire. Please contact FourBIT to renew your subscription.') }}
                                    </p>
                                    <button type="button" class="btn btn-light my-2" data-bs-dismiss="modal">
                                        I understand
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                </div>
            </div>
        </div>
        <div class="dark-transparent sidebartoggler"></div>
        <div class="dark-transparent sidebartoggler"></div>
    </div>

    <!--  Customizer -->
    <button class="btn btn-primary p-3 rounded-circle d-flex align-items-center justify-content-center customizer-btn"
        type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
        <i class="ti ti-settings fs-7" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Settings"></i>
    </button>
    <div class="offcanvas offcanvas-end customizer" tabindex="-1" id="offcanvasExample"
        aria-labelledby="offcanvasExampleLabel" data-simplebar="">
        <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
            <h4 class="offcanvas-title fw-semibold" id="offcanvasExampleLabel">Settings</h4>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-4">
            <div class="theme-option pb-4">
                <h6 class="fw-semibold fs-4 mb-1">Theme Option</h6>
                <div class="d-flex align-items-center gap-3 my-3">
                    <a href="{{ route('app-setting.change-theme', 'light') }}"
                        class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center gap-2 light-theme text-dark">
                        <i class="ti ti-brightness-up fs-7 @if (auth()->user()->app_setting->theme == 'light') text-primary @endif"></i>
                        <span class="text-dark">Light</span>
                    </a>
                    <a href="{{ route('app-setting.change-theme', 'dark') }}"
                        class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center gap-2 dark-theme text-dark">
                        <i class="ti ti-moon fs-7 @if (auth()->user()->app_setting->theme == 'dark') text-primary @endif"></i>
                        <span class="text-dark">Dark</span>
                    </a>
                </div>
            </div>
            {{-- <div class="container-option pb-4">
                <h6 class="fw-semibold fs-4 mb-1">Container Option</h6>
                <div class="d-flex align-items-center gap-3 my-3">
                    <a href="javascript:void(0)"
                        class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center gap-2 boxed-width text-dark">
                        <i class="ti ti-layout-distribute-vertical fs-7 text-primary"></i>
                        <span class="text-dark">Boxed</span>
                    </a>
                    <a href="javascript:void(0)"
                        class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center gap-2 full-width text-dark">
                        <i class="ti ti-layout-distribute-horizontal fs-7"></i>
                        <span class="text-dark">Full</span>
                    </a>
                </div>
            </div> --}}
        </div>
    </div>

    <!--  Customizer -->
    <!--  Import Js Files -->
    <script src="{{ asset('user-panel/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('user-panel/libs/simplebar/dist/simplebar.min.js') }}"></script>
    <script src="{{ asset('user-panel/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <!--  core files -->
    <script src="{{ asset('user-panel/js/app.min.js') }}"></script>
    <script src="{{ asset('user-panel/js/app.init.js') }}"></script>
    <script src="{{ asset('user-panel/js/app-style-switcher.js') }}"></script>
    <script src="{{ asset('user-panel/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('user-panel/js/custom.js') }}"></script>
    <script src="{{ asset('user-panel/libs/prismjs/prism.js') }}"></script>
    <!--  current page js files -->
    <script src="{{ asset('user-panel/js/plugins/toastr-init.js') }}"></script>

    <script>
        $(document).ready(function() {
            if ({{ session()->has('success') ? 1 : 0 }}) {
                toastr.success("{{ __(session('success')) }}", "{{ __('Success') }}", {
                    closeButton: true,
                });
            }

            if ({{ session()->has('error') ? 1 : 0 }}) {
                toastr.error("{{ __(session('error')) }}", "{{ __('Error') }}", {
                    closeButton: true,
                });
            }

            $.ajax({
                type: "get",
                url: "{{ route('check_subscription') }}",
                dataType: "json",
                success: function(response) {
                    if (response.days <= 3 && response.days > 0) {
                        $('#al-danger-alert').modal('show');
                    }
                }
            });
        });
    </script>

    @stack('script')
</body>

</html>
