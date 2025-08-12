@extends('layouts.factory')
@section('title', __('All Salaries'))

@push('style')
    <!-- Prism Js -->
    <link rel="stylesheet" href="{{ asset('user-panel/libs/prismjs/themes/prism-okaidia.min.css') }}">
    <!-- Datatable -->
    <link rel="stylesheet" href="{{ asset('user-panel/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
    <!-- Sweet Alert -->
    <link rel="stylesheet" href="{{ asset('user-panel/libs/sweetalert2/dist/sweetalert2.min.css') }}">
@endpush

@section('content')
    <!-- --------------------------------------------------- -->
    <!--  Table Datatable Basic Start -->
    <!-- --------------------------------------------------- -->
    <div class="card bg-light-info shadow-none position-relative overflow-hidden">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">{{ __('List of Salaries') }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
                            </li>
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('factory.dashboard', factory_id()) }}">{{ __(factory_name()) }}</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Employees') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Salaries') }}</li>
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
                            <h5 class="mb-05">{{ __('All Salaries') }}</h5>
                            <div>
                                <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                                    data-bs-target="#make-payment-modal" data-bs-whatever="@getbootstrap">
                                    <i class="ti ti-cash"></i>
                                    {{ __('Make Payment') }}
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table_basic" class="table border table-bordered display nowrap align-middle"
                                style="width: 100%">
                                <thead>
                                    <!-- start row -->
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Amount') }}</th>
                                        <th>{{ __('Paid') }}</th>
                                        <th>{{ __('Net Total') }}</th>
                                    </tr>
                                    <!-- end row -->
                                </thead>
                                <tbody>
                                    <!-- start row -->
                                    @foreach ($employee_salaries as $employee_salary)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $employee_salary->created_at->format('Y-m-d') }}</td>
                                            <td>{{ $employee_salary->employee->name }}</td>
                                            <td>৳{{ $employee_salary->amount }}</td>
                                            <td>
                                                Salary:
                                                ৳{{ $employee_salary->employee_salary_payments->where('type', 'Salary')->sum('amount') }}
                                                @if ($employee_salary->employee_salary_payments->where('type', 'Bonus')->sum('amount') > 0)
                                                    <br>
                                                    Bonus:
                                                    ৳{{ $employee_salary->employee_salary_payments->where('type', 'Bonus')->sum('amount') }}
                                                @endif
                                                @if ($employee_salary->employee_salary_payments->where('type', 'Advance')->sum('amount') > 0)
                                                    <br>
                                                    Advance:
                                                    ৳{{ $employee_salary->employee_salary_payments->where('type', 'Advance')->sum('amount') }}
                                                @endif
                                            </td>
                                            <td
                                                class="@if (
                                                    $employee_salary->employee->employee_salary_payments->where('type', '!=', 'Bonus')->sum('amount') -
                                                        $employee_salary->employee->employee_salaries->sum('amount') >
                                                        0) text-success
                                            @elseif (
                                                $employee_salary->employee->employee_salary_payments->where('type', '!=', 'Bonus')->sum('amount') -
                                                    $employee_salary->employee->employee_salaries->sum('amount') <
                                                    0)
                                            text-danger @endif">
                                                ৳{{ $employee_salary->employee->employee_salary_payments->where('type', '!=', 'Bonus')->sum('amount') - $employee_salary->employee->employee_salaries->sum('amount') }}
                                            </td>
                                        </tr>
                                    @endforeach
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

    <div class="modal fade" data-bs-backdrop='static' id="make-payment-modal" tabindex="-1"
        aria-labelledby="exampleModalLabel1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="exampleModalLabel1">
                        Make Payment
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('employee-salaries.store') }}" method="POST">
                    <div class="modal-body">
                        @csrf
                        <div class="form-floating mb-3">
                            <input type="date" class="form-control @error('date') is-invalid @enderror" id="date"
                                name="date" value="{{ now()->format('Y-m-d') }}" required />
                            <label for="date">{{ __('Date') }}</label>
                        </div>
                        <div class="mb-3">
                            <label for="employee_id" class="control-label">{{ __('Employee') }}</label>
                            <select class="form-control form-select @error('employee_id') is-invalid @enderror"
                                data-placeholder="All" id="employee_id" name="employee_id" tabindex="1" required>
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}" data-salary="{{ $employee->salary }}">
                                        {{ $employee->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="control-label">{{ __('Payment Type') }}</label>
                            <select class="form-control form-select @error('type') is-invalid @enderror"
                                data-placeholder="All" id="type" name="type" tabindex="1">
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                <option value="Salary" @selected(old('type') == 'Salary')>Salary</option>
                                <option value="Advance" @selected(old('type') == 'Advance')>Advance</option>
                                <option value="Bonus" @selected(old('type') == 'Bonus')>With Bonus</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control @error('amount') is-invalid @enderror"
                                id="amount" name="amount" placeholder="{{ __('Amount') }}" required />
                            <label for="amount">{{ __('Amount') }}</label>
                        </div>
                        <div class="form-floating mb-3 bonus-input" style="display: none;">
                            <input type="number" class="form-control @error('bonus') is-invalid @enderror"
                                id="bonus" name="bonus" placeholder="{{ __('Bonus') }}" />
                            <label for="bonus">{{ __('Bonus') }}</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-secondary">
                            Pay
                        </button>
                        <button type="button" class="btn btn-light-danger text-danger font-medium"
                            data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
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

    <!-- Sweet Alert -->
    <script src="{{ asset('user-panel/libs/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('user-panel/js/forms/sweet-alert.init.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('form.delete').submit(function(e) {
                e.preventDefault();
                const customSweetAlert = Swal.mixin({
                    customClass: {
                        confirmButton: "btn mb-1 me-2 waves-effect waves-light btn-rounded btn-outline-danger",
                        cancelButton: "btn mb-1 waves-effect waves-light btn-rounded btn-outline-secondary"
                    },
                    buttonsStyling: false
                });
                customSweetAlert.fire({
                    title: "{{ __('Are you sure?') }}",
                    text: "{{ __('You will not be able to revert this!') }}",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "{{ __('Yes, delete it!') }}",
                    cancelButtonText: "{{ __('Cancel') }}",
                }).then((result) => {
                    if (result.value) {
                        $(this).unbind().submit();
                    }
                });
            });

            $(".dataTables_info").addClass("mb-4");

            $('#make-payment-modal #employee_id').change(function(e) {
                let amount = $(this).find(':selected').data('salary');
                $('#make-payment-modal #amount').val(amount);
            });

            $('#make-payment-modal #type').change(function(e) {
                if ($(this).val() == 'Bonus') {
                    $('#make-payment-modal .bonus-input').show();
                } else {
                    $('#make-payment-modal .bonus-input').hide();
                }
            });
        });
    </script>
@endpush
