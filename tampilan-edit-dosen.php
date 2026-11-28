<?php
include("config.php");

if( !isset($_GET['kode_dosen']) ){
    header('Location: data-dosen.php');
}
$kode_dosen = $_GET['kode_dosen'];
$sql = "SELECT * FROM dosen WHERE kode_dosen=$kode_dosen";
$query = mysqli_query($db, $sql);
$dosen = mysqli_fetch_array($query);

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
    <h2>Form Edit Data Dosen</h2>

    <form action="proses-edit-dosen.php" method="POST">
        <input type="hidden" name="kode_dosen" value="<?php echo $dosen['kode_dosen'] ?>" />
   
    <table>
    <tr>
        <td><label for="nama_dosen">Nama Dosen </label></td>
        <td>:</td>
        <td><input type="text" name="nama_dosen" value="<?php echo $dosen['nama_dosen'] ?>" /></td>
    </tr>
    <tr>
        <td><label for="gelar">Gelar </label></td>
        <td>:</td>
        <td><input type="text" name="gelar" value="<?php echo $dosen['gelar'] ?>" /></td>
    </tr>
    <tr>
        <td><label for="no_hp">No. HP </label></td>
        <td>:</td>
        <td><input type="text" name="no_hp" value="<?php echo $dosen['no_hp'] ?>" /></td>
    </tr>
    <tr>
        <td><label for="email">E-Mail </label></td>
        <td>:</td>
        <td><input type="text" name="email" value="<?php echo $dosen['email'] ?>" /></td>
    </tr>
    <tr>
        <td><label for="alamat">Alamat </label></td>
        <td>:</td>
        <td><input type="text" name="alamat" value="<?php echo $dosen['alamat'] ?>" /></td>
    </tr>
    <tr>
        <td><label for="kode_prodi">Kd Lokasi Prodi </label></td>
        <td>:</td>
        <td><input type="text" name="kode_prodi" value="<?php echo $dosen['kode_prodi'] ?>" /></td>
    </tr>
    <tr>
        <td><label for="status">Status Dosen</label></td>
        <td>:</td>
            <td>
            <select name='status' class=input>";
            echo "<option ><?php echo $dosen['status'] ?></option>
            <option >Tetap</option>
            <option >Tamu</option>";
            echo "</select>
            </td>

         </tr>
        </table>
            <input type="submit" value="Simpan" name="simpan">
        </form>

    </body>
</html>