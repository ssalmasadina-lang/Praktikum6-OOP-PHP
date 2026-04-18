<?php
include "koneksi.php";

if(isset($_POST['register'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    mysqli_query($conn, "INSERT INTO users VALUES('', '$user', '$pass')");
    echo "Register berhasil";
}
?>