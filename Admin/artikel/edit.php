<?php
$id_artikel = $_GET['id'];
$query_select = mysqli_query($koneksi, "SELECT * FROM tb_artikel WHERE id_artikel='$id_artikel'");
$artikel = mysqli_fetch_assoc($query_select);
?>
<div class="container-xxl flex-grow-1 container-p-y mt-0 pt-0">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit artikel</h5>
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="<?= $artikel['judul']; ?>"
                        required>
                </div>
                <div class="mb-3">
                    <label for="konten" class="form-label">Konten</label>
                    <textarea class="form-control" id="summernote" name="konten" rows="3"
                        required><?= $artikel['konten']; ?></textarea>
                </div>
                <div class="mb-3">
                    <img src="../image/artikel/<?= $artikel['thumbnail']; ?>" alt="thumbnail artikel" width="150px"><br>
                    <label for="thumbnail" class="form-label">thumbnail (biarkan kosong jika tidak ingin
                        mengubah)</label>
                    <input type="file" class="form-control" name="thumbnail" id="thumbnail"
                        accept="image/jpg,image/jpeg,image/png" />
                </div>
                <button type="submit" name="update" class="btn btn-primary">Perbarui Data</button>
        </div>
        <?php
        if (isset($_POST['update'])) {
            $judul  = $_POST['judul'];
            $konten  = $_POST['konten'];

            // Cek jika ada update thumbnail
            if ($_FILES['thumbnail']['name'] != "") {
                $thumbnail = $_FILES['thumbnail']['name'];
                $tmp = $_FILES['thumbnail']['tmp_name'];
                $size = $_FILES['thumbnail']['size'];
                $thumbnail = $judul . uniqid() . '.' . pathinfo($thumbnail, PATHINFO_EXTENSION);
                $path = "../image/artikel/" . $thumbnail;
                move_uploaded_file($tmp, $path);
            } else {
                $thumbnail = $artikel['thumbnail'];
            }

            // Query update data artikel
            $queryupdate = mysqli_query($koneksi, "UPDATE tb_artikel SET 
                    judul='$judul', 
                    konten='$konten', 
                    thumbnail='$thumbnail'
                    WHERE id_artikel='$id_artikel'");

            if ($queryupdate) {
                echo "<script> alert('data berhasil diedit');
                    window.location.href='?qwrqyHGASjhsjwojsdbnwk=artikel'</script>";
            } else echo "<script> alert('data gagal diedit');
window.location.href='?qwrqyHGASjhsjwojsdbnwk=artikel'</script>";
        }
        ?>
        </form>
    </div>
</div>
</div>