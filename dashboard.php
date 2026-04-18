<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container">
    <h2>Dashboard</h2>
    <p>Halo, <?php echo $_SESSION['user']; ?></p>

    <a href="tambah.php" class="btn">Tambah Data</a>
    <a href="hapus.php?nama=andi" class="btn logout">Hapus Data</a>
    <a href="logout.php" class="btn logout">Logout</a>
</div>

<?php include "footer.php"; ?>

</body>
</html>