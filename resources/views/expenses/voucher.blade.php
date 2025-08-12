<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <!--  Title -->
    <title>Voucher - {{ config('app.name', 'Deliver-E') }}</title>
    <!--  Required Meta Tag -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="handheldfriendly" content="true" />
    <meta name="MobileOptimized" content="width" />
    <meta name="description" content="Deliver-E - Transportation Management System" />
    <meta name="author" content="FourBIT | Rayhan Robbani | rayhanrobbani1@gmail.com" />
    <meta name="keywords" content="Deliver-E, Transportation Management System" />
    <!--  Favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ asset('user-panel/images/logos/favicon.ico') }}" />
    <!-- Core Css -->
    @if (auth()->user()->app_setting->theme == 'light')
        <link id="themeColors" rel="stylesheet" href="{{ asset('user-panel/css/style.min.css') }}" />
    @endif

    @if (auth()->user()->app_setting->theme == 'dark')
        <link id="themeColors" rel="stylesheet" href="{{ asset('user-panel/css/style-dark.min.css') }}" />
    @endif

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
</head>

<body onload="window.print();">
    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <section class="datatables">
            <!-- scroll horizontal & vertical -->
            <div class="row">
                <div class="col-12">
                    <!-- --------------------- start Scroll - Vertical &amp; Horizontal ---------------- -->
                    {{-- <div class="card">
                        <div class="card-body"> --}}
                    <div class="table-responsive">
                        <div class="mb-2 d-flex justify-content-center">
                            <div class="text-center">
                                <h4 class="text-uppercase">{{ auth()->user()->business_name }}</h4>
                                <h6>{{ auth()->user()->business_location }}</h6>
                                <h6>Contact No: {{ auth()->user()->owner_contact }}</h6><br>
                                <h4>{{ $expense->voucher_type }}</h4>
                                <br>
                            </div>
                        </div>
                        <div class="mb-2 d-flex justify-content-between">
                            <h5>Voucher No: {{ $expense->voucher_number }}</h5>
                            <h5>Date: {{ $expense->date }}</h5>
                        </div>
                        <table id="basic_table" class="table border table-sm display nowrap align-middle"
                            style="width: 100%">
                            <thead>
                                <!-- start row -->
                                <tr>
                                    <th>{{ __('Accounts Head') }}</th>
                                    <th class="text-end">{{ __('Debit (in TK.)') }}</th>
                                    <th class="text-end">{{ __('Credit (in TK.)') }}</th>
                                </tr>
                                <!-- end row -->
                            </thead>
                            <tbody>
                                <!-- start row -->
                                <tr>
                                    <td>{{ $expense->expense_category->name }}</td>
                                    @if ($expense->voucher_type == 'Payment')
                                        <td class="text-end">{{ abs($expense->amount) }}</td>
                                        <td class="text-end">0</td>
                                    @else
                                        <td class="text-end">0</td>
                                        <td class="text-end">{{ abs($expense->amount) }}</td>
                                    @endif
                                </tr>
                                <tr>
                                    <td>{{ __('Cash') }}</td>
                                    @if ($expense->voucher_type == 'Payment')
                                        <td class="text-end">0</td>
                                        <td class="text-end">{{ abs($expense->amount) }}</td>
                                    @else
                                        <td class="text-end">{{ abs($expense->amount) }}</td>
                                        <td class="text-end">0</td>
                                    @endif
                                </tr>
                                <tr>
                                    <td class="text-end"><b>{{ __('Total') }}</b></td>
                                    <td class="text-end"><b>{{ abs($expense->amount) }}</b></td>
                                    <td class="text-end"><b>{{ abs($expense->amount) }}</b></td>
                                </tr>
                                <tr>
                                    <td colspan="3">
                                        <b>{{ __('Amount in words: ') }}</b>{{ ucwords(amountInWords(abs($expense->amount))) . __(' Taka Only') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3"><b>{{ __('Narration: ') }}</b>{{ $expense->additional_note }}
                                    </td>
                                </tr>
                                <!-- end row -->
                            </tbody>
                        </table>
                        <table class="table border table-sm display nowrap align-middle" style="width: 100%">
                            <tbody>
                                <tr class="text-center" style="height: 0px;">
                                    <td style="padding: 50px 15px 10px 15px;">
                                        <hr>Posted by
                                    </td>
                                    <td style="padding: 50px 15px 10px 15px;">
                                        <hr>Checked by
                                    </td>
                                    <td style="padding: 50px 15px 10px 15px;">
                                        <hr>Manager
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    {{-- </div>
                    </div> --}}
                    <!-- --------------------- end Scroll - Vertical &amp; Horizontal ---------------- -->
                </div>
            </div>
        </section>
    </div>
</body>

</html>
