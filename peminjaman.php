<?php
include_once 'koneksi.php';
// include once buat manggil file koneksi.php biar bisa konek ke database

$query = mysqli_query($db, "SELECT peminjaman.*, anggota.nama, book.judul   
                            FROM peminjaman
                            LEFT JOIN anggota on peminjaman.id_anggota = anggota.id
                            LEFT JOIN book on peminjaman.id_buku = book.id
                            ORDER BY peminjaman.id DESC");
$nomor =1;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peminjaman</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/buku.css">
</head>

<body>
    <!-- SVG background rak buku dan lampu -->
    <div style="position:fixed;z-index:0;inset:0;pointer-events:none;">
        <svg width="100%" height="100%" viewBox="0 0 1440 900" fill="none" xmlns="http://www.w3.org/2000/svg"
            style="position:absolute;top:0;left:0;">
            <!-- Rak buku bawah kiri -->
            <g opacity="0.12">
                <rect x="60" y="760" width="320" height="30" rx="8" fill="#2d3a4b" />
                <rect x="80" y="700" width="40" height="60" rx="6" fill="#4f8cff" />
                <rect x="130" y="710" width="30" height="50" rx="5" fill="#f59e42" />
                <rect x="170" y="690" width="50" height="70" rx="7" fill="#ef4444" />
                <rect x="230" y="720" width="35" height="40" rx="5" fill="#2563eb" />
                <rect x="275" y="705" width="25" height="55" rx="5" fill="#2d3a4b" />
            </g>
            <!-- Rak buku bawah kanan -->
            <g opacity="0.12">
                <rect x="1060" y="800" width="320" height="30" rx="8" fill="#2d3a4b" />
                <rect x="1080" y="740" width="40" height="60" rx="6" fill="#4f8cff" />
                <rect x="1130" y="750" width="30" height="50" rx="5" fill="#f59e42" />
                <rect x="1170" y="730" width="50" height="70" rx="7" fill="#ef4444" />
                <rect x="1230" y="760" width="35" height="40" rx="5" fill="#2563eb" />
                <rect x="1275" y="745" width="25" height="55" rx="5" fill="#2d3a4b" />
            </g>
            <!-- Lampu gantung -->
            <g opacity="0.18">
                <rect x="700" y="0" width="8" height="90" rx="4" fill="#cbd5e1" />
                <ellipse cx="704" cy="110" rx="38" ry="22" fill="#f59e42" />
                <ellipse cx="704" cy="110" rx="28" ry="14" fill="#fff" opacity="0.5" />
            </g>
        </svg>
    </div>

    <!-- Link kembali ke dashboard -->
    <div style="max-width:900px;margin:32px auto 0 auto;padding:0 8px 8px 8px;">
        <a href="index.php"
            style="display:inline-flex;align-items:center;gap:7px;color:#4f8cff;font-size:16px;text-decoration:none;font-weight:500;">
            <i class="fa fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- table peminjaman -->
    <div class="container" style="position:relative;z-index:1;">
        <h1>Daftar Peminjaman</h1>
        <a href="tambahPeminjaman.php" class="add-btn"><i class="fa fa-plus"></i> Tambah Peminjaman</a>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl jatuh tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="bukuTableBody">
                <?php foreach ($query as $pinjam) { ?>
                <tr>
                    <td><?php echo $nomor++ ?></td>
                    <td><?php echo $pinjam ['nama'] ?></td>
                    <td><?php echo $pinjam ['judul'] ?></td>
                    <td><?php echo $pinjam ['tgl_pinjam'] ?></td>
                    <td><?php echo $pinjam ['tgl_jatuh_tempo'] ?></td>
                    <td><?php echo $pinjam ['tgl_kembali'] ?$pinjam['tgl_kembali'] : '-' ?></td>
                    <td>
                        <span style="padding: 4px 8px; border-radius: 4px; font-weight: 600; font-size: 12px; <?php echo $pinjam['status'] == 'dipinjam' ? 'background : #fff3cd; color : #856404;' : 'background: #d4edda; color: #155724;'; ?>">
                            <?php echo $pinjam ['status'] ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?php echo ($pinjam['status'] == 'dipinjam') ? 'editPeminjaman.php?id=' .$pinjam['id'] : '#';?>" class="action-btn-edit">
                           <i class="fa fa-edit"></i>
                        </a>
                        <a href="hapusPeminjaman.php?id=<?php echo $pinjam['id'] ?>" class="action-btn delete">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
               <?php } ?>
            </tbody>
        </table>
    </div>
</body>

</html>