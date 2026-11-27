<?php

include_once('koneksi.php');

if(isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $nis = $_POST['nis'];
    $jurusan = $_POST['jurusan'];

    $query = mysqli_query($db, "INSERT INTO anggota (nama, nis, jurusan) VALUES ('$nama', '$nis', '$jurusan')");

    if($query){
        header('Location: anggota.php');
    }else {
        echo 'gagal menyimpan data';
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Tambah Anggota</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<link rel="stylesheet" href="css/tambah.css">
</head>
<body>
	<!-- SVG background hiasan buku animasi -->
	<div style="position:fixed;z-index:0;inset:0;pointer-events:none;">
		<svg width="100%" height="100%" viewBox="0 0 1440 900" fill="none" xmlns="http://www.w3.org/2000/svg" style="position:absolute;top:0;left:0;">
			<g opacity="0.13">
				<rect x="80" y="120" width="220" height="120" rx="18" fill="#4f8cff"/>
				<rect x="1100" y="80" width="180" height="100" rx="16" fill="#2563eb"/>
				<rect x="300" y="700" width="200" height="90" rx="15" fill="#f59e42"/>
				<rect x="900" y="650" width="220" height="110" rx="18" fill="#ef4444"/>
				<rect x="600" y="200" width="180" height="90" rx="15" fill="#2d3a4b"/>
				<rect x="700" y="500" width="120" height="60" rx="12" fill="#4f8cff"/>
				<rect x="1250" y="400" width="120" height="60" rx="12" fill="#f59e42"/>
			</g>
			<!-- animasi buku -->
			<g>
				<g>
					<rect x="180" y="320" width="120" height="70" rx="12" fill="#fff" stroke="#4f8cff" stroke-width="3"/>
					<rect x="200" y="335" width="80" height="10" rx="4" fill="#e0e7ef"/>
					<rect x="200" y="355" width="60" height="8" rx="4" fill="#e0e7ef"/>
					<rect x="200" y="370" width="40" height="7" rx="3.5" fill="#e0e7ef"/>
				</g>
				<g>
					<rect x="1150" y="600" width="110" height="65" rx="11" fill="#fff" stroke="#2563eb" stroke-width="3"/>
					<rect x="1170" y="615" width="70" height="9" rx="4" fill="#e0e7ef"/>
					<rect x="1170" y="635" width="50" height="7" rx="3.5" fill="#e0e7ef"/>
				</g>
			</g>
		</svg>
	</div>

	<div class="container" style="position:relative;z-index:1;">
		<h2>Tambah Anggota</h2>
		<form action="" method="POST" id="formTambahBuku" autocomplete="off">
			<label for="Nama">Nama</label>
			<input type="text" id="Nama" name="nama" required>

			<label for="nis">nis</label>
			<input type="text" id="nis" name="nis" required>

			<label for="jurusan">jurusan</label>
			<select name="jurusan" id="jurusan" required>
                <option value="RPL">RPL</option>
                <option value="TKJ">TKJ</option>
                <option value="MM">MM</option>
            </select>

			
			<div class="form-actions">
				<button type="submit" name="submit" class="btn"><i class="fa fa-save"></i> Simpan</button>
				<a href="anggota.php" class="back-link"><i class="fa fa-arrow-left"></i> Kembali</a>
			</div>
		</form>
	</div>
	
</body>
</html>
