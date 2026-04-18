<?php
session_start();

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];

    $file = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$file);

    $msg = "Data berhasil ditambah!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Tambah Data</h2>

    <?php if(isset($msg)) echo "<p class='success'>$msg</p>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="nama" placeholder="Nama"><br>
        <input type="file" name="file"><br>
        <button name="simpan">Simpan</button>
    </form>

    <a href="dashboard.php" class="btn">Kembali</a>
</div>

</body>
</html>

<?php
//if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $lokasi = $_POST['lokasi'];
    $status = $_POST['status'];

    $file = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$file);

    echo "Data berhasil ditambah";
}
?>

<form method="POST" enctype="multipart/form-data">
<input type="text" name="nama" placeholder="Nama"><br>
<input type="text" name="lokasi" placeholder="Lokasi"><br>

<select name="status">
<option>Aktif</option>
<option>Nonaktif</option>
</select><br>

<input type="file" name="file"><br>
<button name="simpan">Simpan</button>
</form>

-- Buat database
CREATE DATABASE db_monitoring;

-- Pakai database
USE db_monitoring;

-- Buat tabel data monitoring (CCTV / sensor)
CREATE TABLE data_monitoring (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    lokasi VARCHAR(100),
    status VARCHAR(20)
);

-- (Optional) Tambah data awal biar langsung ada isi
INSERT INTO data_monitoring (nama, lokasi, status) VALUES
('CCTV 1', 'Parkiran', 'Aktif'),
('CCTV 2', 'Lobby', 'Nonaktif'),
('CCTV 3', 'Gudang', 'Aktif');