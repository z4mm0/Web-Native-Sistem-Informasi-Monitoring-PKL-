<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $mysqli->real_escape_string($_POST['nama']);
    $alamat = $mysqli->real_escape_string($_POST['alamat']);
    $kontak = $mysqli->real_escape_string($_POST['kontak']);

    $mysqli->query("INSERT INTO tbl_tempat_pkl (nama,alamat,kontak) VALUES ('".$nama."','".$alamat."','".$kontak."')");
    header('Location: places.php'); exit;
}

?>
<h2>Tambah Tempat PKL</h2>
<form method="post">
  <div class="form-row"><label>Nama</label><input name="nama"></div>
  <div class="form-row"><label>Alamat</label><textarea name="alamat"></textarea></div>
  <div class="form-row"><label>Kontak</label><input name="kontak"></div>
  <div>
    <button class="btn" type="submit">Simpan</button>
    <a class="btn" href="places.php">Batal</a>
  </div>
</form>

<?php include __DIR__ . '/footer.php'; ?>
