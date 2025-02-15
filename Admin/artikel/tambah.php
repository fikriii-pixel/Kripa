    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h4>Tambah artikel</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Artikel</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form method="post" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="judul">Judul</label>
                            <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan Judul"
                                required>
                        </div>
                        <div class="form-group">
                            <label for="konten">Konten</label>
                            <textarea class="form-control" id="summernote" name="konten" rows="3" style="height: 300px;"
                                placeholder="konten Wisata" required></textarea>

                        </div>
                        <div class="form-group">
                            <label for="thumbnail" class="form-label">Thumbnail</label>
                            <input type="file" id="thumbnail" name="thumbnail" class="form-control"
                                placeholder="thumbnail" accept="image/jpg,image/jpeg,image/png" required />
                        </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                        <?php
                        error_reporting(E_ALL);
                        ini_set('display_errors', 1);

                        if (isset($_POST['simpan'])) {
                            $judul = $_POST['judul'];
                            $konten = $_POST['konten'];

                            // Mengambil data thumbnail
                            $thumbnail = $_FILES['thumbnail']['name'];
                            $tmp = $_FILES['thumbnail']['tmp_name'];
                            $thumbnail = $judul . uniqid() . '.' . pathinfo($thumbnail, PATHINFO_EXTENSION);

                            // Path absolut ke folder tujuan
                            $path = "../image/artikel/" . $thumbnail;


                            // Cek apakah file berhasil diupload
                            if (move_uploaded_file($tmp, $path)) {
                                // Query insert
                                $queryinput = mysqli_query($koneksi, "INSERT INTO tb_artikel (judul, konten, thumbnail) 
            VALUES ('$judul', '$konten', '$thumbnail')");

                                if ($queryinput) {
                                    echo "<script> alert('Data berhasil disimpan');
            window.location.href='?qwrqyHGASjhsjwojsdbnwk=artikel'; </script>";
                                } else {
                                    echo "<script> alert('Data gagal disimpan: " . mysqli_error($koneksi) . "'); </script>";
                                }
                            } else {
                                echo "<script> alert('Gagal menyimpan file gambar! Pastikan folder memiliki izin tulis.'); </script>";
                            }
                        }
                        ?>
                    </div>
                </form>
            </div>
        </div>
    </section>