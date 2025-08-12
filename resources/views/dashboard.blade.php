@extends('layouts.app')
@section('title', __('Dashboard'))

@section('content')
    <div class="row">
        @foreach ($factories as $factory)
            <a href="{{ route('factory.dashboard', $factory) }}" class="col-6 col-lg-2 col-md-4">
                <div class="card border-0 zoom-in bg-light-info shadow-none">
                    <div class="card-body">
                        <div class="text-center">
                            <img src="{{ asset('user-panel/images/svgs/factory.png') }}" width="50" height="50"
                                class="mb-3" alt="" />
                            <h5 class="fw-semibold text-info mb-0 text-uppercase">{{ $factory->name }}</h5>
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
    <!--  Row 1 -->

    {{-- <div class="row">
        <div class="col-lg-6 d-flex align-items-strech">
            <div class="card w-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title fw-semibold">Recent Gold Exchanges</h5>
                        </div>
                        <a href="#"
                            class="text-dark fs-6 position-relative nav-icon-hover z-index-5 text-decoration-none"><i
                                class="ti ti-dots-vertical"></i></a>
                    </div>
                    <div class="card shadow-none mb-0 mt-3">
                        @foreach ($gold_exchanges as $gold_exchange)
                            <div
                                class="d-flex align-items-center gap-3 py-3 @if (!$loop->last) border-bottom @endif">
                                <img src="{{ asset('user-panel/images/profile/placeholder.jpg') }}" class="rounded-circle"
                                    alt="user" width="40">
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $gold_exchange->craftsman->name }}</h6>
                                    <span class="fs-2">{{ $gold_exchange->craftsman->phone }}</span>
                                </div>
                                <div class="ms-auto text-end">
                                    @if ($gold_exchange->total_materials > 0)
                                        <span class="text-success">{{ $gold_exchange->total_materials }}</span>
                                    @else
                                        <span class="text-danger">{{ $gold_exchange->total_materials }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div> --}}

        {{-- <div class="col-lg-6 d-flex align-items-strech">
            <div class="card w-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title fw-semibold">Product Delivery Due Today</h5>
                        </div>
                    </div>
                    <div class="card shadow-none mt-3 mb-0">
                        @foreach ($product_deliveries as $product_delivery)
                            <div class="d-flex align-items-center gap-3 py-3 border-bottom">
                                <img src="{{ asset('user-panel/images/profile/placeholder.jpg') }}" class="rounded-circle"
                                    alt="user" width="40">
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $product_delivery->craftsman->name }}</h6>
                                    <span class="fs-2">{{ $product_delivery->craftsman->phone }}</span>
                                </div>
                                <div class="ms-auto text-end">
                                    <h6 class="mb-0 fw-semibold">Gold: {{ $product_delivery->amount }} ~ Alloy:
                                        {{ $product_delivery->alloy }}</h6>
                                    <span class="fs-2">{{ $product_delivery->carat }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
@endsection

@push('script')
    <script src="{{ asset('user-panel/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ asset('user-panel/js/dashboard.js') }}"></script>
@endpush
