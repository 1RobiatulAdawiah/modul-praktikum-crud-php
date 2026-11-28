<link rel="stylesheet" href="style.css">

<?php include("config.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>SIAKAD UIN BANTEN</title>
</head>

<body>
    <center><h1>UIN SULTAN MAULANA HASANUDDIN BANTEN</h1></center>
    <br>
    <h2>DATA MATAKULIAH YANG TELAH TERDAFTAR</h2>

    <nav>
        <a href="tampilan-matakuliah.php"> [+] Tambah Baru</a>
    </nav>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th>Kode Matakuliah</th>
                <th>Nama Matakuliah</th>
                <th>Banyak SKS</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

<?php
        $sql = "SELECT * FROM matakuliah";
        $query = mysqli_query($db, $sql);
        while($mahasiswa = mysqli_fetch_array($query)){
            echo "<tr>";
            echo "<td>".$mahasiswa['kode_matkul']."</td>";
            echo "<td>".$mahasiswa['nama_matkul']."</td>";
            echo "<td>".$mahasiswa['sks']."</td>";

            echo "<td>";
echo "<a href='tampilan-edit-matakuliah.php?kode_matkul=".$mahasiswa['kode_matkul']."'> <input type='button' class='btn-update'> </a> |";
echo "<a href='delete-matakuliah.php?kode_matkul=".$mahasiswa['kode_matkul']."'> <input type='button' class='btn-delete'> </a>";
echo "</td>";

echo "</tr>";
        }
?>
        </tbody>
    </table>
    <p>Total: <?php echo mysqli_num_rows($query) ?></p>

</body>
</html>