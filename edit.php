<?php
include "config.php";
$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM gajidpr WHERE id=$id");
$data = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Gaji DPR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container py-4">

<h2>Edit Data</h2>

<form action="update.php" method="POST" id="form">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <div class="mb-3">
        <label>Nama Anggota</label>
        <input type="text" name="nama_anggota" class="form-control" value="<?= $data['nama_anggota'] ?>" required>
    </div>
    <div class="mb-3">
        <label>Partai</label>
        <input type="text" name="partai" class="form-control" value="<?= $data['partai'] ?>" required>
    </div>
    <div class="mb-3">
        <label>Nama Anggota</label>
        <input type="text" name="nama_anggota" class="form-control" value="<?= $data['nama_anggota'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Jabatan</label>
        <input type="text" name="jabatan" class="form-control" value="<?= $data['jabatan'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Gaji Pokok</label>
        <input type="text" class="form-control currency" data-target="gaji_pokok" placeholder="Rp 0" >
        <input type="hidden" name="gaji_pokok" id="gaji_pokok" value="<?= $data['gaji_pokok'] ?>">
    </div>

    <div class="mb-3">
        <label>Tunjangan Rumah</label>
        <input type="text" class="form-control currency" data-target="tunjangan_rumah" placeholder="Rp 0" >
        <input type="hidden" name="tunjangan_rumah" id="tunjangan_rumah" value="<?= $data['tunjangan_rumah'] ?>">
    </div>

    <div class="mb-3">
        <label>Tunjangan Jabatan</label>
        <input type="text" class="form-control currency" data-target="tunjangan_jabatan" placeholder="Rp 0" >
        <input type="hidden" name="tunjangan_jabatan" id="tunjangan_jabatan" value="<?= $data['tunjangan_jabatan'] ?>">
    </div>
    <div class="mb-3">
        <label>Tunjangan Transportasi</label>
        <input type="text" class="form-control currency" data-target="tunjangan_transportasi" placeholder="Rp 0" >
        <input type="hidden" name="tunjangan_transportasi" id="tunjangan_transportasi" value="<?= $data['tunjangan_transportasi'] ?>">
    </div>

    <button class="btn btn-primary">Update</button>
</form>

<script>
  // Format angka menjadi "Rp 1.234.567" (tanpa desimal)
  function formatRupiahFromDigits(digits) {
    if (!digits) return '';
    return 'Rp ' + digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  document.querySelectorAll('.currency').forEach(function(input){
    const targetId = input.dataset.target;
    const hidden = document.getElementById(targetId);

    // Inisialisasi jika ada nilai default di hidden
    if (hidden && hidden.value) {
      input.value = formatRupiahFromDigits(hidden.value.toString());
    }

    input.addEventListener('input', function(){
      // Ambil hanya digit (hapus non-digit)
      const digits = input.value.replace(/\D/g, '');
      // Tampilkan terformat dengan titik sebagai pemisah ribuan
      input.value = digits ? formatRupiahFromDigits(digits) : '';
      // Simpan nilai mentah ke input hidden untuk dikirim ke server
      if (hidden) hidden.value = digits;
      // tempatkan kursor di akhir (sederhana)
      input.setSelectionRange(input.value.length, input.value.length);
    });
  });

  // Pastikan sebelum submit hidden ter-update (backup)
  document.getElementById('form').addEventListener('submit', function(){
    document.querySelectorAll('.currency').forEach(function(input){
      const targetId = input.dataset.target;
      const hidden = document.getElementById(targetId);
      if (hidden) hidden.value = (input.value || '').replace(/\D/g, '');
    });
  });
</script>

</body>
</html>
