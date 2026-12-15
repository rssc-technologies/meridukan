@php
    $menuItems = [
        ['label' => 'Dashboard', 'icon' => 'bx bx-home-alt', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
        ['label' => 'Shop Categories', 'icon' => 'bx bx-store', 'route' => 'admin.shop-categories.index', 'active' => 'admin.shop-categories.*'],
        ['label' => 'Basic Pages', 'icon' => 'bx bx-file', 'route' => 'admin.basic-pages.index', 'active' => 'admin.basic-pages.*'],
        ['label' => 'Customers', 'icon' => 'bx bx-user', 'route' => 'admin.customers.index', 'active' => 'admin.customers.*'],
        ['label' => 'Shopkeepers', 'icon' => 'bx bx-user-pin', 'route' => 'admin.shopkeepers.index', 'active' => 'admin.shopkeepers.*'],
        ['label' => 'Orders', 'icon' => 'bx bx-cart-alt', 'route' => 'admin.orders.index', 'active' => 'admin.orders.*'],
        ['label' => 'Billing', 'icon' => 'bx bx-rupee', 'route' => 'admin.billing.index', 'active' => 'admin.billing.*'],
    ];
@endphp

<div class="primary-menu">
    <nav class="navbar navbar-expand-lg align-items-center">
        <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
            <div class="offcanvas-header border-bottom">
                <div class="d-flex align-items-center">
                    <div>
                        <img src="{{ asset('admin/assets/img/logo/logo.png') }}" class="logo-icon" alt="logo icon">
                    </div>
                    <div>
                        <h4 class="logo-text">Meri Dukan</h4>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>

            <div class="offcanvas-body">
                <ul class="navbar-nav align-items-center flex-grow-1">
                    @foreach ($menuItems as $item)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs($item['active']) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                                <div class="parent-icon"><i class="{{ $item['icon'] }}"></i></div>
                                <div class="menu-title d-flex align-items-center">{{ $item['label'] }}</div>
                            </a>
                        </li>
                    @endforeach

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.logout') }}"
                           onclick="event.preventDefault(); document.getElementById('adminSidebarLogoutForm').submit();">
                            <div class="parent-icon"><i class="bx bx-log-out-circle"></i></div>
                            <div class="menu-title d-flex align-items-center">Logout</div>
                        </a>
                        <form id="adminSidebarLogoutForm" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>
