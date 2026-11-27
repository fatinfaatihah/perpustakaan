<?php
 include_once('koneksi.php');

//  1. ambil data anggota
$query_anggota = mysqli_query($db, 'SELECT * FROM anggota');

//  2. ambil data buku
$query_buku = mysqli_query($db, 'SELECT * FROM book WHERE stok > 0');

// 3. proses simpan peminjaman saat tombol di klik
if (isset($_POST['submit'])) {
    $id_anggota = $_POST['id_anggota'];
    $id_buku = $_POST['id_buku'];

    // query 1 : simpan transaksi peminjaman
    $query_insert = mysqli_query($db, "INSERT INTO peminjaman (id_anggota, id_buku, tgl_pinjam, tgl_jatuh_tempo, status) VALUES ('$id_anggota','$id_buku', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'dipinjam')");

    if($query_insert) {
        //  query  2 : ubah stok nya
        mysqli_query($db, "UPDATE book SET stok = stok - 1 WHERE id = $id_buku");

        header('Location: peminjaman.php');
    } else {
        echo 'gagal nyimpen';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/tambah.css">
</head>

<body>
    <!-- SVG background hiasan buku animasi -->
    <div style="position:fixed;z-index:0;inset:0;pointer-events:none;">
        <svg width="100%" height="100%" viewBox="0 0 1440 900" fill="none" xmlns="http://www.w3.org/2000/svg"
            style="position:absolute;top:0;left:0;">
            <g opacity="0.13">
                <rect x="80" y="120" width="220" height="120" rx="18" fill="#4f8cff" />
                <rect x="1100" y="80" width="180" height="100" rx="16" fill="#2563eb" />
                <rect x="300" y="700" width="200" height="90" rx="15" fill="#f59e42" />
                <rect x="900" y="650" width="220" height="110" rx="18" fill="#ef4444" />
                <rect x="600" y="200" width="180" height="90" rx="15" fill="#2d3a4b" />
                <rect x="700" y="500" width="120" height="60" rx="12" fill="#4f8cff" />
                <rect x="1250" y="400" width="120" height="60" rx="12" fill="#f59e42" />
            </g>
            <!-- animasi buku -->
            <g>
                <g>
                    <rect x="180" y="320" width="120" height="70" rx="12" fill="#fff" stroke="#4f8cff"
                        stroke-width="3" />
                    <rect x="200" y="335" width="80" height="10" rx="4" fill="#e0e7ef" />
                    <rect x="200" y="355" width="60" height="8" rx="4" fill="#e0e7ef" />
                    <rect x="200" y="370" width="40" height="7" rx="3.5" fill="#e0e7ef" />
                </g>
                <g>
                    <rect x="1150" y="600" width="110" height="65" rx="11" fill="#fff" stroke="#2563eb"
                        stroke-width="3" />
                    <rect x="1170" y="615" width="70" height="9" rx="4" fill="#e0e7ef" />
                    <rect x="1170" y="635" width="50" height="7" rx="3.5" fill="#e0e7ef" />
                </g>
            </g>
        </svg>
    </div>

    <div class="container" style="position:relative;z-index:1;">
        <h2>Tambah Anggota</h2>
        <form action="" method="POST" id="formTambahBuku" autocomplete="off">
            <label for="id_anggota">Nama Anggota</label>
            <select name="id_anggota" id="id_anggota" required>
                <option value="">-- Pilih Anggota --</option>
                <?php while ($anggota = mysqli_fetch_assoc($query_anggota)) : ?>
                    <option value="<?php echo $anggota['id']; ?>">
                        <?php echo $anggota['nama']; ?> 
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="id_buku">Buku (Hanya yang ada stok)</label>
            <select name="id_buku" id="id_buku" required>
                <option value="">-- Pilih Buku --</option>
                <?php while ($buku = mysqli_fetch_assoc($query_buku)) : ?>
                    <option value="<?php echo $buku['id']; ?>">
                        <?php echo $buku['judul']; ?> (Sisa Stok: <?php echo $buku['stok']; ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <div class="form-actions">
                <button type="submit" name="submit" class="btn"><i class="fa fa-save"></i> Simpan Peminjaman</button>
                <a href="peminjaman.php" class="back-link"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>
        </form>
    </div>

</body>

</html>