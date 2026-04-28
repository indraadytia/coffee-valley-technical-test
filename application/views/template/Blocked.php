<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?></title>
    <link rel="shortcut icon" href="<?= base_url() ?>assets/landingpage/img/favicon.ico" type="image/ico">


    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url() ?>assets/adminLTE/plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="<?= base_url() ?>assets/adminLTE/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url() ?>assets/adminLTE/dist/css/adminlte.min.css">
    <!-- Custom CSS -->
    <style>
        body {
            background: linear-gradient(-45deg, #ffc107, #fff, #ffc107);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .glassmorphism {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }

        .login-box {
            margin-top: 20px;
        }

        .card-warning.card-outline {
            border-top: 3px solid #ffc107;
        }

        .btn-warning {
            background-color: #ffc107;
            border: none;
            color: #fff;
            font-weight: bold;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .card-header img {
            animation: fadeInDown 1s;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .input-group-text {
            background-color: #ffc107;
            border: none;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #ffc107;
        }

        .login-box-msg {
            font-weight: bold;
            color: #333;
        }

        .text-danger {
            font-size: 0.875em;
        }
    </style>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <!-- /.login-logo -->
        <div class="card card-outline card-warning glassmorphism">
            <div class="card-header text-center">
                <!-- lockscreen image -->
                <div style="position: relative; margin-top:2rem;">
                    <img src="<?= base_url() ?>uploads/img/logo.png" alt="Image" style="width:100%; height:50%; padding:2rem;">
                </div>
            </div>
            <div class="card-header">
                <div class="alert alert-dark alert-dismissible fade show" role="alert"><strong>Akses ditolak!</strong></div>

                <h5 class="m-0">Menu Ini Hanya Tersedia Untuk Admin!</h5>
            </div>
            <div class="card-body">

                <p class="card-text">Silahkan login menggunakan akun yang memiliki hak akses sebagai Admin.</p>
                <a href="<?= base_url('auth/login') ?>" class="btn btn-dark">Login</a>
            </div>

        </div>
        <!-- /.card -->
    </div>
    <!-- /.login-box -->

    <!-- jQuery -->
    <script src="<?= base_url() ?>assets/adminLTE/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="<?= base_url() ?>assets/adminLTE/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?= base_url() ?>assets/adminLTE/dist/js/adminlte.min.js"></script>
</body>

</html>