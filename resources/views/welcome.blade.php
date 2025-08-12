@extends('layouts.guest')

@push('style')
    <!--  Aos -->
    <link rel="stylesheet" href="{{ asset('landing-page/libs/aos/dist/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('landing-page/libs/owl.carousel/dist/assets/owl.carousel.min.css') }}">
@endpush

@section('content')
    <div class="page-wrapper p-0 overflow-hidden">
        <header class="header">
            <nav class="navbar navbar-expand-lg py-0">
                <div class="container">
                    <a class="navbar-brand me-0 py-0" href="{{ route('home') }}">
                        <img src="{{ asset('user-panel/images/logos/fourbit.png') }}" alt="img-fluid" width="80px">
                    </a>
                    <button class="navbar-toggler d-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <i class="ti ti-menu-2 fs-9"></i>
                    </button>
                    <button class="navbar-toggler border-0 p-0 shadow-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                        <i class="ti ti-menu-2 fs-9"></i>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav align-items-center mb-2 mb-lg-0 ms-auto">
                            @if (Route::has('login'))
                                <li class="nav-item ms-2">
                                    @auth
                                        <a class="btn btn-primary fs-3 rounded btn-hover-shadow px-3 py-2"
                                            href="{{ route('dashboard') }}">Dashboard</a>
                                    @else
                                        <a class="btn btn-primary fs-3 rounded btn-hover-shadow px-3 py-2"
                                            href="{{ route('login') }}">Login</a>
                                    @endauth
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
        <div class="body-wrapper overflow-hidden">
            <section class="hero-section position-relative overflow-hidden mb-0 mb-lg-11">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xl-6">
                            <div class="hero-content my-11 my-xl-0">
                                <h6 class="d-flex align-items-center gap-2 fs-4 fw-semibold mb-3" data-aos="fade-up"
                                    data-aos-delay="200" data-aos-duration="1000"><i
                                        class="ti ti-rocket text-secondary fs-6"></i>Maintain your business with</h6>
                                <h1 class="fw-bolder mb-8 fs-13" data-aos="fade-up" data-aos-delay="400"
                                    data-aos-duration="1000">Custom designed<span class="text-primary"> Stock & Expense
                                        Management Software</span> for your business</h1>
                                <p class="fs-5 mb-5 text-dark fw-normal" data-aos="fade-up" data-aos-delay="600"
                                    data-aos-duration="1000">The software comes with light & dark color skins, well
                                    organized UI & pages.</p>
                                <div class="d-sm-flex align-items-center gap-3" data-aos="fade-up" data-aos-delay="800"
                                    data-aos-duration="1000">
                                    @auth
                                        <a class="btn btn-primary px-5 btn-hover-shadow d-block mb-3 mb-sm-0"
                                            href="{{ route('dashboard') }}">Dashboard</a>
                                    @else
                                        <a class="btn btn-primary px-5 btn-hover-shadow d-block mb-3 mb-sm-0"
                                            href="{{ route('login') }}">Login</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 d-none d-xl-block">
                            <div class="hero-img-slide position-relative bg-light-primary p-4 rounded">
                                <div class="d-flex flex-row">
                                    <div class="">
                                        <div class="banner-img-1 slideup">
                                            <img src="{{ asset('landing-page/images/hero-img/bannerimg1.svg') }}"
                                                alt="" class="img-fluid">
                                        </div>
                                        <div class="banner-img-1 slideup">
                                            <img src="{{ asset('landing-page/images/hero-img/bannerimg1.svg') }}"
                                                alt="" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="">
                                        <div class="banner-img-2 slideDown">
                                            <img src="{{ asset('landing-page/images/hero-img/bannerimg2.svg') }}"
                                                alt="" class="img-fluid">
                                        </div>
                                        <div class="banner-img-2 slideDown">
                                            <img src="{{ asset('landing-page/images/hero-img/bannerimg2.svg') }}"
                                                alt="" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        {{-- <footer class="footer-part pt-8 pb-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-4">
                        <div class="text-center">
                            <a href="index-new.html">
                                <img src="{{ asset('user-panel/images/logos/favicon.ico') }}" alt=""
                                    class="img-fluid pb-3">
                            </a>
                            <p class="mb-0 text-dark">All rights reserved by FourBIT. Developed by <a
                                    class="text-dark text-hover-primary border-bottom border-primary"
                                    href="https://fourbitbd.com">FourBIT</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </footer> --}}
    </div>
@endsection

@push('script')
    <script src="{{ asset('landing-page/libs/aos/dist/aos.js') }}"></script>
    <script src="{{ asset('landing-page/libs/owl.carousel/dist/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('landing-page/js/custom.js') }}"></script>
@endpush
