<?php
include("config.php");

if(!isset($_GET['id_admin']) ){
    header('Location: data-admin.php');
}
$id_admin = $_GET['id_admin'];
$sql = "SELECT * FROM admin WHERE id_admin=$id_admin";
$query = mysqli_query($db, $sql);
$admin = mysqli_fetch_assoc($query);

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
    <h2>Form Edit Data Admin</h2>

    <form action="proses-edit-admin.php" method="POST">
        <input type="hidden" name="id_admin" value="<?php echo $admin['id_admin'] ?>" />

        <table>
        <tr>
            <td><label for="username">Username </label></td>
            <td>:</td>
            <td><input type="text" name="username" value="<?php echo $admin['username'] ?>" /></td>
        </tr>
            <tr>
            <td><label for="status">Status </label></td>
            <td>:</td>
                <td>
                <select name='status' class=input>";
                echo "<option><?php echo $admin['status'] ?></option>
                <option >Aktif</option>
                <option >Tidak Aktif</option>";
                echo "</select>
                </td>
    </tr>
        </table>
            <input type="submit" value="Simpan" name="simpan">
    </form>
</body>
</html>