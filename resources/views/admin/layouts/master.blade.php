@include('admin.layouts.header')

<body onload="info_noti()">
    <div class="wrapper">
        <div class="header-wrapper">
            @include('admin.layouts.navbar')
            @include('admin.layouts.sidebar')
        </div>

        <div class="page-wrapper">
            <div class="page-content">
                @include('admin.layouts.alerts')
                @yield('content')
            </div>
        </div>

        @include('admin.layouts.footer')
    </div>

    @include('admin.layouts.footer-scripts')
</body>

</html>
