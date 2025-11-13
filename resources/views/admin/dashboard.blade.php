@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Dashboard</h1>
            </div>
            <div class="col-sm-6 text-right">
                {{-- Optional: breadcrumbs or actions --}}
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">

            <!-- Total Orders -->
            <div class="col-lg-4 col-6">							
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $totalOrders }}</h3>
                        <p>Total Orders</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <a href="{{ route('orders.index') }}" class="small-box-footer">
                        More info <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            
            <!-- Total Products -->
            <div class="col-lg-4 col-6">							
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $totalProducts }}</h3>
                        <p>Total Products</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <a href="{{ route('products.index') }}" class="small-box-footer">
                        More info <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Total Customers -->
            <div class="col-lg-4 col-6">							
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $totalCustomers }}</h3>
                        <p>Total Customers</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <a href="{{ route('users.index') }}" class="small-box-footer">
                        More info <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            
            <!-- Total Sale -->
            <div class="col-lg-4 col-6">							
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>${{ number_format($totalRevenue, 2) }}</h3>
                        <p>Total Sale</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>

            <!-- Revenue This Month -->
            <div class="col-lg-4 col-6">							
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>${{ number_format($revenueThisMonth, 2) }}</h3>
                        <p>Revenue This Month</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>
            </div>

            <!-- Revenue Last Month -->
            <div class="col-lg-4 col-6">							
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>${{ number_format($revenueLastMonth, 2) }}</h3>
                        <p>Revenue Last Month ({{ $lastMonthName }})</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-calendar-minus"></i>
                    </div>
                </div>
            </div>

            <!-- Revenue Last 30 Days -->
            <div class="col-lg-4 col-6">							
                <div class="small-box bg-dark">
                    <div class="inner">
                        <h3>${{ number_format($revenueLastThirtyDays, 2) }}</h3>
                        <p>Revenue Last 30 Days</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@section('customJs')
<script>
  console.log('Dashboard loaded');
</script>
@endsection
