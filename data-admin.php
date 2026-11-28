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
    <h2>DATA ADMIN SISTEM</h2>

    <nav>
        <a href="tampilan-daftar-admin.php"> [+] Tambah Baru</a>
    </nav>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th>ID User</th>
                <th>Username</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
<?php
        $sql = "SELECT * FROM admin";
        $query = mysqli_query($db, $sql);
        while($mahasiswa = mysqli_fetch_array($query)){
            echo "<tr>";
            echo "<td>".$mahasiswa['id_admin']."</td>";
            echo "<td>".$mahasiswa['username']."</td>";
            echo "<td>".$mahasiswa['status']."</td>";

            echo "<td>";
            echo "<a href='tampilan-edit-admin.php?id_admin=".$mahasiswa['id_admin']."'> <input type='button' class='btn-update'> </a> |";
            echo "<a href='delete-admin.php?id_admin=".$mahasiswa['id_admin']."'> <input type='button' class='btn-delete'> </a>";
            echo "</td>";

            echo "</tr>";
        }
?>        
        </tbody>
    </table>
    <p>Total: <?php echo mysqli_num_rows($query) ?></p>

</body>
</html>