@extends('layouts.factory')
@section('title', __('All Salary Payments'))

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
                    <h4 class="fw-semibold mb-8">{{ __('List of Salary Payments') }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
                            </li>
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('factory.dashboard', factory_id()) }}">{{ __(factory_name()) }}</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Employees') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Payment History') }}</li>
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
                            <h5 class="mb-05">{{ __('All Salary Payments') }}</h5>
                        </div>
                        <form action="{{ route('employee-salary-payments.index') }}" method="POST"
                            class="table-filter my-3">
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
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table id="table_basic" class="table border table-bordered display nowrap align-middle"
                                style="width: 100%">
                                <thead>
                                    <!-- start row -->
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Payment Type') }}</th>
                                        <th>{{ __('Amount') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                    <!-- end row -->
                                </thead>
                                <tbody>
                                    <!-- start row -->
                                    @foreach ($employee_salary_payments as $employee_salary_payment)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $employee_salary_payment->date }}</td>
                                            <td>{{ $employee_salary_payment->employee->name }}</td>
                                            <td>{{ $employee_salary_payment->type }}</td>
                                            <td>৳{{ $employee_salary_payment->amount }}</td>
                                            <td class="d-flex">
                                                <a href="{{ route('employee-salary-payments.print-voucher', $employee_salary_payment) }}" target="_blank"
                                                    class="btn btn-sm mb-1 me-3 waves-effect waves-light btn-rounded btn-outline-secondary"><i
                                                        class="fa fa-print"></i></a>
                                                @role('admin')
                                                    <form
                                                        action="{{ route('employee-salary-payments.destroy', $employee_salary_payment) }}"
                                                        class="delete" method="POST">
                                                        @method('DELETE')
                                                        @csrf
                                                        <button
                                                            class="btn btn-sm mb-1 waves-effect waves-light btn-rounded btn-outline-danger">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endrole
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

            $('#date_from, #date_to').change(function(e) {
                e.preventDefault();
                $('form.table-filter').unbind().submit();
            });
        });
    </script>
@endpush
