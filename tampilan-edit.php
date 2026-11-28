<?php
include("config.php");

if( !isset($_GET['nim']) ){
    header('Location: data-mahasiswa.php');
}
$nim = $_GET['nim'];
$sql = "SELECT * FROM mahasiswa WHERE nim = $nim";
$query = mysqli_query($db, $sql);
$mahasiswa = mysqli_fetch_assoc($query);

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
    <center><h1>UIN SULTAN MAULANA HASANUDDIN BANTEN</H1></center>
    <h2>Edit Data Mahasiswa</h2>

    <form action="proses-edit.php" method="POST">
        <input type="hidden" name="nim" value="<?php echo $mahasiswa['nim'] ?>" />

        <table>
        <tr>
            <td>Nama Mahasiswa</td>
            <td>:</td>
            <td><input type="text" name="nama_mahasiswa" value="<?php echo $mahasiswa['nama_mahasiswa'] ?>" /></td>
        </tr>
        
    <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>
                <select name='jenis_kelamin' class=input>";
    echo    "<option ><?php echo $mahasiswa['jenis_kelamin'] ?></option>
             <option >Laki-Laki</option>
             <option >Perempuan</option>";
             echo "</select>
                </td>
    </tr>
<tr>
                <td>Kode Prodi</td>
                <td>:</td>
                <td>
                <select name='kode_prodi' class=input>";
    echo    "<option ><?php echo $mahasiswa['kode_prodi'] ?></option>
             <option >FIS</option>
             <option >KIM</option>
             <option >BIO</option>
             <option >MAT</option>
             <option >INF</option>";
             echo "</select>
                </td>
    </tr>
<tr>
        <td>Alamat</td>
        <td>:</td>
        <td><input type="text" name="alamat" value="<?php echo $mahasiswa['alamat'] ?>" /></td>
</tr>
<tr>
    <td>E-Mail</td>
    <td>:</td>
    <td><input type="text" name="email" value="<?php echo $mahasiswa['email'] ?>" /></td>
</tr>
<tr>
    <td>No. Telp/HP</td>
    <td>:</td>
    <td><input type="text" name="no_hp" value="<?php echo $mahasiswa['no_hp'] ?>" /></td>
</tr>
        <tr>
            <td>Status Mahasiswa</td>
            <td>:</td>
            <td>
            <select name='status' class=input>";
            echo  "<option ><?php echo $mahasiswa['status'] ?></option>
            <option >Aktif</option>
            <option >Cuti</option>
            <option >Drop Out</option>
            <option >Lulus</option>";
            echo "</select>
            </td>
        </tr>
        </table>
            <input type="submit" value="simpan" name="simpan">
        </form>

    </body>
</html>