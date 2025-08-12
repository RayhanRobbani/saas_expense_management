@extends('layouts.factory')
@section('title', __('All Expenses'))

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
                    <h4 class="fw-semibold mb-8">{{ __('List of Expenses') }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
                            </li>
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('factory.dashboard', factory_id()) }}">{{ __(factory_name()) }}</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Expenses') }}</li>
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
                            <h5 class="mb-05">{{ __('All Expenses') }}</h5>
                            <div>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#create-modal" data-bs-whatever="@getbootstrap">
                                    <i class="ti ti-plus"></i>
                                    {{ __('Add') }}
                                </button>
                            </div>
                        </div>
                        <form action="{{ route('expenses.index') }}" method="POST" class="table-filter my-3">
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
                                        <th>{{ __('Category') }}</th>
                                        <th>{{ __('Voucher Type') }}</th>
                                        <th>{{ __('Voucher Number') }}</th>
                                        <th>{{ __('Additional Note') }}</th>
                                        <th>{{ __('Amount') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                    <!-- end row -->
                                </thead>
                                <tbody>
                                    <!-- start row -->
                                    @foreach ($expenses as $expense)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $expense->date }}</td>
                                            <td>{{ $expense->expense_category->name }}</td>
                                            <td>{{ $expense->voucher_type }}</td>
                                            <td>{{ $expense->voucher_number }}</td>
                                            <td>{{ $expense->additional_note }}</td>
                                            <td>৳{{ $expense->amount }}</td>
                                            <td class="d-flex">
                                                <a href="{{ route('expenses.print-voucher', $expense) }}" target="_blank"
                                                    class="btn btn-sm mb-1 me-3 waves-effect waves-light btn-rounded btn-outline-secondary"><i
                                                        class="fa fa-print"></i></a>
                                                @role('admin')
                                                    <button type="button" data-id="{{ $expense->id }}" data-bs-toggle="modal"
                                                        data-bs-target="#edit-modal" data-bs-whatever="@getbootstrap"
                                                        class="btn btn-sm mb-1 me-3 waves-effect waves-light btn-rounded btn-outline-primary edit-button">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('expenses.destroy', $expense) }}" class="delete"
                                                        method="POST">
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

    <div class="modal fade" data-bs-backdrop='static' id="create-modal" tabindex="-1" aria-labelledby="exampleModalLabel1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="exampleModalLabel1">
                        Add Expense
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('expenses.store') }}" method="POST">
                    <div class="modal-body">
                        @csrf
                        <div class="form-floating mb-3">
                            <input type="date" class="form-control @error('date') is-invalid @enderror" id="date"
                                name="date" value="{{ now()->format('Y-m-d') }}" required />
                            <label for="date">{{ __('Date') }}</label>
                        </div>
                        <div class="mb-3">
                            <label for="expense_category_id" class="control-label">{{ __('Expense Category') }}</label>
                            <select class="form-control form-select @error('expense_category_id') is-invalid @enderror"
                                data-placeholder="All" id="expense_category_id" name="expense_category_id"
                                tabindex="1" required>
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                @foreach ($expense_categories as $expense_category)
                                    <option value="{{ $expense_category->id }}">{{ $expense_category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="voucher_type" class="control-label">{{ __('Transaction Type') }}</label>
                            <select class="form-control form-select @error('voucher_type') is-invalid @enderror"
                                data-placeholder="All" id="voucher_type" name="voucher_type" tabindex="1">
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                <option value="Payment" @selected(old('voucher_type') == 'Payment')>Payment</option>
                                <option value="Receipt" @selected(old('voucher_type') == 'Receipt')>Receipt</option>
                            </select>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control @error('amount') is-invalid @enderror"
                                id="amount" name="amount" placeholder="{{ __('Amount') }}" required />
                            <label for="amount">{{ __('Amount') }}</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('additional_note') is-invalid @enderror"
                                id="additional_note" name="additional_note" placeholder="{{ __('Additional Note') }}" />
                            <label for="additional_note">{{ __('Additional Note') }}</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">
                            Add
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

    <div class="modal fade" data-bs-backdrop='static' id="edit-modal" tabindex="-1"
        aria-labelledby="exampleModalLabel1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="exampleModalLabel1">
                        Edit Employee
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="#" method="POST" id="edit-form">
                    <div class="modal-body">
                        @method('PUT')
                        @csrf
                        <div class="form-floating mb-3">
                            <input type="date" class="form-control @error('date') is-invalid @enderror" id="date"
                                name="date" value="{{ now()->format('Y-m-d') }}" required />
                            <label for="date">{{ __('Date') }}</label>
                        </div>
                        <div class="mb-3">
                            <label for="expense_category_id" class="control-label">{{ __('Expense Category') }}</label>
                            <select class="form-control form-select @error('expense_category_id') is-invalid @enderror"
                                data-placeholder="All" id="expense_category_id" name="expense_category_id"
                                tabindex="1" required>
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                @foreach ($expense_categories as $expense_category)
                                    <option value="{{ $expense_category->id }}">{{ $expense_category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="voucher_type" class="control-label">{{ __('Transaction Type') }}</label>
                            <select class="form-control form-select @error('voucher_type') is-invalid @enderror"
                                data-placeholder="All" id="voucher_type" name="voucher_type" tabindex="1">
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                <option value="Payment" @selected(old('voucher_type') == 'Payment')>Payment</option>
                                <option value="Receipt" @selected(old('voucher_type') == 'Receipt')>Receipt</option>
                            </select>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control @error('amount') is-invalid @enderror"
                                id="amount" name="amount" placeholder="{{ __('Amount') }}" required />
                            <label for="amount">{{ __('Amount') }}</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('voucher_number') is-invalid @enderror"
                                id="voucher_number" name="voucher_number" placeholder="{{ __('Voucher No.') }}"
                                readonly />
                            <label for="voucher_number">{{ __('Voucher No.') }}</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('additional_note') is-invalid @enderror"
                                id="additional_note" name="additional_note" placeholder="{{ __('Additional Note') }}" />
                            <label for="additional_note">{{ __('Additional Note') }}</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">
                            Update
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

            $(".edit-button").click(function(e) {
                e.preventDefault();
                let id = $(this).data('id');
                $.ajax({
                    type: "get",
                    url: `/expenses/${id}/edit`,
                    data: "",
                    dataType: "json",
                    success: function(response) {
                        $("#edit-form").attr("action", `/expenses/${id}`);
                        $('#edit-form #date').val(response.date);
                        $('#edit-form #expense_category_id').val(response.expense_category_id);
                        $('#edit-form #voucher_type').val(response.voucher_type);
                        if (response.voucher_type == 'Payment') {
                            $('#edit-form #amount').val(-response.amount);
                        } else {
                            $('#edit-form #amount').val(response.amount);
                        }
                        $('#edit-form #voucher_number').val(response.voucher_number);
                        $('#edit-form #additional_note').val(response.additional_note);
                    }
                });
            });

            $('#date_from, #date_to').change(function(e) {
                e.preventDefault();
                $('form.table-filter').unbind().submit();
            });
        });
    </script>
@endpush
