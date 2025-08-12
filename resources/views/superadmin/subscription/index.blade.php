@extends('layouts.app')
@section('title', __('Superadmin | All Subscriptions'))

@push('style')
    <!-- Prism Js -->
    <link rel="stylesheet" href="{{ asset('user-panel/libs/prismjs/themes/prism-okaidia.min.css') }}">
    <!-- Datatable -->
    <link rel="stylesheet" href="{{ asset('user-panel/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
@endpush

@section('content')
    <!-- --------------------------------------------------- -->
    <!--  Table Datatable Basic Start -->
    <!-- --------------------------------------------------- -->
    <div class="card bg-light-info shadow-none position-relative overflow-hidden">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">{{ __('List of Subscriptions') }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted "
                                    href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('Subscription') }}</li>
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
                            <h5 class="mb-05">{{ __('All Businesses') }}</h5>
                        </div>
                        <div class="table-responsive">
                            <table id="scroll_ver_hor" class="table border table-bordered display nowrap align-middle"
                                style="width: 100%">
                                <thead>
                                    <!-- start row -->
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('Subscription Time') }}</th>
                                        <th>{{ __('Business Name') }}</th>
                                        <th>{{ __('Payment Status') }}</th>
                                        <th>{{ __('Payment Amount') }}</th>
                                        <th>{{ __('Subscription Period') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                    <!-- end row -->
                                </thead>
                                <tbody>
                                    <!-- start row -->
                                    @foreach ($subscriptions as $subscription)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $subscription->created_at }}</td>
                                            <td>{{ $subscription->business->business_name }}</td>
                                            <td>{{ $subscription->payment_status }}</td>
                                            <td>{{ $subscription->payment_amount }}</td>
                                            <td>
                                                From: {{ $subscription->start_date }}
                                                <br>
                                                To: {{ $subscription->end_date }}
                                            </td>
                                            <td class="d-flex">
                                                <a href="{{ route('superadmin.subscription.edit', $subscription) }}"
                                                    class="btn btn-sm mb-1 me-1 waves-effect waves-light btn-rounded btn-outline-primary">
                                                    <i class="fa fa-edit"></i>
                                                </a>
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

    <script>
        $(document).ready(function() {
            $(".dt-buttons").addClass("mb-3");
            $(".dataTables_info").addClass("mb-4");
        });
    </script>
@endpush
