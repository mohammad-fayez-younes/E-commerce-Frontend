@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                    class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
        </div>

        <!-- Content Row -->
        <div class="row">

            <!-- Pending Requests Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    New Customers</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['new_customers'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Incomplete Orders
                                </div>
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                            {{ $data['incomplete_orders_count'] }}</div>
                                    </div>
                                    <div class="col">
                                        <div class="progress progress-sm mr-2">
                                            <div class="progress-bar bg-info" role="progressbar"
                                                style="width: {{ $data['incomplete_orders_count'] * 10 }}%"
                                                aria-valuenow="{{ $data['incomplete_orders_count'] }}" aria-valuemin="0"
                                                aria-valuemax="{{ $data['complete_orders_count'] }}"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Sales (Day)</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">${{ $data['day_sales'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Sales (Month)</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">${{ $data['month_sales'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Content Row -->

        <div class="row">

            <!-- Area Chart -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4">
                    <!-- Card Header - Dropdown -->
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Sales Overview</h6>
                        <div class="dropdown no-arrow">
                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                aria-labelledby="dropdownMenuLink">
                                <div class="dropdown-header">Dropdown Header:</div>
                                <a class="dropdown-item" href="#">Action</a>
                            </div>
                        </div>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="chart-area">
                            <canvas id="myAreaChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pie Chart -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4">
                    <!-- Card Header - Dropdown -->
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Top Sale Products</h6>
                        <div class="dropdown no-arrow">
                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                aria-labelledby="dropdownMenuLink">
                                <div class="dropdown-header">Dropdown Header:</div>
                                <a class="dropdown-item" href="#">Action</a>
                            </div>
                        </div>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="chart-pie pt-4 pb-2">
                            <canvas id="myPieChart"></canvas>
                        </div>
                        <div class="mt-4 text-center small">
                            @php
                                $colors_text = ['text-primary', 'text-success', 'text-info'];
                            @endphp

                            @foreach ($data['top_products'] as $index => $item)
                                <span class="mr-2">
                                    <i class="fas fa-circle {{ $colors_text[$index] ?? 'text-secondary' }}"></i>
                                    {{ $item['product_name'] }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Row -->
        <div class="row">

            <div class="col-lg-6 mb-4">

                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Incomplete Orders</h6>
                    </div>
                    @php
                        $colors = [
                            'pending' => 'bg-warning',
                            'shipped' => 'bg-info',
                            'completed' => 'bg-success',
                            'canceled' => 'bg-danger',
                        ];
                    @endphp
                    @foreach ($data['incomplete_orders'] as $item)
                        @php
                            $value =
                                $item['status'] === 'canceled'
                                    ? 0
                                    : ($item['status'] === 'pending'
                                        ? 25
                                        : ($item['status'] === 'shipped'
                                            ? 50
                                            : 100));
                        @endphp
                        <div class="card-body">
                            <h4 class="small font-weight-bold">{{ $item['customer_name'] }}
                                @php
                                    $status =
                                        $item['status'] == 'pending'
                                            ? ['shipped', 'canceled']
                                            : ($item['status'] == 'shipped'
                                                ? ['completed']
                                                : []);
                                @endphp
                                <span class="float-right">
                                    <form action="{{ route('orders.update', $item['id']) }}" method="post">
                                        @csrf
                                        @method('PATCH')
                                        <div class="dropdown">
                                            <span
                                                class="badge {{ $colors[$item['status']] }} {{ !empty($status) ? 'dropdown-toggle' : '' }}"
                                                style="cursor:pointer" data-bs-toggle="dropdown">
                                                {{ $item['status'] }}
                                            </span>
                                            @if (!empty($status))
                                                <ul class="dropdown-menu">
                                                    @foreach ($status as $i)
                                                        <li>
                                                            <button class="dropdown-item" type="submit" name="status"
                                                                value="{{ $i }}">
                                                                {{ $i }}
                                                            </button>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                    </form>
                                </span>
                            </h4>
                            <div class="progress mb-4">
                                <div class="progress-bar {{ $colors[$item['status']] }}" role="progressbar"
                                    style="width: {{ $value }}%" aria-valuenow="{{ $value }}"
                                    aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <script>
        const profits = @json($data['profits']);
        const data = Array(12).fill(0);

        profits.forEach(item => {
            const monthIndex = item.month_number - 1;
            data[monthIndex] = parseFloat(item.total_profit);
        });

        const topProducts = @json($data['top_products']);
        const labels = topProducts.map(item => item.product_name);
        const quantities = topProducts.map(item => item.total_quantity);
    </script>
@endsection
