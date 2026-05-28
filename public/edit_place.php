<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) { header('Location: places.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $mysqli->real_escape_string($_POST['nama']);
    $alamat = $mysqli->real_escape_string($_POST['alamat']);
    $kontak = $mysqli->real_escape_string($_POST['kontak']);

    $mysqli->query("UPDATE tbl_tempat_pkl SET nama='".$nama."', alamat='".$alamat."', kontak='".$kontak."' WHERE id=".$id);
    header('Location: places.php'); exit;
}

$res = $mysqli->query("SELECT * FROM tbl_tempat_pkl WHERE id=".$id);
$row = $res->fetch_assoc();

?>
<h2>Edit Tempat PKL</h2>
<form method="post">
  <div class="form-row"><label>Nama</label><input name="nama" value="<?php echo htmlspecialchars($row['nama']); ?>"></div>
  <div class="form-row"><label>Alamat</label><textarea name="alamat"><?php echo htmlspecialchars($row['alamat']); ?></textarea></div>
  <div class="form-row"><label>Kontak</label><input name="kontak" value="<?php echo htmlspecialchars($row['kontak']); ?>"></div>
  <div>
    <button class="btn" type="submit">Simpan</button>
    <a class="btn" href="places.php">Batal</a>
  </div>
</form>

<?php include __DIR__ . '/footer.php'; ?>
