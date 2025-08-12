@extends('layouts.factory')
@section('title', __('Factory Dashboard'))

@section('content')
    <div class="row">
        <a href="{{ route('employees.index') }}" class="col-6 col-lg-2 col-md-4">
            <div class="card border-0 zoom-in bg-light-dark shadow-none">
                <div class="card-body">
                    <div class="text-center">
                        <img src="{{ asset('user-panel/images/svgs/employee.png') }}" width="50" height="50"
                            class="mb-3" alt="" />
                        <p class="fw-semibold fs-3 text-dark mb-1">{{ __('Employees') }}</p>
                        <h5 class="fw-semibold text-dark mb-0">{{ $total_employees }}</h5>
                    </div>
                </div>
            </div>
        </a>

        <a href="{{ route('product-stocks.index') }}" class="col-6 col-lg-2 col-md-4">
            <div class="card border-0 zoom-in bg-light-warning shadow-none">
                <div class="card-body">
                    <div class="text-center">
                        <img src="{{ asset('user-panel/images/svgs/product.png') }}" width="50" height="50"
                            class="mb-3" alt="" />
                        <p class="fw-semibold fs-3 text-warning mb-1">{{ __('Products') }}</p>
                        <h5 class="fw-semibold text-warning mb-0">{{ $total_products }}</h5>
                    </div>
                </div>
            </div>
        </a>

        <a href="{{ route('expenses.index') }}" class="col-6 col-lg-2 col-md-4">
            <div class="card border-0 zoom-in bg-light-success shadow-none">
                <div class="card-body">
                    <div class="text-center">
                        <img src="{{ asset('user-panel/images/svgs/expense.png') }}" width="50" height="50"
                            class="mb-3" alt="" />
                        <p class="fw-semibold fs-3 text-success mb-1">{{ __('Expenses') }}</p>
                        <h5 class="fw-semibold text-success mb-0">৳{{ $total_expense }}</h5>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <!--  Row 1 -->

    {{-- <div class="row">
        <div class="col-lg-6 d-flex align-items-strech">
            <div class="card w-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title fw-semibold">{{ __('Recent Expenses') }}</h5>
                        </div>
                        <a href="{{ route('expense.index') }}"
                            class="text-dark fs-6 position-relative nav-icon-hover z-index-5 text-decoration-none"><i
                                class="ti ti-dots-vertical"></i></a>
                    </div>
                    <div class="card shadow-none mb-0 mt-3">
                        @foreach ($recent_expenses as $expense)
                            <div
                                class="d-flex align-items-center gap-3 py-3 @if (!$loop->last) border-bottom @endif">
                                <img src="{{ asset('user-panel/images/profile/placeholder.jpg') }}" class="rounded-circle"
                                    alt="user" width="40">
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $expense->expense_category->name }}</h6>
                                    <span class="fs-2">{{ $expense->date }}</span>
                                </div>
                                <div class="ms-auto text-end">
                                    <span class="text-danger">{{ $expense->amount }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 d-flex align-items-strech">
            <div class="card w-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title fw-semibold">{{ __('Recent Account Transactions') }}</h5>
                        </div>
                        <a href="{{ route('account-transaction.index') }}"
                            class="text-dark fs-6 position-relative nav-icon-hover z-index-5 text-decoration-none"><i
                                class="ti ti-dots-vertical"></i></a>
                    </div>
                    <div class="card shadow-none mt-3 mb-0">
                        @foreach ($recent_account_transactions as $transaction)
                            <div
                                class="d-flex align-items-center gap-3 py-3 @if (!$loop->last) border-bottom @endif">
                                <img src="{{ asset('user-panel/images/profile/placeholder.jpg') }}" class="rounded-circle"
                                    alt="user" width="40">
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $transaction->account->name }}</h6>
                                    <span class="fs-2">{{ $transaction->date }}</span>
                                </div>
                                <div class="ms-auto text-end">
                                    <h6
                                        class="mb-0 fw-semibold @if ($transaction->transaction_type == 'Deposit') text-success @else text-danger @endif">
                                        {{ $transaction->amount }}</h6>
                                    <span class="fs-2">{{ $transaction->transaction_type }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button type="button" id="button-modal"
        class="d-none btn mb-1 btn-lg px-4 fs-4 font-medium btn-light-warning text-warning" data-bs-toggle="modal"
        data-bs-target="#samedata-modal" data-bs-whatever="@getbootstrap">
        Open modal for @getbootstrap
    </button>
    <div class="modal fade" data-bs-backdrop='static' id="samedata-modal" tabindex="-1"
        aria-labelledby="exampleModalLabel1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="exampleModalLabel1">
                        Daily Cash Deposit - {{ now()->format('Y/m/d') }}
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('account-transaction.daily-cash-deposit') }}" method="POST">
                    <div class="modal-body">
                        @csrf
                        @foreach ($modal_accounts as $account)
                            <label class="control-label mb-2"><b>{{ $account->name }}</b></label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="number" class="form-control"
                                            name="deposits[{{ $account->id }}][amount]" step="0.01"
                                            placeholder="{{ __('Amount') }}" />
                                        <label for="amount">{{ __('Amount') }} <span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control"
                                            name="deposits[{{ $account->id }}][source]"
                                            placeholder="{{ __('Source') }}" />
                                        <label for="source">{{ __('Source') }} <span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control"
                                            name="deposits[{{ $account->id }}][additional_note]"
                                            placeholder="{{ __('Additional Note') }}" />
                                        <label for="additional_note">{{ __('Additional Note') }}</label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-danger text-danger font-medium"
                            data-bs-dismiss="modal">
                            Close
                        </button>
                        <button type="submit" class="btn btn-success">
                            Deposit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div> --}}
@endsection

@push('script')
    <script src="{{ asset('user-panel/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ asset('user-panel/js/dashboard.js') }}"></script>
@endpush
