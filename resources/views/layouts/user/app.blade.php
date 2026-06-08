<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Customer - Penyewaan Alat Camping</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

    <link href="{{ asset('adminbsb/plugins/bootstrap/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('adminbsb/plugins/node-waves/waves.css') }}" rel="stylesheet" />
    <link href="{{ asset('adminbsb/plugins/animate-css/animate.css') }}" rel="stylesheet" />
    <link href="{{ asset('adminbsb/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('adminbsb/css/themes/all-themes.css') }}" rel="stylesheet" />
</head>

<body class="theme-blue">
    <div class="page-loader-wrapper">
        <div class="loader">
            <div class="preloader">
                <div class="spinner-layer pl-blue">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
            <p>Please wait...</p>
        </div>
    </div>
    @include('layouts.user.navbar')

    @include('layouts.user.sidebar')

    <section class="content">
        <div class="container-fluid">
            @yield('content')
        </div>
    </section>

    <script src="{{ asset('adminbsb/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminbsb/plugins/bootstrap/js/bootstrap.js') }}"></script>
    <script src="{{ asset('adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
    <script src="{{ asset('adminbsb/plugins/jquery-slimscroll/jquery.slimscroll.js') }}"></script>
    <script src="{{ asset('adminbsb/plugins/node-waves/waves.js') }}"></script>
    <script src="{{ asset('adminbsb/js/admin.js') }}"></script>
</body>
</html>
