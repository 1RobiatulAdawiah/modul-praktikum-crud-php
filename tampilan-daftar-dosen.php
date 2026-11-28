<!DOCTYPE html>
<html>
<head>
    <title>SIAKAD UIN BANTEN</title>
</head>
<body>
    <center><h1>UIN SULTAN MAULANA HASANUDDIN BANTEN</h1></center>
    <h2>Form Input Dosen Baru</h2>

    <form action="proses-daftar-dosen.php" method="POST">
        <table>
         <tr>
            <td><label for="kode_dosen">Kode Dosen </label></td>
            <td>:</td>
            <td><input type="text" name="kode_dosen"/></td>
        </tr>
        <tr>
            <td><label for="nama_dosen">Nama Dosen </label></td>
            <td>:</td>
            <td><input type="text" name="nama_dosen"/></td>
        </tr>
        <tr>
            <td><label for="gelar">Gelar </label></td>
            <td>:</td>
            <td><input type="text" name="gelar"/></td>
        </tr>
        <tr>
            <td><label for="no_hp">No. HP </label></td>
            <td>:</td>
            <td><input type="text" name="no_hp"/></td>
        </tr>
        <tr>
            <td><label for="email">E-Mail </label></td>
            <td>:</td>
            <td><input type="text" name="email"/></td>
        </tr>
        <tr>
            <td><label for="alamat">Alamat </label></td>
            <td>:</td>
            <td><input type="text" name="alamat"/></td>
        </tr>
        <tr>
            <td><label for="kode_prodi">Kode Prodi </label></td>
            <td>:</td>
            <td><input type="text" name="kode_prodi"/></td>
        </tr>
        <tr>
            <td><label for="status">Status Dosen </label></td>
            <td>:</td>
        <td><select name="status">
                <option value="">Pilih</option>
                <option value="Tetap">Tetap</option>
                <option value="Tamu">Tamu</option>
        </select></td>

        </tr>
        </table>
        <tr>
            <input type="submit" value="Daftar" name="daftar">
        </tr>
      </form>
    </body>
</html>





