@extends('layouts.app')
@section('title', __('Superadmin | Add Subscription'))

@section('content')
    <!-- --------------------------------------------------- -->
    <!--  Form Basic Start -->
    <!-- --------------------------------------------------- -->
    <div class="card bg-light-info shadow-none position-relative overflow-hidden">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">{{ __('Add Subscription') }} - {{ $business->business_name }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Subscription') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Add') }}</li>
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
                        <h5 class="mb-3">{{ __('New Subscription') }}</h5>
                        <form action="{{ route('superadmin.subscription.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <input type="hidden" name="user_id" value="{{ $business->id }}">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="payment_status"
                                            class="control-label">{{ __('Payment Status') }}</label>
                                        <select
                                            class="form-control form-select @error('payment_status') is-invalid @enderror"
                                            data-placeholder="-- select --" id="payment_status" name="payment_status"
                                            tabindex="1">
                                            <option value="" selected disabled>-- select --</option>
                                            <option value="Due" @selected(old('payment_status') == 'Due')>Due</option>
                                            <option value="Paid" @selected(old('payment_status') == 'Paid')>Paid</option>
                                        </select>
                                        @error('payment_status')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="number"
                                            class="form-control @error('payment_amount') is-invalid @enderror"
                                            id="payment_amount" name="payment_amount" value="{{ old('payment_amount') }}"
                                            placeholder="{{ __('Payment Amount') }}" />
                                        <label for="payment_amount">{{ __('Payment Amount') }}</label>
                                        @error('payment_amount')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                            id="start_date" name="start_date" value="{{ old('start_date') ?? now()->format('Y-m-d') }}"
                                            placeholder="{{ __('Start Date') }}" />
                                        <label for="start_date">{{ __('Start Date') }}</label>
                                        @error('start_date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                                            id="end_date" name="end_date" value="{{ old('end_date') }}"
                                            placeholder="{{ __('End Date') }}" />
                                        <label for="end_date">{{ __('End Date') }}</label>
                                        @error('end_date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="note">{{ __('Note') }} (optional)</label>
                                        <textarea class="form-control @error('note') is-invalid @enderror" rows="5" id="note" name="note"
                                            placeholder="{{ __('Note') }}"></textarea>
                                        @error('note')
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
            $('#payment_status').change(function(e) {
                e.preventDefault();
                $(this).removeClass('is-invalid');
            });
            $('#payment_amount').keyup(function(e) {
                e.preventDefault();
                $(this).removeClass('is-invalid');
            });
            $('#start_date').change(function(e) {
                e.preventDefault();
                $(this).removeClass('is-invalid');
            });
            $('#end_date').change(function(e) {
                e.preventDefault();
                $(this).removeClass('is-invalid');
            });
        });
    </script>
@endpush
