<?php
include("config.php");
if(isset($_POST['simpan'])){

    $kode_dosen = $_POST['kode_dosen'];
    $nama_dosen = $_POST['nama_dosen'];
    $gelar = $_POST['gelar'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $kode_prodi = $_POST['kode_prodi'];
    $status = $_POST['status'];

        $sql = "UPDATE dosen SET nama_dosen='$nama_dosen', gelar='$gelar', no_hp='$no_hp', email='$email', alamat='$alamat', kode_prodi='$kode_prodi', status='$status' WHERE kode_dosen=$kode_dosen";
        $query = mysqli_query($db, $sql);

    if( $query) {
        header('Location: data-dosen.php');
    } else {
        die("Gagal mengedit");
    }
} else {
    die("Akses dilarang !");
}
?>