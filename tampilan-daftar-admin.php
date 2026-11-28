<!DOCTYPE html>
<html>
<head>
    <title>SIAKAD BANTEN</title>
</head>
<body>
    <center><h1>UIN SULTAN MAULANA HASANUDDIN BANTEN</h1></center>
    <h2>Form Input Admin Baru</h2>

    <form action="proses-daftar-admin.php" method="POST">
        <table>
        <tr>
            <td><label for="username">Username </label></td>
            <td>:</td>
            <td><input type="text" name="username"/></td>
        </tr>
        <tr>
            <td><label for="password">Password </label></td>
            <td>:</td>
            <td><input type="text" name="password"/></td>
        </tr>
        <tr>
            <td><label for="status">Status </label></td>
            <td>:</td>
        <td><select name="status">
                <option value="">Pilih</option>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
        </select></td>

        </tr>
        </table>
        <tr>
            <input type="submit" value="Daftar" name="daftar">
        </tr>
    </form>
</body>
</html>