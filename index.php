<?php
    session_start();
    //Koneksi ke Database

      $con=mysqli_connect("localhost", "root", "", "siakad_uinbanten");

      if (!isset($_SESSION['admin'])) {
        echo "<script>alert('ANDA HARUS LOGIN');</script>";
        echo "<script>location='login.php'</script>";
        header('location:login.php');
        exit();
      }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
  <title>SIAKAD UIN BANTEN</title>
</head>
<body>
  <input type="checkbox" id="check">
  <label for="check">
      <i class="fas fa-bars" id="btn"></i>
      <i class="fas fa-times" id="cancel"></i>
  </label>
<div class="sidebar">
  <header>
    <img src="images/uin.jpg" alt="..." />
    <div class="multi-line-text">
      UIN
      Sultan Maulana Hasanuddin 
      Banten
    </div>
    </header>
        <ul>
      <li><a href="data-mahasiswa.php">Data Mahasiswa</a></li>
      <li><a href="data-matakuliah.php">Data Mata Kuliah</a></li>
      <li><a href="data-dosen.php">Data Dosen</a></li>
      <li><a href="tampilan-nilai.php">Nilai Mahasiswa</a></li>
      <li><a href="tampilan-krs.php">KRS</a></li>
        </ul>
</div>
<div class="footer">
    &copy; 2023 Barzid. Hak Cipta Dilindungi.
  </div>
<section></section>
</body>
</html>
