<!DOCTYPE html>
<html>
<head>
    <title>SIAKAD UIN BANTEN</title>
</head>

<body>
    <center><h1>UIN SULTAN MAULANA HASANUDDIN BANTEN</h1></center>
    <h2>Pendaftaran Mahasiswa Baru</h2>

    <form action="proses-daftar.php" method="POST">
	  <table>
	   <tr>
		<td>NIM</td>
		<td>:</td>
		<td><input type="text" name="nim"/></td>
	   </tr>
	   <tr>
		<td>Nama Mahasiswa</td>
		<td>:</td>
		<td><input type="text" name="nama_mahasiswa"/></td>
	   </tr>
	  <td>Jenis Kelamin</td>
		<td>:</td>
		    <td><select name="jenis_kelamin">
		    <option value="">Pilih</option>
		    <option value="Laki-Laki">Laki - Laki</option>
		    <option value="Perempuan">Perempuan</option>
		    </select>
		    </td>
		</tr> 
		<tr>
		<td>Kode Prodi</td>
		<td>:</td>
		    <td><select name="kode_prodi">
		    <option value="">Pilih</option>
		    <option value="FIS">FIS</option>
		    <option value="KIM">KIM</option>
			<option value="BIO">BIO</option>
			<option value="MAT">MAT</option>
			<option value="INF">INF</option>
		    </select>
		    </td>
       </tr>
	   <tr>
		<td>Alamat</td>
		<td>:</td>
		<td><input type="text" name="alamat"/></td>
	   </tr>
	   <tr>
		<td>E-Mail</td>
		<td>:</td>
		<td><input type="text" name="email"/></td>
	   </tr>
	   <tr>
		<td>No. Telp/HP</td>
		<td>:</td>
		<td><input type="text" name="no_hp"/></td>
	   </tr>
	   	<td>Status</td>
		<td>:</td>
		    <td><select name="status">
		    <option value="">Pilih</option>
		    <option value="Aktif">Aktif</option>
		    <option value="Cuti">Cuti</option>
			<option value="Drop Out">Drop Out</option>
			<option value="Lulus">Lulus</option>
		    </select>
		    </td>
	</table>
	   <tr>
		<input type="submit" value="Daftar" name="daftar">
	   </tr>
     </form>

   </body>
</html>