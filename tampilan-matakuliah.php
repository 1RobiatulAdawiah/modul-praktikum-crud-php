<!DOCTYPE html>
<html>
<head>
    <title>SIAKAD UIN BANTEN</title>
</head>

<body>
    <center><h1>UIN SULTAN MAULANA HASANUDDIN BANTEN</h1></center>
    <h2>Form Mata Kuliah Baru</h2>

    <form action="proses-matakuliah.php" method="POST">
        <table>
        <tr>
            <td><label for="kode_matkul">Kode Mata Kuliah </label></td>
            <td>:</td>
            <td><input type="text" name="kode_matkul"/></td>
        </tr>
        <tr>
            <td><label for="nama_matkul">Nama Mata Kuliah </label></td>
            <td>:</td>
            <td><input type="text" name="nama_matkul"/></td>
        </tr>
        <tr>
            <td><label for="sks">Banyak SKS </label></td>
            <td>:</td>
            <td><input type="text" name="sks"/></td>
        </tr>

        </table>
         <tr>
            <input type="submit" value="simpan" name="daftar_matakuliah">
         </tr>
      </form>

    </body>
</html>