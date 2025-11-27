<?php
include "config.php";

$nama = $_POST['nama_anggota'];
$partai = $_POST['partai'];
$jabatan = $_POST['jabatan'];
$gaji = $_POST['gaji_pokok'];
$rumah = $_POST['tunjangan_rumah'];
$jab = $_POST['tunjangan_jabatan'];
$transport = $_POST['tunjangan_transportasi'];

mysqli_query($koneksi, "
    INSERT INTO gajidpr 
    (nama_anggota, partai, jabatan, gaji_pokok, tunjangan_rumah, tunjangan_jabatan, tunjangan_transportasi)
    VALUES (
        '$nama',
        '$partai',
        '$jabatan',
        '$gaji',
        '$rumah',
        '$jab',
        '$transport'
    )
");

header("Location: index.php");
exit();
?>
