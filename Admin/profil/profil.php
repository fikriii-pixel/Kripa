<?php
session_start();
// Query untuk mengambil data user berdasarkan username dari session
$query = "SELECT * FROM tb_user WHERE username = '$user'";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
} else {
    echo "Data tidak ditemukan!";
}
?>

<!-- Breadcrumb -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit Profil</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="?page=home">Home</a></li>
                    <li class="breadcrumb-item active"><?= strtoupper($aksi1 . ' ' . $page1); ?></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Card Edit Profil -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="font-weight: normal; background-color: transparent;">
                        <h3 class="card-title">Edit Profil</h3>
                    </div>
                    <form method="post" enctype="multipart/form-data">
                        <div class="card-body">
                            <!-- Nama Lengkap -->
                            <div class="form-group row">
                                <label for="nama" class="col-sm-2 col-form-label">Nama Lengkap</label>
                                <div class="col-sm-10">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" id="nama" name="nama"
                                            value="<?= $data['nama']; ?>" required />
                                    </div>
                                </div>
                            </div>
                            <!-- Username -->
                            <div class="form-group row">
                                <label for="username" class="col-sm-2 col-form-label">Username</label>
                                <div class="col-sm-10">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" id="username" name="username"
                                            value="<?= $data['username']; ?>" required />
                                    </div>
                                </div>
                            </div>
                            <!-- email -->
                            <div class="form-group row">
                                <label for="email" class="col-sm-2 col-form-label">Email</label>
                                <div class="col-sm-10">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        </div>
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="<?= $data['email']; ?>" required />
                                    </div>
                                </div>
                            </div>
                            <!-- Akses -->
                            <div class="form-group row">
                                <label for="akses" class="col-sm-2 col-form-label">Akses</label>
                                <div class="col-sm-10">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-users"></i></span>
                                        </div>
                                        <input type="text" class="form-control" id="akses" name="akses"
                                            value="<?= $data['akses']; ?>" readonly />
                                    </div>
                                </div>
                            </div>
                            <!-- Whatsapp -->
                            <div class="form-group row">
                                <label for="whatsapp" class="col-sm-2 col-form-label">Whatsapp</label>
                                <div class="col-sm-10">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fab fa-whatsapp"></i></span>
                                        </div>
                                        <input type="number" class="form-control" id="whatsapp" name="whatsapp"
                                            value="<?= $data['no_wa']; ?>" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Submit Button -->
                        <div class="card-footer">
                            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                        </div>
                        <?php

                        if (isset($_POST['simpan'])) {
                            $nama = $_POST['nama'];
                            $username = $_POST['username'];
                            $email = $_POST['email'];
                            $no_wa = $_POST['whatsapp'];

                            $dataupdate = mysqli_query($koneksi, "UPDATE tb_user SET nama='$nama', username='$username', email='$email', no_wa = '$no_wa'");
                            if ($dataupdate) {
                                echo "<script> alert('data berhasil diedit');
                                                window.location.href='?qwrqyHGASjhsjwojsdbnwk=profil'</script>";
                            } else echo "<script> alert('data gagal diedit');
                            window.location.href='?qwrqyHGASjhsjwojsdbnwk=profil'</script>";
                        }


                        ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>