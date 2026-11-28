<?php
session_start();
include("config.php");

if(!isset($_SESSION['nim'])){
    header('Location: login.php');
    exit;
}
$nim = $_SESSION['nim'];

// data mahasiswa
$stmt = mysqli_prepare($db, "SELECT nim, nama_mahasiswa AS nama FROM mahasiswa WHERE nim=?");
mysqli_stmt_bind_param($stmt, "s", $nim);
mysqli_stmt_execute($stmt);
$mhs = mysqli_fetch_array(mysqli_stmt_get_result($stmt));

// data KRS
$stmt = mysqli_prepare($db, "SELECT matakuliah.kode_matkul, matakuliah.nama_matkul, matakuliah.sks, krs.semester
                             FROM krs JOIN matakuliah ON krs.kode_matkul = matakuliah.kode_matkul
                             WHERE krs.nim = ?");
mysqli_stmt_bind_param($stmt, "s", $nim);
mysqli_stmt_execute($stmt);
$rows = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$semester = count($rows) ? $rows[0]['semester'] : '-';
$total = 0;
foreach($rows as $r){ $total += (int)$r['sks']; }
?>
<!DOCTYPE html>
<html>
<head>
<title>KRS - <?php echo $mhs['nama']; ?></title>
<style>
    @page { size: A4 portrait; margin: 15mm; }

    body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; background: #ddd; }

    .kertas {
        width: 210mm;
        min-height: 297mm;
        margin: 15px auto;
        padding: 15mm;
        box-sizing: border-box;
        background: #fff;
    }

    .kop { display: flex; align-items: center; border-bottom: 3px double #000; padding-bottom: 8px; }
    .kop img { width: 70px; margin-right: 15px; }
    .kop div { text-align: center; flex: 1; }
    .kop h3, .kop h2, .kop p { margin: 2px 0; }
    h3.judul { text-align: center; margin: 15px 0; }
    .identitas { width: 100%; margin-bottom: 15px; }
    .identitas td { padding: 3px; }
    table.krs { width: 100%; border-collapse: collapse; }
    table.krs th, table.krs td { border-top: 1px solid #000; border-bottom: 1px solid #000; padding: 5px; }
    table.krs th { background: #e5e5e5; }
    .ttd { width: 100%; margin-top: 25px; }
    .ttd td { width: 50%; vertical-align: top; }
    .catatan { margin-top: 40px; font-size: 11px; }
    .tombol { width: 210mm; margin: 15px auto 0; }

    @media print {
        body { background: #fff; }
        .kertas { width: auto; min-height: 0; margin: 0; padding: 0; }
        .tombol { display: none; }
        * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
</head>
<body>

<div class="tombol">
    <button onclick="window.print()">Cetak</button>
    <a href="tampilan-krs.php">Kembali</a>
</div>

<div class="kertas">

    <div class="kop">
        <img src="images/uin.jpg" alt="logo">
        <div>
            <h3>KEMENTERIAN AGAMA</h3>
            <h2>UNIVERSITAS ISLAM NEGERI</h2>
            <h3>SULTAN MAULANA HASANUDDIN BANTEN</h3>
            <p>Jl. Syech Nawawi Al-Bantani, Andamui, Curug Kota Serang, Banten</p>
        </div>
    </div>

    <h3 class="judul">KARTU RENCANA STUDI (KRS) MAHASISWA</h3>

    <table class="identitas">
        <tr>
            <td width="12%">NAMA</td><td width="38%">: <?php echo $mhs['nama']; ?></td>
            <td width="15%">FAKULTAS</td><td>: SAINS DAN TEKNOLOGI</td>
        </tr>
        <tr>
            <td>NIM</td><td>: <?php echo $mhs['nim']; ?></td>
            <td>PRODI/JENJANG</td><td>: INFORMATIKA / S1</td>
        </tr>
        <tr>
            <td>SEMESTER</td><td>: <?php echo $semester; ?></td>
            <td>JUMLAH SKS</td><td>: <?php echo $total; ?></td>
        </tr>
        <tr>
            <td>TH AKADEMIK</td><td>: Ganjil 2026/2027</td>
            <td></td><td></td>
        </tr>
    </table>

    <table class="krs">
        <tr>
            <th width="6%">NO</th>
            <th width="18%">KODE MK</th>
            <th>MATA KULIAH</th>
            <th width="12%">SKS</th>
        </tr>
        <?php
        $no = 1;
        foreach($rows as $r){
            echo "<tr>";
            echo "<td align='center'>".$no++."</td>";
            echo "<td align='center'>".$r['kode_matkul']."</td>";
            echo "<td>".strtoupper($r['nama_matkul'])."</td>";
            echo "<td align='center'>".$r['sks']."</td>";
            echo "</tr>";
        }
        ?>
        <tr>
            <td colspan="3" align="center"><b>J U M L A H &nbsp; S K S</b></td>
            <td align="center"><b><?php echo $total; ?></b></td>
        </tr>
    </table>

    <table class="ttd">
        <tr>
            <td>Menyetujui<br>Dosen Pembimbing,<br><br><br><br><br>
                _______________________<br>NIP/NIDN.</td>
            <td>Serang, <?php echo date('d F Y'); ?><br>Mahasiswa,<br><br><br><br><br>
                <b><?php echo $mhs['nama']; ?></b></td>
        </tr>
    </table>

    <div class="catatan">
        <b>Catatan :</b><br>
        KRS dicetak 2 Lembar:<br>
        Lembar ke-1 = Mahasiswa<br>
        Lembar ke-2 = Pembimbing Akademik
    </div>

</div>

</body>
</html>