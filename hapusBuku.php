<?php

include_once('koneksi.php');

$id = $_GET['id'];

$query = mysqli_query($db, "DELETE FROM book WHERE id = $id ");

// kalau query nya berhasil
header('Location: buku.php');

?>