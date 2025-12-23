<!doctype html>
<html lang="ar" class="semi-dark" dir="rtl">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('admin_assets_rtl/images/favicon-32x32.png') }}" type="image/png" />
    <!--plugins-->
    <link href="{{ asset('admin_assets_rtl/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin_assets_rtl/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin_assets_rtl/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
    <!-- Bootstrap CSS -->
    <link href="{{ asset('admin_assets_rtl/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin_assets_rtl/css/bootstrap-extended.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin_assets_rtl/css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin_assets_rtl/css/icons.css') }}" rel="stylesheet">
    {{-- داتا تيبل
                    --}}

    <link href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.css" rel="stylesheet">
    {{-- ---------- --}}
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- loader-->
    <link href="{{ asset('admin_assets_rtl/css/pace.min.css') }}" rel="stylesheet" />
    <!--Theme Styles-->
    <link href="{{ asset('admin_assets_rtl/css/dark-theme.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin_assets_rtl/css/light-theme.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin_assets_rtl/css/semi-dark.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin_assets_rtl/css/header-colors.css') }}" rel="stylesheet" />

    @yield('tittle')
    @yield('css')
</head>

<body>
    <!--start top header-->
    @include('admin.include.header')
    <!--end top header-->
    @include('admin.include.sidebar')
    <!--end sidebar -->
    <!--start wrapper-->

    <div class="wrapper">
        <main class="page-content">
            @yield('content')
        </main>


        <!--start overlay-->
        <div class="overlay nav-toggle-icon"></div>
        <!--end overlay-->

        <!--Start Back To Top Button-->
        <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
        <!--End Back To Top Button-->

        <!--end wrapper-->
    </div>

    <!-- Bootstrap bundle JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <!--plugins-->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/js/pace.min.js') }}"></script>
    {{-- <script src="{{ asset('assets/plugins/chartjs/js/Chart.min.js') }}"></script> --}}
    <script src="{{ asset('assets/plugins/chartjs/js/Chart.extension.js') }}"></script>
    {{-- <script src="{{ asset('assets/plugins/apexcharts-bundle/js/apexcharts.min.js') }}"></script> --}}
    <!--app-->
    {{-- <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="{{ asset('assets/js/index.js') }}"></script> --}}
    {{-- AJAX --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="{{ asset('assets/js/metisMenu.min.js') }}"></script> <!-- إذا كنت تحتاجه -->
    <script src="{{ asset('assets/js/perfect-scrollbar.min.js') }}"></script>
    {{-- هاد مهم لاضافة البيانات على الجدول  --}}
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
    {{-- -------------------------------------------------------------------- --}}
    <script>
        new PerfectScrollbar(".best-product")
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @yield('js')

</body>

</html>
