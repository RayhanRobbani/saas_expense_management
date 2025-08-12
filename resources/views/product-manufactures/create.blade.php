@extends('layouts.factory')
@section('title', __('New Product Manufacturing Batch'))

@section('content')
    <!-- --------------------------------------------------- -->
    <!--  Form Basic Start -->
    <!-- --------------------------------------------------- -->
    <div class="card bg-light-info shadow-none position-relative overflow-hidden">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">{{ __('Add Product Manufacturing Batch') }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
                            </li>
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('factory.dashboard', factory_id()) }}">{{ __(factory_name()) }}</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Products') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Enlist Manufacturing') }}</li>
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
                        <h5 class="mb-3">{{ __('New Product Manufacturing Batch') }}</h5>
                        <form action="{{ route('manufacture-batches.store') }}" method="POST">
                            @csrf
                            <div class="row mb-5" id="ingredient-products">
                                <h6 class="mb-3">{{ __('Raw Materials') }} <span class="text-danger">*</span></h6>
                                <div class="col-5">
                                    <div class="mb-3">
                                        <label class="control-label">{{ __('Product') }}</label>
                                        <select class="form-control form-select @error('product') is-invalid @enderror"
                                            data-placeholder="All" name="ingredient_products[0][product_id]" tabindex="1" required>
                                            <option value="" selected disabled>{{ __('-- select --') }}
                                            </option>
                                            @foreach ($product_ingredients as $product_ingredient)
                                                <option value="{{ $product_ingredient->id }}">
                                                    {{ $product_ingredient->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-5">
                                    <div class="form-floating mb-3">
                                        <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                                            name="ingredient_products[0][quantity]" value="{{ old('quantity') }}"
                                            placeholder="{{ __('Quantity') }}" required/>
                                        <label>{{ __('Quantity') }}</label>
                                        @error('quantity')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-2">
                                    <button type="button" id="add-ingredient-products"
                                        class="btn mb-1 mt-3 btn-primary btn-circle btn-sm d-inline-flex align-items-center justify-content-center">
                                        <i class="fs-5 ti ti-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row mb-5" id="end-products">
                                <h6 class="mb-3">{{ __('Finished Goods') }} <span class="text-danger">*</span></h6>
                                <div class="col-5">
                                    <div class="mb-3">
                                        <label class="control-label">{{ __('Product') }}</label>
                                        <select class="form-control form-select @error('product') is-invalid @enderror"
                                            data-placeholder="All" name="end_products[0][product_id]" tabindex="1" required>
                                            <option value="" selected disabled>{{ __('-- select --') }}
                                            </option>
                                            @foreach ($product_ends as $product_end)
                                                <option value="{{ $product_end->id }}">
                                                    {{ $product_end->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-5">
                                    <div class="form-floating mb-3">
                                        <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                                            name="end_products[0][quantity]" value="{{ old('quantity') }}"
                                            placeholder="{{ __('Quantity') }}" required/>
                                        <label>{{ __('Quantity') }}</label>
                                        @error('quantity')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-2">
                                    <button type="button" id="add-end-products"
                                        class="btn mb-1 mt-3 btn-primary btn-circle btn-sm d-inline-flex align-items-center justify-content-center">
                                        <i class="fs-5 ti ti-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row" id="by-products">
                                <h6 class="mb-3">{{ __('By-Products') }}</h6>
                                <div class="col-5">
                                    <div class="mb-3">
                                        <label class="control-label">{{ __('Product') }}</label>
                                        <select class="form-control form-select @error('product') is-invalid @enderror"
                                            data-placeholder="All" name="by_products[0][product_id]" tabindex="1">
                                            <option value="" selected disabled>{{ __('-- select --') }}
                                            </option>
                                            @foreach ($product_bys as $product_by)
                                                <option value="{{ $product_by->id }}">
                                                    {{ $product_by->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-5">
                                    <div class="form-floating mb-3">
                                        <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                                            name="by_products[0][quantity]" value="{{ old('quantity') }}"
                                            placeholder="{{ __('Quantity') }}" />
                                        <label>{{ __('Quantity') }}</label>
                                        @error('quantity')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-2">
                                    <button type="button" id="add-by-products"
                                        class="btn mb-1 mt-3 btn-primary btn-circle btn-sm d-inline-flex align-items-center justify-content-center">
                                        <i class="fs-5 ti ti-plus"></i>
                                    </button>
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
            let ingredient_product_index = 1;
            let end_product_index = 1;
            let by_product_index = 1;

            $('#add-ingredient-products').click(function(e) {
                e.preventDefault();
                let input = `
                <div class="col-5">
                    <div class="mb-3">
                        <label class="control-label">{{ __('Product') }}</label>
                        <select class="form-control form-select @error('product') is-invalid @enderror"
                            data-placeholder="All" name="ingredient_products[${ingredient_product_index}][product_id]" tabindex="1" required>
                            <option value="" selected disabled>{{ __('-- select --') }}
                            </option>
                            @foreach ($product_ingredients as $product_ingredient)
                                <option value="{{ $product_ingredient->id }}">
                                    {{ $product_ingredient->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-5">
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                            name="ingredient_products[${ingredient_product_index}][quantity]" value="{{ old('quantity') }}"
                            placeholder="{{ __('Quantity') }}" required/>
                        <label>{{ __('Quantity') }}</label>
                        @error('quantity')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="col-2">
                    <button type="button" id="delete-ingredient-products"
                        class="btn mb-1 mt-3 btn-danger btn-circle btn-sm d-inline-flex align-items-center justify-content-center">
                        <i class="fs-5 ti ti-minus"></i>
                    </button>
                </div>
                `;
                $('#ingredient-products').append(input);
                ingredient_product_index++;
            });

            $('#ingredient-products').on('click', '#delete-ingredient-products', function() {
                $(this).parents('.col-2').prev().remove();
                $(this).parents('.col-2').prev().remove();
                $(this).parents('.col-2').remove();
            });

            $('#add-end-products').click(function(e) {
                e.preventDefault();
                let input = `
                <div class="col-5">
                    <div class="mb-3">
                        <label class="control-label">{{ __('Product') }}</label>
                        <select class="form-control form-select @error('product') is-invalid @enderror"
                            data-placeholder="All" name="end_products[${end_product_index}][product_id]" tabindex="1" required>
                            <option value="" selected disabled>{{ __('-- select --') }}
                            </option>
                            @foreach ($product_ends as $product_end)
                                <option value="{{ $product_end->id }}">
                                    {{ $product_end->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-5">
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                            name="end_products[${end_product_index}][quantity]" value="{{ old('quantity') }}"
                            placeholder="{{ __('Quantity') }}" required/>
                        <label>{{ __('Quantity') }}</label>
                        @error('quantity')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="col-2">
                    <button type="button" id="delete-end-products"
                        class="btn mb-1 mt-3 btn-danger btn-circle btn-sm d-inline-flex align-items-center justify-content-center">
                        <i class="fs-5 ti ti-minus"></i>
                    </button>
                </div>
                `;
                $('#end-products').append(input);
                end_product_index++;
            });

            $('#end-products').on('click', '#delete-end-products', function() {
                $(this).parents('.col-2').prev().remove();
                $(this).parents('.col-2').prev().remove();
                $(this).parents('.col-2').remove();
            });

            $('#add-by-products').click(function(e) {
                e.preventDefault();
                let input = `
                <div class="col-5">
                    <div class="mb-3">
                        <label class="control-label">{{ __('Product') }}</label>
                        <select class="form-control form-select @error('product') is-invalid @enderror"
                            data-placeholder="All" name="by_products[${by_product_index}][product_id]" tabindex="1">
                            <option value="" selected disabled>{{ __('-- select --') }}
                            </option>
                            @foreach ($product_bys as $product_by)
                                <option value="{{ $product_by->id }}">
                                    {{ $product_by->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-5">
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                            name="by_products[${by_product_index}][quantity]" value="{{ old('quantity') }}"
                            placeholder="{{ __('Quantity') }}" />
                        <label>{{ __('Quantity') }}</label>
                        @error('quantity')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="col-2">
                    <button type="button" id="delete-by-products"
                        class="btn mb-1 mt-3 btn-danger btn-circle btn-sm d-inline-flex align-items-center justify-content-center">
                        <i class="fs-5 ti ti-minus"></i>
                    </button>
                </div>
                `;
                $('#by-products').append(input);
                by_product_index++;
            });

            $('#by-products').on('click', '#delete-by-products', function() {
                $(this).parents('.col-2').prev().remove();
                $(this).parents('.col-2').prev().remove();
                $(this).parents('.col-2').remove();
            });
        });
    </script>
@endpush
