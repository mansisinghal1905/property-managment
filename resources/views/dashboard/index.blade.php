@extends('layouts.app')
@section('page-title')
    {{ __('Dashboard') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item" aria-current="page">{{ __('Dashboard') }}</li>
@endsection

@push('script-page')
<script>
    var options = {
        chart: {
            type: 'area',
            height: 250,
            toolbar: {
                show: false
            }
        },
        colors: ['#2ca58d', '#0a2342'],
        dataLabels: {
            enabled: false
        },
        legend: {
            show: true,
            position: 'top'
        },
        markers: {
            size: 1,
            colors: ['#fff', '#fff', '#fff'],
            strokeColors: ['#2ca58d', '#0a2342'],
            strokeWidth: 1,
            shape: 'circle',
            hover: {
                size: 4
            }
        },
        stroke: {
            width: 2,
            curve: 'smooth'
        },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                type: 'vertical',
                inverseColors: false,
                opacityFrom: 0.5,
                opacityTo: 0
            }
        },
        grid: {
            show: false
        },
        series: [{
                name: "{{ __('Total Income') }}",
                data: {!! json_encode($result['incomeExpenseByMonth']['income']) !!}
            },
            {
                name: "{{ __('Total Expense') }}",
                data: {!! json_encode($result['incomeExpenseByMonth']['expense']) !!}
            }
        ],
        xaxis: {
            categories: {!! json_encode($result['incomeExpenseByMonth']['label']) !!},
            tooltip: {
                enabled: false
            },
            labels: {
                hideOverlappingLabels: true
            },
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            }
        }
    };
    var chart = new ApexCharts(document.querySelector('#incomeExpense'), options);
    chart.render();

</script>
@endpush

@php
    $settings = settings();

@endphp
@section('content')
    <div class="row">
        <!-- <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-secondary">
                                <i class="ti ti-building f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Property') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0">{{ $result['totalProperty'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-warning">
                                <i class="ti ti-3d-cube-sphere f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Unit') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0">{{ $result['totalUnit'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-primary">
                                <i class="ti ti-file-invoice f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Invoice') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0">{{ $settings['CURRENCY_SYMBOL'] }}<span
                                        class="count">{{ $result['totalIncome'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Expense') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0">{{ $settings['CURRENCY_SYMBOL'] }}<span
                                        class="count">{{ $result['totalExpense'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Number of Units') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['totalUnits'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Number of Units Rented') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['rentedUnits'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Number of Units Vacant') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['availableUnits'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Number of Units Expired') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['expiredUnits'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="col-lg-12 col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <h5 class="mb-1">{{ __('Analysis Report') }}</h5>
                        <p class="text-muted mb-2">{{ __('Income and Expense Overview') }}</p>
                    </div>

                </div>
                <div id="incomeExpense"></div>
            </div>
        </div>
    </div>

    <!-- Monthly Income -->
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5>{{ __('Monthly Income') }}</h5>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                <th>Month</th>
                                <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($monthly as $month => $amount)
                                <tr>
                                    <td>{{ $month }}</td>
                                    <td>{{ number_format($amount, 2) }}</td>
                                </tr>
                            @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
    

    <!-- {{-- quarterly --}} -->
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5>{{ __('Quarterly Income') }}</h5>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                <th>Quarterly</th>
                                <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($quarterly as $quarter => $amount)
                                <tr>
                                    <td>{{ $quarter }}</td>
                                    <td>{{ number_format($amount, 2) }}</td>
                                </tr>
                            @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
   

    <!-- {{-- halfYearly --}} -->
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5>{{ __('Half Yearly Income') }}</h5>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                <th>HalfYearly</th>
                                <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($halfYearly as $halfYear => $amount)
                                <tr>
                                    <td>{{ $halfYear }}</td>
                                    <td>{{ number_format($amount, 2) }}</td>
                                </tr>
                            @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
   

    <!-- {{-- yearly --}} -->
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5>{{ __('Yearly Income') }}</h5>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                <th>Yearly</th>
                                <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($yearly as $yearly => $amount)
                                <tr>
                                    <td>{{ $yearly }}</td>
                                    <td>{{ number_format($amount, 2) }}</td>
                                </tr>
                            @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
     
    <!-- OCCUPANCY DASHBOARD Start -->
    <div class="row">
        <h5>{{ __('OCCUPANCY DASHBOARD') }}</h5>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Rented Units') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['rentedUnits'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Available Units') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['availableUnits'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Booked Units') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['bookedUnits'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Terminated Units') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['terminatedUnits'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5>{{ __('OCCUPANCY DASHBOARD') }}</h5>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                <th>Tenant Name</th>
                                <th>Unit Number</th>
                                <th>Lease Start</th>
                                <th>Lease End</th>
                                <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($result['tenants'] as $tenant)
                                <tr>
                                    <td>{{ $tenant->user->name ?? 'N/A'}}</td>
                                    <td>{{ $tenant->units->unit_no ?? 'N/A' }}</td>
                                    <td>{{ $tenant->lease_start_date }}</td>
                                    <td>{{ $tenant->lease_end_date }}</td>
                                    <td>{{ optional($tenant->units)->status ?? '-' }}</td>
                                </tr>
                            @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
    
    <!-- EXPIRY DASHBOARD Start-->
    <div class="row">
        <h5>{{ __('EXPIRY DASHBOARD') }}</h5>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Expired') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['expiredUnits'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Expire in 30 Days') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['expiring30'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Expire in 60 Days') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['expiring60'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Expire in 90 Days') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['expiring90'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5>{{ __('EXPIRY DASHBOARD') }}</h5>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                <th>Tenant Name</th>
                                <th>Unit Number</th>
                                <th>Lease End Date</th>
                                <!-- <th>Status</th> -->
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($result['tenants'] as $tenant)
                                <tr>
                                    <td>{{ $tenant->user->name ?? 'N/A'}}</td>
                                    <td>{{ $tenant->units->unit_no ?? 'N/A' }}</td>
                                    <td>{{ $tenant->lease_end_date }}</td>
                                    <!-- <td>{{ $tenant->status }}</td> -->
                                </tr>
                            @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>


     <!-- RENTAL REPORT DASHBOARD Start-->
     <!-- <div class="row">
        <h5>{{ __('RENTAL REPORT DASHBOARD') }}</h5>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Expired') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['expiredUnits'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Expire in 30 Days') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['expiring30'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Expire in 60 Days') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['expiring60'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Expire in 90 Days') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['expiring90'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5>{{ __('RENTAL REPORT DASHBOARD') }}</h5>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                <th>{{ __('Unit Number') }}</th>
                                <th>{{ __('Tenant Name') }}</th>
                                <th>{{ __('Contract Start Date') }}</th>
                                <th>{{ __('Contract End Date') }}</th>
                                <th>{{ __('Rental Amount') }}</th>
                                <!-- <th>{{ __('Status') }}</th> -->
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($units as $unit)
                                <tr>
                                    <td>{{ $unit->unit_no }}</td>
                                    <td>{{ optional($unit->tenant)->user->name ?? '-' }}</td>
                                    <td>{{ optional($unit->tenant)->lease_start_date ?? '-' }}</td>
                                    <td>{{ optional($unit->tenant)->lease_end_date ?? '-' }}</td>
                                    <td>{{ optional($unit->tenant)->amount ?? '-' }}</td>
                                    <!-- <td>{{ $unit->status ?? '-' }}</td> -->
                                </tr>
                            @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- RENTAL FINANCIAL -->
    <div class="row">
        
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5>{{ __('RENTAL FINANCIAL') }}</h5>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                    <th>Total Unearned</th>
                                    <th>Total Earned</th>
                                    <th>Cleared PDC</th>
                                    <th>Uncleared PDC</th>
                                    <th>Bounced PDC</th>
                                    <!-- <th>PDC Cases</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                <td>{{ number_format($result['unearned'], 2) }}</td>
                                <td>{{ number_format($result['earned'], 2) }}</td>
                                <td>{{ number_format($result['clearedPdc'], 2) }}</td>
                                <td>{{ number_format($result['unclearedPdc'], 2) }}</td>
                                <td>{{ number_format($result['bouncedPdc'], 2) }}</td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <div class="row">
        <h5>{{ __('CHEQUE MANAGEMENT') }}</h5>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Cheques Received') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['totalCheques'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Cleared Cheques') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['totalCleared'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Upcoming Cheques') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['totalUpcoming'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger">
                                <i class="ti ti-exposure f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Bounced Cheques') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0"><span
                                        class="count">{{ $result['totalBounced'] }}</h4>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
