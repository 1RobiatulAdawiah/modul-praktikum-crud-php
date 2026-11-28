<?php
include("config.php");

if( !isset($_GET['kode_matkul']) ){
    header('Location: data-matakuliah.php');
}
$kode_matkul = $_GET['kode_matkul'];
$sql = "SELECT * FROM matakuliah WHERE kode_matkul='$kode_matkul'";
$query = mysqli_query($db, $sql);
$matakuliah = mysqli_fetch_assoc($query);

if( mysqli_num_rows($query) < 1 ){
    die("data tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SIAKAD UIN BANTEN</title>
</head>

<body>
    <center><h1>UIN SULTAN MAULANA HASANUDDIN BANTEN</h1></center>
    <h2>Formulir Edit Matakuliah</h2>

    <form action="proses-edit-matakuliah.php" method="POST">
        <input type="hidden" name="kode_matkul" value="<?php echo $matakuliah['kode_matkul'] ?>" />

        <table>

        <tr>
            <td><label for="nama_matkul">Nama Matakuliah </label></td>
            <td>:</td>
            <td><input type="text" name="nama_matkul" value="<?php echo $matakuliah['nama_matkul'] ?>" /></td>
        </tr>
        <tr>
            <td><label for="sks">Banyak SKS </label></td>
            <td>:</td>
            <td><input type="text" name="sks" value="<?php echo $matakuliah['sks'] ?>" /></td>
        </tr>

        </table>
            <input type="submit" value="SIMPAN" name="simpan">
    </form>

 </body>
</html>    