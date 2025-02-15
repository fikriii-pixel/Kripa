<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><?= strtoupper($aksi1 . ' ' . $page1); ?></h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="?qwrqyHGASjhsjwojsdbnwk=home">Home</a></li>
                    <li class="breadcrumb-item active">user</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="table-responsive">
            <div class="card">
                <div class="card-header">
                    <a data-toggle="modal" data-target="#backDropModal" class="btn btn-success btn-sm"><i
                            class="fa fa-plus"></i> Input user</a>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Nama</th>
                                    <th>Akses</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query_select = mysqli_query($koneksi, "SELECT * FROM tb_user");

                                while ($user = mysqli_fetch_array($query_select)) {

                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $user['username']; ?></td>
                                        <td><?= $user['email']; ?></td>
                                        <td><?= $user['nama']; ?></td>
                                        <td><?= $user['akses']; ?></td>
                                    </tr>
                                <?php  } ?>
                            </tbody>

                        </table>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
        </div>
    </div>
</section>
<!-- Modal -->
<div class="modal fade" id="backDropModal" tabindex="-1" role="dialog" aria-labelledby="backDropModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <form method="post" class="modal-content" enctype="multipart/form-data">
            <div class="modal-header">
                <h5 class="modal-title" id="backDropModalTitle">Input user</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Username"
                            required />
                    </div>
                    <div class="col mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Email" required />
                    </div>
                    <div class="col mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Password"
                            required />
                    </div>
                </div>

                <div class="row">
                    <div class="col mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama Lengkap"
                            required />
                    </div>
                    <div class="col mb-3">
                        <label for="akses" class="form-label">Akses</label>
                        <select id="akses" name="akses" class="form-control" required>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
            </div>

            <!-- PHP Validation and Insert Logic -->
            <?php
            if (isset($_POST['simpan'])) {
                $username = $_POST['username'];
                $email = $_POST['email'];
                $password = $_POST['password'];
                $nama = $_POST['nama'];
                $akses = $_POST['akses'];

                // Validasi username dan email
                $query_check = "SELECT * FROM tb_user WHERE username = '$username' OR email = '$email'";
                $result_check = mysqli_query($koneksi, $query_check);
                $num_rows = mysqli_num_rows($result_check);

                // Validasi nomor WhatsApp
                if ($num_rows > 0) {
                    echo "
                        <script>
                            alert('Username atau email sudah digunakan, silakan gunakan yang lain!');
                        </script>
                    ";
                } else {
                    // Hashing password
                    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

                    // Insert ke database
                    $input = "INSERT INTO tb_user (username, email, password, nama, akses) 
                              VALUES ('$username', '$email', '$password_hashed', '$nama', '$akses')";

                    $queryinput = mysqli_query($koneksi, $input);

                    if ($queryinput) {
                        echo "
                            <script>
                                alert('Data berhasil ditambahkan!');
                                document.location.href = '?qwrqyHGASjhsjwojsdbnwk=user';
                            </script>
                        ";
                    } else {
                        echo "
                            <script>
                                alert('Data gagal ditambahkan!');
                                document.location.href = '?qwrqyHGASjhsjwojsdbnwk=user';
                            </script>
                        ";
                    }
                }
            }
            ?>
        </form>
    </div>
</div>