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
    <h2>DATA DOSEN</h2>

    <nav>
        <a href="tampilan-daftar-dosen.php"> [+] Tambah Baru</a>
    </nav>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th>Kode Dosen</th>
                <th>Nama Dosen</th>
                <th>Gelar</th>
                <th>No. HP</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Kode Prodi</th>
                <th>Status</th>
                <th>Action</th>
        </tr>
    </thead>
    <tbody>
<?php

    $sql = "SELECT * FROM dosen";
    $query = mysqli_query($db, $sql);
    while($mahasiswa = mysqli_fetch_array($query)){
        echo "<tr>";
        echo "<td>".$mahasiswa['kode_dosen']."</td>";
        echo "<td>".$mahasiswa['nama_dosen']."</td>";
        echo "<td>".$mahasiswa['gelar']."</td>";
        echo "<td>".$mahasiswa['no_hp']."</td>";
        echo "<td>".$mahasiswa['email']."</td>";
        echo "<td>".$mahasiswa['alamat']."</td>";
        echo "<td>".$mahasiswa['kode_prodi']."</td>";
        echo "<td>".$mahasiswa['status']."</td>";

        echo "<td>";
        echo "<a href='tampilan-edit-dosen.php?kode_dosen=".$mahasiswa['kode_dosen']."'> <input type='button' class='btn-update'> </a> |";
        echo "<a href='delete-dosen.php?kode_dosen=".$mahasiswa['kode_dosen']."'> <input type='button' class='btn-delete'> </a>";
        echo "</td>";

        echo "</tr>";
    }
?>
    </tbody>
    </table>
    <p>Total: <?php echo mysqli_num_rows($query) ?></p>

</body>
</html>