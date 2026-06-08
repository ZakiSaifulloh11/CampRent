<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Daftar Akun | Sistem Sewa Alat Camping</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet"
        type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

    <!-- Bootstrap & Plugins Core -->
    <link href="{{ asset('adminbsb/plugins/bootstrap/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('adminbsb/plugins/node-waves/waves.css') }}" rel="stylesheet" />
    <link href="{{ asset('adminbsb/plugins/animate-css/animate.css') }}" rel="stylesheet" />
    <link href="{{ asset('adminbsb/css/style.css') }}" rel="stylesheet">

    <style>
        body.login-page {
            background-color: #f1f2f7 !important;
            background-image: radial-gradient(circle at top right, rgba(244, 67, 54, 0.12) 0%, transparent 40%) !important;
            margin: 0 !important;
            padding: 0 !important;
            height: 100vh !important;
            width: 100vw !important;
        }

        /* Trik wrapper melayang agar form mutlak berada di TENGAH LAYAR */
        .login-wrapper {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            z-index: 9999 !important;
        }

        .login-box {
            position: relative !important;
            top: unset !important;
            left: unset !important;
            margin: 0 auto !important;
            width: 400px !important;
            /* Sedikit lebih lebar untuk form register */
            max-width: 90% !important;
        }

        .login-box .logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-box .logo a {
            font-size: 28px;
            color: #e53935 !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            font-weight: 700;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .login-box .logo b {
            font-weight: 300;
            color: #444 !important;
        }

        .login-box .logo small {
            color: #777 !important;
            font-size: 13px;
            margin-top: 5px;
            display: block;
            letter-spacing: 0.5px;
        }

        /* Card Style - Serasi dengan card Dashboard */
        .login-box .card {
            background: #ffffff !important;
            border-radius: 4px !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08) !important;
            border: none !important;
            padding: 20px 15px;
            transition: all 0.3s ease;
        }

        .login-box .card:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12) !important;
        }

        .login-box .msg {
            color: #666;
            font-size: 14px;
            font-weight: 400;
            margin-bottom: 25px;
            text-align: center;
        }

        /* Input Custom Styling */
        .input-group {
            margin-bottom: 20px;
        }

        .input-group .input-group-addon {
            color: #555;
        }

        .form-line {
            border-bottom: 2px solid #ddd !important;
            transition: all 0.3s ease;
        }

        .form-line.focused {
            border-bottom: 2px solid #e53935 !important;
        }

        .form-control {
            font-size: 14px;
            color: #333;
        }

        /* Button Red Crimson */
        .btn-submit {
            background-color: #e53935 !important;
            color: #fff !important;
            font-weight: bold;
            font-size: 14px;
            padding: 8px 0;
            border-radius: 3px;
            box-shadow: 0 2px 5px rgba(229, 57, 53, 0.3) !important;
            transition: all 0.2s ease !important;
        }

        .btn-submit:hover,
        .btn-submit:focus {
            background-color: #d32f2f !important;
            box-shadow: 0 4px 10px rgba(211, 47, 47, 0.4) !important;
        }

        /* Link Navigation */
        .login-links a {
            color: #e53935;
            font-size: 13px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .login-links a:hover {
            color: #b71c1c;
            text-decoration: underline;
        }
    </style>
</head>

<body class="login-page">

    <!-- Wrapper penjamin posisi tengah -->
    <div class="login-wrapper">

        <div class="login-box">
            <div class="logo">
                <a href="javascript:void(0);">CAMPING<b>RENTAL</b></a>
                <small>Sistem Penyewaan Alat Camping Sederhana</small>
            </div>
            <div class="card">
                <div class="body">
                    <form id="sign_up" method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="msg">Daftar Akun Admin Baru</div>

                        <!-- Input Nama -->
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="material-icons">person</i>
                            </span>
                            <div class="form-line @error('name') error @enderror">
                                <input type="text" class="form-control" name="name" value="{{ old('name') }}"
                                    placeholder="Nama Lengkap" required autofocus autocomplete="name">
                            </div>
                            @error('name')
                                <small class="text-danger"
                                    style="display:block; margin-top:5px;">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Input Email -->
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="material-icons">email</i>
                            </span>
                            <div class="form-line @error('email') error @enderror">
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}"
                                    placeholder="Alamat Email" required autocomplete="username">
                            </div>
                            @error('email')
                                <small class="text-danger"
                                    style="display:block; margin-top:5px;">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Input Password -->
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="material-icons">lock</i>
                            </span>
                            <div class="form-line @error('password') error @enderror">
                                <input type="password" class="form-control" name="password"
                                    placeholder="Kata Sandi Baru" required autocomplete="new-password">
                            </div>
                            @error('password')
                                <small class="text-danger"
                                    style="display:block; margin-top:5px;">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Input Konfirmasi Password -->
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="material-icons">lock_outline</i>
                            </span>
                            <div class="form-line @error('password_confirmation') error @enderror">
                                <input type="password" class="form-control" name="password_confirmation"
                                    placeholder="Konfirmasi Kata Sandi" required autocomplete="new-password">
                            </div>
                            @error('password_confirmation')
                                <small class="text-danger"
                                    style="display:block; margin-top:5px;">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Tombol Submit -->
                        <button class="btn btn-block btn-submit waves-effect" type="submit">DAFTAR SEKARANG</button>

                        <hr style="margin: 15px 0; border-top: 1px solid #eee;">

                        <!-- Link Kembali -->
                        <div class="row login-links">
                            <div class="col-xs-12 text-center" style="text-align: center;">
                                <a href="{{ route('login') }}">Sudah punya akun? Silakan Masuk</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <!-- Scripts Core -->
    <script src="{{ asset('adminbsb/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminbsb/plugins/bootstrap/js/bootstrap.js') }}"></script>
    <script src="{{ asset('adminbsb/plugins/node-waves/waves.js') }}"></script>
    <script src="{{ asset('adminbsb/plugins/jquery-validation/jquery.validate.js') }}"></script>
    <script src="{{ asset('adminbsb/js/admin.js') }}"></script>
    <script src="{{ asset('adminbsb/js/pages/examples/sign-up.js') }}"></script>
</body>

</html>
