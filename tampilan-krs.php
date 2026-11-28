<?php
session_start();
include("config.php");

if(!isset($_SESSION['admin'])){
    header('Location: login.php');
    exit;
}
$_SESSION['nim'] = '28'; // sementara, hapus kalau login mahasiswa sudah ada
$nim = $_SESSION['nim'];

// nama mahasiswa
$stmt = mysqli_prepare($db, "SELECT nama_mahasiswa FROM mahasiswa WHERE nim=?");
mysqli_stmt_bind_param($stmt, "s", $nim);
mysqli_stmt_execute($stmt);
$mhs = mysqli_fetch_array(mysqli_stmt_get_result($stmt));
$nama = $mhs ? $mhs['nama_mahasiswa'] : '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRS - SIAKAD UIN BANTEN</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }
        .header {
            background: linear-gradient(135deg, #6a00f4, #00c2d1);
            color: #fff;
            padding: 22px 30px;
        }
        .header h1 { margin: 0; font-size: 20px; letter-spacing: 1px; }
        .header p { margin: 4px 0 0; opacity: .9; font-size: 14px; }

        .container { max-width: 900px; margin: 25px auto; padding: 0 15px; }

        .card {
            background: #fff;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,.07);
        }
        .card h2 { margin: 0 0 15px; font-size: 18px; color: #6a00f4; }

        .identitas { display: flex; gap: 30px; flex-wrap: wrap; }
        .identitas div span { display: block; font-size: 12px; color: #64748b; }
        .identitas div b { font-size: 15px; }

        label { font-weight: 600; font-size: 14px; }
        input[type=text] {
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            margin-left: 8px;
            width: 120px;
        }
        input[type=text]:focus { outline: 2px solid #6a00f4; border-color: transparent; }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th {
            background: #6a00f4;
            color: #fff;
            padding: 11px 12px;
            text-align: left;
            font-size: 14px;
        }
        td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        tr:hover td { background: #f8fafc; }
        .tengah { text-align: center; }
        input[type=checkbox] { width: 18px; height: 18px; cursor: pointer; accent-color: #6a00f4; }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-simpan { background: #6a00f4; color: #fff; margin-top: 18px; }
        .btn-simpan:hover { background: #5400c4; }
        .btn-cetak { background: #00a8b5; color: #fff; }
        .btn-cetak:hover { background: #008c97; }
        .btn-hapus { color: #dc2626; text-decoration: none; font-weight: 600; }
        .btn-hapus:hover { text-decoration: underline; }

        .baris-atas { display: flex; justify-content: space-between; align-items: center; }
        .total { text-align: right; margin-top: 12px; font-weight: 700; font-size: 15px; }
        .kembali { display: inline-block; margin-bottom: 15px; color: #6a00f4; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

<div class="header">
    <h1>UIN SULTAN MAULANA HASANUDDIN BANTEN</h1>
    <p>Sistem Informasi Akademik</p>
</div>

<div class="container">
    <a class="kembali" href="index.php">&larr; Kembali ke Beranda</a>

    <div class="card">
        <h2>Kartu Rencana Studi (KRS)</h2>
        <div class="identitas">
            <div><span>Nama</span><b><?php echo $nama; ?></b></div>
            <div><span>NIM</span><b><?php echo $nim; ?></b></div>
        </div>
    </div>

    <form action="proses-krs.php" method="POST">
        <div class="card">
            <h2>Pilih Mata Kuliah</h2>
            <label>Semester:</label>
            <input type="text" name="semester" required>

            <table>
                <tr>
                    <th class="tengah" width="70">Pilih</th>
                    <th width="100">Kode</th>
                    <th>Mata Kuliah</th>
                    <th class="tengah" width="80">SKS</th>
                </tr>
                <?php
                $mk = mysqli_query($db, "SELECT * FROM matakuliah");
                while($k = mysqli_fetch_array($mk)){
                    echo "<tr>";
                    echo "<td class='tengah'><input type='checkbox' name='kode_matkul[]' value='".$k['kode_matkul']."'></td>";
                    echo "<td>".$k['kode_matkul']."</td>";
                    echo "<td>".$k['nama_matkul']."</td>";
                    echo "<td class='tengah'>".$k['sks']."</td>";
                    echo "</tr>";
                }
                ?>
            </table>

            <input class="btn btn-simpan" type="submit" name="simpan" value="Simpan KRS">
        </div>
    </form>

    <div class="card">
        <div class="baris-atas">
            <h2 style="margin:0;">KRS Saya</h2>
            <a class="btn btn-cetak" href="cetak-krs.php" target="_blank">Cetak KRS</a>
        </div>

        <table>
            <tr>
                <th>Mata Kuliah</th>
                <th class="tengah" width="80">SKS</th>
                <th class="tengah" width="110">Semester</th>
                <th class="tengah" width="90">Aksi</th>
            </tr>
            <?php
            $stmt = mysqli_prepare($db, "SELECT krs.id_krs, matakuliah.nama_matkul, matakuliah.sks, krs.semester
                                         FROM krs JOIN matakuliah ON krs.kode_matkul = matakuliah.kode_matkul
                                         WHERE krs.nim = ?");
            mysqli_stmt_bind_param($stmt, "s", $nim);
            mysqli_stmt_execute($stmt);
            $hasil = mysqli_stmt_get_result($stmt);
            $total = 0;
            while($r = mysqli_fetch_array($hasil)){
                $total += (int)$r['sks'];
                echo "<tr>";
                echo "<td>".$r['nama_matkul']."</td>";
                echo "<td class='tengah'>".$r['sks']."</td>";
                echo "<td class='tengah'>".$r['semester']."</td>";
                echo "<td class='tengah'><a class='btn-hapus' href='delete-krs.php?id=".$r['id_krs']."' onclick=\"return confirm('Hapus matkul ini dari KRS?')\">Hapus</a></td>";
                echo "</tr>";
            }
            ?>
        </table>
        <div class="total">Total SKS: <?php echo $total; ?></div>
    </div>
</div>

</body>
</html>