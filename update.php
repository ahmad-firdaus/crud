<?php
include "config.php";

$id = $_POST['id'];
$nama = $_POST['nama_anggota'];
$partai = $_POST['partai'];
$jabatan = $_POST['jabatan'];
$gaji = $_POST['gaji_pokok'];
$rumah = $_POST['tunjangan_rumah'];
$jab = $_POST['tunjangan_jabatan'];
$transport = $_POST['tunjangan_transportasi'];

mysqli_query($koneksi, "UPDATE gajidpr SET
    nama_anggota='$nama',
    partai='$partai',
    jabatan='$jabatan',
    gaji_pokok='$gaji',
    tunjangan_rumah='$rumah',
    tunjangan_jabatan='$jab',
    tunjangan_transportasi='$transport'
    WHERE id=$id
");

header("Location: index.php");
?>
