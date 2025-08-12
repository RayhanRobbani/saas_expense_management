@extends('layouts.app')
@section('title', __('Superadmin | Edit Business'))

@section('content')
    <!-- --------------------------------------------------- -->
    <!--  Form Basic Start -->
    <!-- --------------------------------------------------- -->
    <div class="card bg-light-info shadow-none position-relative overflow-hidden">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">{{ __('Edit a Business') }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Business') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Edit') }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3">
                    <div class="text-center mb-n5">
                        <img src="{{ asset('user-panel/images/breadcrumb/ChatBc.png') }}" alt=""
                            class="img-fluid mb-n4">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">{{ __('Edit Business') }}</h5>
                        <form action="{{ route('superadmin.business.update', $business) }}" method="POST">
                            @method('PUT')
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text"
                                            class="form-control @error('business_name') is-invalid @enderror"
                                            id="business_name" name="business_name" value="{{ $business->business_name }}"
                                            placeholder="{{ __('Business Name') }}" />
                                        <label for="business_name">{{ __('Business Name') }}</label>
                                        @error('business_name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text"
                                            class="form-control @error('business_location') is-invalid @enderror"
                                            id="business_location" name="business_location"
                                            value="{{ $business->business_location }}"
                                            placeholder="{{ __('Business Location') }}" />
                                        <label for="business_location">{{ __('Business Location') }}</label>
                                        @error('business_location')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control @error('owner_name') is-invalid @enderror"
                                            id="owner_name" name="owner_name" value="{{ $business->owner_name }}"
                                            placeholder="{{ __('Owner Name') }}" />
                                        <label for="owner_name">{{ __('Owner Name') }}</label>
                                        @error('owner_name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text"
                                            class="form-control @error('owner_contact') is-invalid @enderror"
                                            id="owner_contact" name="owner_contact" value="{{ $business->owner_contact }}"
                                            placeholder="{{ __('Owner Contact') }}" />
                                        <label for="owner_contact">{{ __('Owner Contact') }}</label>
                                        @error('owner_contact')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                            id="email" name="email" value="{{ $business->email }}"
                                            placeholder="{{ __('Email') }}" />
                                        <label for="email">{{ __('Email') }}</label>
                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control @error('username') is-invalid @enderror"
                                            id="username" name="username" value="{{ $business->username }}"
                                            placeholder="{{ __('Username') }}" />
                                        <label for="username">{{ __('Username') }}</label>
                                        @error('username')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control @error('password') is-invalid @enderror"
                                            id="password" name="password" value="{{ $business->password_text }}"
                                            placeholder="{{ __('Password') }}" />
                                        <label for="password">{{ __('Password') }}</label>
                                        @error('password')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-md-flex align-items-center mt-3">
                                        <div class="ms-auto mt-3 mt-md-0">
                                            <button type="submit" class="btn btn-info font-medium rounded-pill px-4">
                                                <div class="d-flex align-items-center">
                                                    {{ __('Submit') }}
                                                </div>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- --------------------------------------------------- -->
    <!--  Form Basic End -->
    <!-- --------------------------------------------------- -->
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#business_name').keyup(function(e) {
                e.preventDefault();
                $(this).removeClass('is-invalid');
            });
            $('#business_location').keyup(function(e) {
                e.preventDefault();
                $(this).removeClass('is-invalid');
            });
            $('#owner_name').keyup(function(e) {
                e.preventDefault();
                $(this).removeClass('is-invalid');
            });
            $('#owner_contact').keyup(function(e) {
                e.preventDefault();
                $(this).removeClass('is-invalid');
            });
            $('#email').keyup(function(e) {
                e.preventDefault();
                $(this).removeClass('is-invalid');
            });
            $('#username').keyup(function(e) {
                e.preventDefault();
                $(this).removeClass('is-invalid');
            });
            $('#password').keyup(function(e) {
                e.preventDefault();
                $(this).removeClass('is-invalid');
            });
        });
    </script>
@endpush
