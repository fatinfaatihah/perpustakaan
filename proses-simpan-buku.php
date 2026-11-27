<?php

// buat manggil file koneksi.php
include_once('koneksi.php');

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    // judul = buku mtk
    $penulis = $_POST['penulis'];
    // penulis = budi
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $stok = $_POST['stok'];

    $query = mysqli_query($db, "INSERT INTO book (judul, penulis, penerbit, tahun_terbit, stok) VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', '$stok')");

    if ($query) {
        header('Location: buku.php');
        exit();
    } else {
        echo "error : ". mysqli_error($db);
    }
}

?>