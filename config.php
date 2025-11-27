<?php
$servername = "localhost";
$username = "root";  // default XAMPP
$password = "";      // default kosong
$database = "Latxi"; // ganti sesuai nama database kamu

// gunakan $koneksi supaya sesuai dengan file lain (index.php, create.php, store.php, update.php, delete.php, edit.php)
$koneksi = mysqli_connect($servername, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>