@extends('admin.layouts.master')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-2 row-cols-xxl-4">
        <a href="{{Route('admin.customers.index')}}">
            <div class="col">
                <div class="card radius-10 bg-gradient-cosmic">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-auto">
                                <p class="mb-0 text-white">Total Cutomers</p>
                                <h4 class="my-1 text-white">{{ number_format($stats['totalCustomers'] ?? 0) }}</h4>
                                <p class="mb-0 font-13 text-white">Registered Customers in the platform</p>
                            </div>
                            <div><i class="bx bx-user-circle fs-1 text-white"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
        <a href="{{Route('admin.shopkeepers.index')}}">
            <div class="col">
                <div class="card radius-10 bg-gradient-ibiza">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-auto">
                                <p class="mb-0 text-white">Total Shopkeepers</p>
                                <h4 class="my-1 text-white">{{ number_format($stats['totalShopkeepers'] ?? 0) }}</h4>
                                <p class="mb-0 font-13 text-white">Registered Shopkeepers in the platform</p>
                            </div>
                            <div><i class="bx bx-box fs-1 text-white"></i></div>
                        </div>
                    </div>
                </div>
            </div> 
        </a>
       <a href="{{Route('admin.orders.index')}}">
            <div class="col">
                <div class="card radius-10 bg-gradient-ohhappiness">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-auto">
                                <p class="mb-0 text-white">Total Orders</p>
                                <h4 class="my-1 text-white">{{ number_format($stats['totalOrders'] ?? 0) }}</h4>
                                <p class="mb-0 font-13 text-white">Orders created by customers</p>
                            </div>
                            <div><i class="bx bx-cart fs-1 text-white"></i></div>
                        </div>
                    </div>
                </div>
            </div>
       </a>
        <a href="{{Route('admin.shop-categories.index')}}">
            <div class="col">
                <div class="card radius-10 bg-gradient-kyoto">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-auto">
                                <p class="mb-0 text-dark">Total Categories</p>
                                <h4 class="my-1 text-dark">{{ number_format($stats['totalCategories'] ?? 0) }}</h4>
                                <p class="mb-0 font-13 text-dark">Product categories configured</p>
                            </div>
                            <div><i class="bx bx-category fs-1 text-dark"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
        
    </div>

    <!-- <div class="row">
        <div class="col-12 col-lg-8 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-header bg-transparent">
                    <div class="d-flex align-items-center">
                        <div>
                            <h6 class="mb-0">Admin Overview</h6>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Module</th>
                                    <th>Status</th>
                                    <th>Route</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Authentication</td>
                                    <td><span class="badge bg-gradient-quepal text-white">Active</span></td>
                                    <td>/admin/login</td>
                                </tr>
                                <tr>
                                    <td>Dashboard</td>
                                    <td><span class="badge bg-gradient-ibiza text-white">Active</span></td>
                                    <td>/admin/dashboard</td>
                                </tr>
                                <tr>
                                    <td>Admin Guard</td>
                                    <td><span class="badge bg-gradient-deepblue text-white">Configured</span></td>
                                    <td>auth guard: admin</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-header bg-transparent">
                    <h6 class="mb-0">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.product-categories.index') }}" class="btn btn-light border radius-10 text-start"><i class="bx bx-category me-2"></i>Manage Product Categories</a>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-light border radius-10 text-start"><i class="bx bx-box me-2"></i>Manage Products</a>
                        <a href="{{ route('admin.shop-categories.index') }}" class="btn btn-light border radius-10 text-start"><i class="bx bx-store me-2"></i>Manage Shop Categories</a>
                        <a href="{{ route('admin.basic-pages.index') }}" class="btn btn-light border radius-10 text-start"><i class="bx bx-file me-2"></i>Manage Basic Pages</a>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
@endsection

@push('scripts')
    <script>
        // Reserved for dashboard-specific scripts.
    </script>
@endpush
