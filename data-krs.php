<link rel="stylesheet" href="style.css">
<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head><title>SIAKAD UIN BANTEN</title></head>
<body>
    <center><h1>UIN SULTAN MAULANA HASANUDDIN BANTEN</h1></center>
    <h2>DATA KRS</h2>
    <nav><a href="tampilan-krs.php"> [+] Tambah KRS</a></nav>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Semester</th>
            </tr>
        </thead>
        <tbody>
<?php
        $sql = "SELECT krs.nim, mahasiswa.nama, matakuliah.nama_matkul, matakuliah.sks, krs.semester
                FROM krs
                JOIN mahasiswa ON krs.nim = mahasiswa.nim
                JOIN matakuliah ON krs.kode_matkul = matakuliah.kode_matkul";
        $query = mysqli_query($db, $sql);
        while($row = mysqli_fetch_array($query)){
            echo "<tr>";
            echo "<td>".$row['nim']."</td>";
            echo "<td>".$row['nama']."</td>";
            echo "<td>".$row['nama_matkul']."</td>";
            echo "<td>".$row['sks']."</td>";
            echo "<td>".$row['semester']."</td>";
            echo "</tr>";
        }
?>
        </tbody>
    </table>
    <p>Total: <?php echo mysqli_num_rows($query) ?></p>
</body>
</html>