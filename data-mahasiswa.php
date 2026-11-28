<link rel="stylesheet" href="style.css">

<?php include("config.php"); ?>

<html>
<head>
	<title>SIAKAD UIN BANTEN</title>
</head>
<body>
	<center><h1>UIN SULTAN MAULANA HASANUDDIN BANTEN</h1></center>
	<br>
	<h2>DATA MAHASISWA</h2>
	<nav>
	    <a href="tampilan-daftar.php"> [+] Tambah Baru</a>
	</nav>
	<br>
	<table border="1">
	    <thead>
		  <tr>
			<th>NIM</th>
			<th>Nama Mahasiswa</th>
			<th>Jenis Kelamin</th>
			<th>Kode Prodi</th>
			<th>Alamat</th>
			<th>E-Mail</th>
			<th>No.Telp/HP</th>
			<th>Status</th>
			<th>Action</th>
		  </tr>
	    </thead>
	    <tbody>
<?php
	    $sql = "SELECT * FROM mahasiswa";
	    $query = mysqli_query($db, $sql);
	    while($mahasiswa = mysqli_fetch_array($query)) {
		  echo "<tr>";
		  echo "<td>".$mahasiswa['nim']."</td>";
		  echo "<td>".$mahasiswa['nama_mahasiswa']."</td>";
		  echo "<td>".$mahasiswa['jenis_kelamin']."</td>";
		  echo "<td>".$mahasiswa['kode_prodi']."</td>";
		  echo "<td>".$mahasiswa['alamat']."</td>";
		  echo "<td>".$mahasiswa['email']."</td>";
		  echo "<td>".$mahasiswa['no_hp']."</td>";
		  echo "<td>".$mahasiswa['status']."</td>";

		  echo "<td>";
		  echo "<a href='tampilan-edit.php?nim=".$mahasiswa['nim']."'> <input type='button' class='btn-update'> </a> |";
		  echo "<a href='delete.php?nim=".$mahasiswa['nim']."'> <input type='button' class='btn-delete'> </a>";
		  echo "</td>";

		  echo "</tr>";
	    }
?>
	    </tbody>
	</table>
	<p>Total: <?php echo mysqli_num_rows($query) ?> Mahasiswa</p>

</body>
</html>
