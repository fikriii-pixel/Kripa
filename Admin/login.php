<?php
session_start();
include "../base/koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | KRIPA</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <link rel="icon" type="image/x-icon" href="dist/img/logobss.png" />
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <!-- /.login-logo -->
        <div class="card card-outline card-success">
            <div class="card-header text-center">
                <a href="#" class="h1"><b>KRI</b>PA</a>
            </div>
            <div class="card-body">
                <p class="login-box-msg">Login untuk memulai sesi</p>

                <form action="" method="post">
                    <div class="input-group mb-3">
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-8">
                            <div class="icheck-primary">
                                <input type="checkbox" id="remember" name="remember">
                                <label for="remember">
                                    Ingatkan saya
                                </label>
                            </div>
                        </div>
                        <!-- /.col -->
                        <div class="col-4">
                            <button type="submit" name="masuk" class="btn btn-primary btn-block">Login</button>
                        </div>
                        <!-- /.col -->
                    </div>
                </form>

                <?php
                // if (!empty($_SESSION['username'])) {
                //     echo '<script>window.location.href = "index.php?qwrqyHGASjhsjwojsdbnwk=home";</script>';
                //     exit();
                // }

                if (isset($_POST['masuk'])) {
                    $username = $_POST['username'];
                    $input_password = $_POST['password'];

                    $sql = "SELECT * FROM tb_user WHERE username = '$username'";
                    $query = mysqli_query($koneksi, $sql);
                    $cek = mysqli_num_rows($query);

                    if ($cek > 0) {
                        $data = mysqli_fetch_array($query);

                        // Verifikasi password dengan password_hash di database
                        if (password_verify($input_password, $data['password'])) {
                            $_SESSION['username'] = $username;
                            $_SESSION['id_user'] = $data['id_user'];
                            $_SESSION['akses'] = $data['akses'];


                            // Cookie jika remember me dipilih
                            if (isset($_POST['remember'])) {
                                setcookie('username', $username, time() + (86400 * 7), "/");
                                setcookie('password', hash('sha256', $input_password . time()), time() + (86400 * 7), "/");
                                setcookie('id_user', $data['id_user'], time() + (86400 * 7), "/");
                            }

                            echo '<script>window.location.href = "index.php?qwrqyHGASjhsjwojsdbnwk=home";</script>';
                            exit();
                        } else {
                            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <strong>GAGAL!!</strong> Password Anda salah.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>';
                        }
                    } else {
                        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong>GAGAL!!</strong> Username tidak ditemukan.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                    }
                }
                ?>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.login-box -->

    <!-- jQuery -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/adminlte.min.js"></script>
</body>

</html>