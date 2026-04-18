<?php
session_start();

if(isset($_GET['nama'])){
    $nama = $_GET['nama'];

    echo "<p>Data <b>$nama</b> berhasil dihapus</p>";
}
?>

<a href="dashboard.php">Kembali</a>