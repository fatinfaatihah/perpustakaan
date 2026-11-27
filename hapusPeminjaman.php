<?php

include_once('koneksi.php');

$id = $_GET['id'];

$query = mysqli_query($db, "DELETE FROM peminjaman WHERE id = $id");

header('Location: peminjaman.php');

?>