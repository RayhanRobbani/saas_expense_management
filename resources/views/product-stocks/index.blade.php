@extends('layouts.factory')
@section('title', __('All Product Stocks'))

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
                    <h4 class="fw-semibold mb-8">{{ __('List of Product Stocks') }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
                            </li>
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('factory.dashboard', factory_id()) }}">{{ __(factory_name()) }}</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Products') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Stock History') }}</li>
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
                            <h5 class="mb-05">{{ __('All Product Stocks') }}</h5>
                            <div>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#create-modal" data-bs-whatever="@getbootstrap">
                                    <i class="ti ti-plus"></i>
                                    {{ __('Add') }}
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <form action="" method="POST" class="table-filter my-3">
                                @method('GET')
                                @csrf
                                <div class="row">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                        <div class="form-floating mb-3">
                                            <input type="date" class="form-control" id="date" name="date"
                                                value="{{ $date }}" placeholder="{{ __('Date') }}" />
                                            <label for="date">{{ __('Date') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <table id="table_basic" class="table border table-bordered display nowrap align-middle"
                                style="width: 100%">
                                <thead>
                                    <!-- start row -->
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('Product') }}</th>
                                        <th>{{ __('Quantity') }}</th>
                                        <th>{{ __('Change Type') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                    <!-- end row -->
                                </thead>
                                <tbody>
                                    <!-- start row -->
                                    @foreach ($product_stocks as $product_stock)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $product_stock->product->name }}</td>
                                            <td>{{ $product_stock->quantity }}
                                                {{ $product_stock->product->product_unit->name }}</td>
                                            <td>{{ $product_stock->change_type }}</td>
                                            <td class="d-flex">
                                                @role('admin')
                                                    <button type="button" data-id="{{ $product_stock->id }}" data-bs-toggle="modal"
                                                        data-bs-target="#edit-modal" data-bs-whatever="@getbootstrap"
                                                        class="btn btn-sm mb-1 me-3 waves-effect waves-light btn-rounded btn-outline-primary edit-button">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('product-stocks.destroy', $product_stock) }}"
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

    <div class="modal fade" data-bs-backdrop='static' id="create-modal" tabindex="-1" aria-labelledby="exampleModalLabel1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="exampleModalLabel1">
                        Add Product Stock
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('product-stocks.store') }}" method="POST">
                    <div class="modal-body">
                        @csrf
                        <div class="form-floating mb-3">
                            <input type="date" class="form-control @error('date') is-invalid @enderror" id="date"
                                name="date" value="{{ now()->format('Y-m-d') }}" required />
                            <label for="date">{{ __('Date') }}</label>
                        </div>
                        <div class="mb-3">
                            <label for="product_id" class="control-label">{{ __('Product') }}</label>
                            <select class="form-control form-select @error('product_id') is-invalid @enderror"
                                data-placeholder="All" id="product_id" name="product_id" tabindex="1" required>
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="change_type" class="control-label">{{ __('Change Type') }}</label>
                            <select class="form-control form-select @error('change_type') is-invalid @enderror"
                                data-placeholder="All" id="change_type" name="change_type" tabindex="1">
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                <option value="Purchased" @selected(old('change_type') == 'Purchased')>Purchased</option>
                                <option value="Processed" @selected(old('change_type') == 'Processed')>Processed</option>
                                <option value="Surplus" @selected(old('change_type') == 'Surplus')>Surplus</option>
                                <option value="Sales Return" @selected(old('change_type') == 'Sales Return')>Sales Return</option>
                                <option value="Expired" @selected(old('change_type') == 'Expired')>Expired</option>
                                <option value="Damaged" @selected(old('change_type') == 'Damaged')>Damaged</option>
                                <option value="Delivered" @selected(old('change_type') == 'Delivered')>Delivered</option>
                                <option value="Process Short" @selected(old('change_type') == 'Process Short')>Process Short</option>
                            </select>
                            @error('change_type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                                id="quantity" name="quantity" placeholder="{{ __('Quantity') }}" required />
                            <label for="quantity">{{ __('Quantity') }}</label>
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

    <div class="modal fade" data-bs-backdrop='static' id="edit-modal" tabindex="-1" aria-labelledby="exampleModalLabel1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="exampleModalLabel1">
                        Edit Product Stock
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
                            <label for="product_id" class="control-label">{{ __('Product') }}</label>
                            <select class="form-control form-select @error('product_id') is-invalid @enderror"
                                data-placeholder="All" id="product_id" name="product_id" tabindex="1" required>
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="change_type" class="control-label">{{ __('Change Type') }}</label>
                            <select class="form-control form-select @error('change_type') is-invalid @enderror"
                                data-placeholder="All" id="change_type" name="change_type" tabindex="1">
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                <option value="Purchased" @selected(old('change_type') == 'Purchased')>Purchased</option>
                                <option value="Processed" @selected(old('change_type') == 'Processed')>Processed</option>
                                <option value="Surplus" @selected(old('change_type') == 'Surplus')>Surplus</option>
                                <option value="Sales Return" @selected(old('change_type') == 'Sales Return')>Sales Return</option>
                                <option value="Expired" @selected(old('change_type') == 'Expired')>Expired</option>
                                <option value="Damaged" @selected(old('change_type') == 'Damaged')>Damaged</option>
                                <option value="Delivered" @selected(old('change_type') == 'Delivered')>Delivered</option>
                                <option value="Process Short" @selected(old('change_type') == 'Process Short')>Process Short</option>
                            </select>
                            @error('change_type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                                id="quantity" name="quantity" placeholder="{{ __('Quantity') }}" required />
                            <label for="quantity">{{ __('Quantity') }}</label>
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

            $('#date').change(function(e) {
                e.preventDefault();
                $('form.table-filter').unbind().submit();
            });

            $(".edit-button").click(function(e) {
                e.preventDefault();
                let id = $(this).data('id');
                $.ajax({
                    type: "get",
                    url: `/product-stocks/${id}/edit`,
                    data: "",
                    dataType: "json",
                    success: function(response) {
                        $("#edit-form").attr("action", `/product-stocks/${id}`);
                        $('#edit-form #date').val(response.date);
                        $('#edit-form #product_id').val(response.product_id);
                        $('#edit-form #change_type').val(response.change_type);
                        $('#edit-form #quantity').val(response.quantity);
                    }
                });
            });
        });
    </script>
@endpush
