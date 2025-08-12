@extends('layouts.app')
@section('title', __('Total Expense Report'))

@push('style')
    <!-- Prism Js -->
    <link rel="stylesheet" href="{{ asset('user-panel/libs/prismjs/themes/prism-okaidia.min.css') }}">
    <!-- Datatable -->
    <link rel="stylesheet" href="{{ asset('user-panel/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">

    <style>
        @media print {

            table,
            th,
            td {
                border: 1px solid black;
            }

            h1,
            h2,
            h3,
            h4,
            h5,
            h6 {
                color: black;
            }
        }
    </style>
@endpush

@section('content')
    <!-- --------------------------------------------------- -->
    <!--  Table Datatable Basic Start -->
    <!-- --------------------------------------------------- -->
    <div class="card bg-light-info shadow-none position-relative overflow-hidden">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">{{ __('Total Expense Report') }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Reports') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Total Expense Report') }}</li>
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
    <section class="datatables">
        <!-- scroll horizontal & vertical -->
        <div class="row">
            <div class="col-12">
                <!-- --------------------- start Scroll - Vertical &amp; Horizontal ---------------- -->
                <div class="card">
                    <div class="card-body">
                        <div class="mb-2 d-flex justify-content-between">
                            <h5 class="mb-05">{{ __('Total Expense Report') }}</h5>
                            <button class="btn btn-default print-table" type="button">
                                <span><i class="ti ti-printer fs-5"></i>
                                    Print</span>
                            </button>
                        </div>
                        <form action="" method="POST" class="table-filter my-3">
                            @method('GET')
                            @csrf
                            <div class="row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                    <div class="form-floating mb-3">
                                        <input type="date" class="form-control" id="date_from" name="date_from"
                                            value="{{ $filter_date_from ?? now()->format('Y-m-01') }}"
                                            placeholder="{{ __('From') }}" />
                                        <label for="date_from">{{ __('From') }}</label>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                    <div class="form-floating mb-3">
                                        <input type="date" class="form-control" id="date_to" name="date_to"
                                            value="{{ $filter_date_to ?? now()->format('Y-m-t') }}"
                                            placeholder="{{ __('To') }}" />
                                        <label for="date_to">{{ __('To') }}</label>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="factory_id" class="control-label">{{ __('Factory') }}</label>
                                        <select class="form-control form-select @error('factory_id') is-invalid @enderror"
                                            data-placeholder="All" id="factory_id" name="factory_id" tabindex="1">
                                            <option value="" @selected(!isset($factory_id))>{{ __('All') }}
                                            </option>
                                            @foreach ($factories as $factory)
                                                <option value="{{ $factory->id }}" @selected($factory->id == $factory_id)>
                                                    {{ $factory->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="expense_category_id"
                                            class="control-label">{{ __('Expense Category') }}</label>
                                        <select
                                            class="form-control form-select @error('expense_category_id') is-invalid @enderror"
                                            data-placeholder="All" id="expense_category_id" name="expense_category_id"
                                            tabindex="1">
                                            <option value="" @selected(!isset($expense_category_id))>{{ __('All') }}
                                            </option>
                                            @foreach ($expense_categories as $expense_category)
                                                <option value="{{ $expense_category->id }}" @selected($expense_category->id == $expense_category_id)>
                                                    {{ $expense_category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <div class="mb-2 d-flex justify-content-center d-none d-print-flex">
                                <div class="text-center">
                                    <h4 class="text-uppercase">{{ auth()->user()->business_name }}</h4>
                                    <h6>{{ auth()->user()->business_location }}</h6>
                                    @isset($factory_id)
                                        <h6>Factory: {{ $factories->where('id', $factory_id)->first()->name }}</h6>
                                    @endisset
                                    <h6>Contact No: {{ auth()->user()->owner_contact }}</h6><br>
                                    <h4>Total Expense Report</h4>
                                    <h6>Date: {{ $filter_date_from ?? now()->startOfMonth()->format('Y-m-d') }} to
                                        {{ $filter_date_to ?? now()->endOfMonth()->format('Y-m-d') }}</h6>
                                    <br>
                                </div>
                            </div>
                            <table id="basic_table" class="table border table-bordered display nowrap align-middle"
                                style="width: 100%">
                                <thead>
                                    <!-- start row -->
                                    <tr>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('Source') }}</th>
                                        <th>{{ __('Voucher Type') }}</th>
                                        <th>{{ __('Voucher Number') }}</th>
                                        <th>{{ __('Debit') }}</th>
                                        <th>{{ __('Credit') }}</th>
                                    </tr>
                                    <!-- end row -->
                                </thead>
                                <tbody>
                                    <!-- start row -->
                                    @forelse ($expenses as $expense)
                                        <tr>
                                            <td>{{ $expense->date }}</td>
                                            <td>{{ $expense->expense_category->name }}</td>
                                            <td>{{ $expense->voucher_type }}</td>
                                            <td>{{ $expense->voucher_number }}</td>
                                            <td>
                                                @if ($expense->voucher_type == 'Receipt')
                                                    ৳{{ $expense->amount }}
                                                @endif
                                            </td>
                                            <td>
                                                @if ($expense->voucher_type == 'Payment')
                                                    ৳{{ -$expense->amount }}
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">No data found.</td>
                                        </tr>
                                    @endforelse

                                    @foreach ($salaries as $salary)
                                        <tr>
                                            <td>{{ $salary->date }}</td>
                                            <td>{{ $salary->type }}: {{ $salary->employee->name }}</td>
                                            <td>Payment</td>
                                            <td>{{ $salary->voucher_number }}</td>
                                            <td></td>
                                            <td>
                                                ৳{{ $salary->amount }}
                                            </td>
                                        </tr>
                                    @endforeach

                                    <tr>
                                        <td colspan="3"></td>
                                        <td>
                                            <h6>{{ __('Total') }}</h6>
                                        </td>
                                        <td>
                                            <h6>৳{{ $expenses->where('voucher_type', 'Receipt')->sum('amount') }}
                                            </h6>
                                        </td>
                                        <td>
                                            <h6>৳{{ -$expenses->where('voucher_type', 'Payment')->sum('amount') + $salaries->sum('amount') }}
                                            </h6>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3"></td>
                                        <td>
                                            <h6>{{ __('Closing Balance (C/D)') }}</h6>
                                        </td>
                                        <td></td>
                                        <td>
                                            <h6>৳{{ $expenses->sum('amount') - $salaries->sum('amount') }}</h6>
                                        </td>
                                    </tr>
                                    <!-- end row -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- --------------------- end Scroll - Vertical &amp; Horizontal ---------------- -->
            </div>
        </div>
    </section>
    <!-- --------------------------------------------------- -->
    <!--  Table Datatable Basic End -->
    <!-- --------------------------------------------------- -->
@endsection

@push('script')
    <!-- DataTable -->
    <script src="{{ asset('user-panel/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('user-panel/js/datatable/datatable-basic.init.js') }}"></script>

    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="{{ asset('user-panel/js/datatable/datatable-advanced.init.js') }}"></script>

    <script>
        $(document).ready(function() {
            $(".dataTables_info").addClass("mb-4");

            $('#date_from, #date_to, #factory_id, #expense_category_id').change(function(e) {
                e.preventDefault();
                $('form.table-filter').unbind().submit();
            });

            $('.print-table').on('click', function() {
                full_page = $('body').html();
                $('#basic_table').removeClass('table-bordered');
                $('#basic_table').addClass('table-sm');
                table = $('.table-responsive').html();

                $('body').html(table);
                window.print();
                $('body').html(full_page);
            })
        });
    </script>
@endpush
