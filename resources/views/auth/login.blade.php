@extends('layouts.guest')

@section('content')
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed"
        data-header-position="fixed">
        <div
            class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
            <div class="d-flex align-items-center justify-content-center w-100">
                <div class="row justify-content-center w-100">
                    <div class="col-md-8 col-lg-6 col-xxl-3">
                        <div class="card mb-0">
                            <div class="card-body">
                                <a href="index.html" class="text-nowrap logo-img text-center d-block mb-5 w-100">
                                    <img src="{{ asset('user-panel/images/logos/deliver-e.svg') }}" width="180"
                                        alt="">
                                </a>
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" class="form-control @error('username') is-invalid @enderror"
                                            id="username" name="username" value="{{ old('username') }}" autofocus
                                            autocomplete="username" required>
                                        @error('username')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mb-4">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                                            id="password" name="password" autocomplete="current-password" required>
                                        @error('password')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input primary" type="checkbox" name="remember"
                                                id="remember_me">
                                            <label class="form-check-label text-dark" for="remember_me">
                                                Remember me
                                            </label>
                                        </div>
                                    </div>
                                    <button class="btn btn-primary w-100 mb-2 rounded-2">Log In</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset('user-panel/libs/simplebar/dist/simplebar.min.js') }}"></script>
    <script src="{{ asset('user-panel/js/app.min.js') }}"></script>
    <script src="{{ asset('user-panel/js/app.init.js') }}"></script>
    <script src="{{ asset('user-panel/js/app-style-switcher.js') }}"></script>
    <script src="{{ asset('user-panel/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('user-panel/js/custom.js') }}"></script>
@endpush
