@extends('layouts.factory')
@section('title', __('All Products'))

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
                    <h4 class="fw-semibold mb-8">{{ __('List of Products') }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
                            </li>
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('factory.dashboard', factory_id()) }}">{{ __(factory_name()) }}</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Products') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('List Products') }}</li>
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
                            <h5 class="mb-05">{{ __('All Products') }}</h5>
                            <div>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#create-modal" data-bs-whatever="@getbootstrap">
                                    <i class="ti ti-plus"></i>
                                    {{ __('Add') }}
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
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Product Type') }}</th>
                                        <th>{{ __('Unit') }}</th>
                                        <th>{{ __('Stock') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                    <!-- end row -->
                                </thead>
                                <tbody>
                                    <!-- start row -->
                                    @foreach ($products as $product)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->type }}</td>
                                            <td>{{ $product->product_unit->name }}</td>
                                            <td>{{ $product->product_stocks->sum('quantity') }}</td>
                                            <td class="d-flex">
                                                @role('admin')
                                                    <button type="button" data-id="{{ $product->id }}" data-bs-toggle="modal"
                                                        data-bs-target="#edit-modal" data-bs-whatever="@getbootstrap"
                                                        class="btn btn-sm mb-1 me-3 waves-effect waves-light btn-rounded btn-outline-primary edit-button">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('products.destroy', $product) }}" class="delete"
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
                        Add Product
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('products.store') }}" method="POST">
                    <div class="modal-body">
                        @csrf
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" placeholder="{{ __('Name') }}" required />
                            <label for="name">{{ __('Name') }}</label>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="control-label">{{ __('Product Type') }}</label>
                            <select class="form-control form-select @error('type') is-invalid @enderror"
                                data-placeholder="All" id="type" name="type" tabindex="1">
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                <option value="Raw Material" @selected(old('type') == 'Raw Material')>Raw Material</option>
                                <option value="Finished Good" @selected(old('type') == 'Finished Good')>Finished Good</option>
                                <option value="By-product" @selected(old('type') == 'By-product')>By-product</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="product_unit_id" class="control-label">{{ __('Product Unit') }}</label>
                            <select class="form-control form-select @error('product_unit_id') is-invalid @enderror"
                                data-placeholder="All" id="product_unit_id" name="product_unit_id" tabindex="1"
                                required>
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                @foreach ($product_units as $product_unit)
                                    <option value="{{ $product_unit->id }}">{{ $product_unit->name }}</option>
                                @endforeach
                            </select>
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
                        Edit Product
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="#" method="POST" id="edit-form">
                    <div class="modal-body">
                        @method('PUT')
                        @csrf
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" placeholder="{{ __('Name') }}" required />
                            <label for="name">{{ __('Name') }}</label>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="control-label">{{ __('Product Type') }}</label>
                            <select class="form-control form-select @error('type') is-invalid @enderror"
                                data-placeholder="All" id="type" name="type" tabindex="1">
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                <option value="Raw Material" @selected(old('type') == 'Raw Material')>Raw Material</option>
                                <option value="Finished Good" @selected(old('type') == 'Finished Good')>Finished Good</option>
                                <option value="By-product" @selected(old('type') == 'By-product')>By-product</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="product_unit_id" class="control-label">{{ __('Product Unit') }}</label>
                            <select class="form-control form-select @error('product_unit_id') is-invalid @enderror"
                                data-placeholder="All" id="product_unit_id" name="product_unit_id" tabindex="1"
                                required>
                                <option value="" selected disabled>{{ __('-- select --') }}
                                </option>
                                @foreach ($product_units as $product_unit)
                                    <option value="{{ $product_unit->id }}">{{ $product_unit->name }}</option>
                                @endforeach
                            </select>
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
                    url: `/products/${id}/edit`,
                    data: "",
                    dataType: "json",
                    success: function(response) {
                        $("#edit-form").attr("action", `/products/${id}`);
                        $('#edit-form #name').val(response.name);
                        $('#edit-form #product_unit_id').val(response.product_unit_id);
                        $('#edit-form #type').val(response.type);
                    }
                });
            });
        });
    </script>
@endpush
