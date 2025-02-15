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
                    <li class="breadcrumb-item active">Artikel</li>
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
                    <a href="?qwrqyHGASjhsjwojsdbnwk=artikel&iqwuhssiudbjsdbebduwio=tambah"
                        class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Input Artikel</a>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Konten</th>
                                    <th>Thumbnail</th>
                                    <th>Created at</th>
                                    <th>Update at</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query_select = mysqli_query($koneksi, "SELECT * FROM tb_artikel");

                                while ($artikel = mysqli_fetch_array($query_select)) {

                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $artikel['judul']; ?></td>
                                    <td><?= $artikel['konten']; ?></td>
                                    <td><img src="../image/artikel/<?= $artikel['thumbnail']; ?>" alt="artikel"
                                            width="100">
                                    </td>
                                    <td><?= $artikel['created_at']; ?></td>
                                    <td><?= $artikel['update_at']; ?></td>

                                    <td class="text-center" style="width: 1%; white-space: nowrap;">
                                        <a href="?qwrqyHGASjhsjwojsdbnwk=artikel&iqwuhssiudbjsdbebduwio=edit&id=<?= $artikel['id_artikel']; ?>"
                                            class="btn btn-info btn-sm " title="edit">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a href="?qwrqyHGASjhsjwojsdbnwk=artikel&iqwuhssiudbjsdbebduwio=delete&id=<?= $artikel['id_artikel']; ?>"
                                            onclick="return confirm('Yakin Hapus?')" class="btn btn-danger btn-sm"
                                            name="delete" title="delete">
                                            <i class="fa fa-trash"></i>
                                        </a>

                                    </td>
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
                <h5 class="modal-title" id="backDropModalTitle">Input artikel</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col mb-3">
                        <label for="artikel" class="form-label">artikel</label>
                        <input type="file" id="artikel" name="artikel" class="form-control" placeholder="artikel"
                            accept="image/jpg,image/jpeg,image/png" required />
                    </div>
                    <div class="col mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" placeholder="deskripsi" rows="4"
                            required></textarea>
                    </div>

                    <div class="col mb-3">
                        <label for="urutan" class="form-label">Set</label>
                        <input type="number" id="urutan" name="urutan" class="form-control" placeholder="urutan"
                            required />
                    </div>
                </div>
            </div>



            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">
                    Close
                </button>

                <button type="submit" name="simpan" class="btn btn-primary swalDefaultSuccess">Simpan Data</button>

                <?php

                if (isset($_POST['simpan'])) {
                    $deskripsi = $_POST['deskripsi'];
                    $artikel = $_POST['artikel'];
                    $urutan = $_POST['urutan'];

                    $tmp = $_FILES['artikel']['tmp_name'];
                    $size = $_FILES['artikel']['size'];
                    $foto = ('_artikel') . $urutan . ('.png');
                    //set path folder
                    $path = "../../image/artikel/" . $foto;
                    move_uploaded_file($tmp, $path);

                    $input = "INSERT INTO tb_artikel (artikel, deskripsi, posisi)
                     VALUES ('" . $foto . "', '" . $deskripsi . "','" . $urutan . "')";

                    $queryinput = mysqli_query($koneksi, $input);

                    if ($queryinput) {
                        echo "
                           <script>
                        alert('Data berhasil ditambahkan!');
                        document.location.href = '?qwrqyHGASjhsjwojsdbnwk=artikel';
                      </script>
                           ";
                    } else {
                        echo "
                      <script>
                        alert('Data gagal ditambahkan!');
                        document.location.href = '?qwrqyHGASjhsjwojsdbnwk=artikel';
                      </script>
                    ";
                    }
                }

                ?>
            </div>

        </form>

    </div>
</div>