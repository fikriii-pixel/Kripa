<?php
$id_artikel = $_GET['id'];
$query_pelanggan = mysqli_query($koneksi, "SELECT * FROM tb_artikel WHERE id_artikel='" . $id_artikel . "' ");
$delete = mysqli_fetch_array($query_pelanggan);


$sql = "DELETE FROM tb_artikel WHERE id_artikel = '" . $id_artikel . "'";
$query = mysqli_query($koneksi, $sql);
if ($query) {
?>
    <script type="text/javascript">
        alert('Berhasil dihapus');
        window.location.href = "?qwrqyHGASjhsjwojsdbnwk=artikel";
    </script>
<?php
} else {
?>
    <script type="text/javascript">
        alert('Terjadi Kesalahan !');
        window.location.href = "?qwrqyHGASjhsjwojsdbnwk=artikel";
    </script>

<?php
}
?>