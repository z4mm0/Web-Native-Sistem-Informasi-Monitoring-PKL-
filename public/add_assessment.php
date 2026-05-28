<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php';

$siswa_res = $mysqli->query("SELECT id,nama FROM tbl_siswa ORDER BY nama");
$temp_res = $mysqli->query("SELECT id,nama FROM tbl_tempat_pkl ORDER BY nama");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siswa = $_POST['siswa_id'];
    $tempat = $_POST['tempat_id'] ? $_POST['tempat_id'] : 'NULL';
    $kehadiran = intval($_POST['nilai_kehadiran']);
    $sikap = intval($_POST['nilai_sikap']);
    $ketr = intval($_POST['nilai_keterampilan']);
    $cat = $_POST['catatan'];

    $mysqli->query("INSERT INTO tbl_penilaian (siswa_id,tempat_id,nilai_kehadiran,nilai_sikap,nilai_keterampilan,catatan) VALUES (".$siswa.",".$tempat.",".$kehadiran.",".$sikap.",".$ketr.", '".$cat."')");
    header('Location: assessments.php'); exit;
}

?>
<h2>Tambah Penilaian</h2>
<form method="post">
  <div class="form-row">
    <label>Siswa</label>
    <select name="siswa_id">
      <?php while($s = $siswa_res->fetch_assoc()): ?>
        <option value="<?php echo $s['id']; ?>"><?php echo $s['nama']; ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="form-row">
    <label>Tempat PKL (opsional)</label>
    <select name="tempat_id">
      <option value="">-- Pilih --</option>
      <?php while($t = $temp_res->fetch_assoc()): ?>
        <option value="<?php echo $t['id']; ?>"><?php echo $t['nama']; ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="form-row"><label>Kehadiran</label><input name="nilai_kehadiran" value="0"></div>
  <div class="form-row"><label>Sikap</label><input name="nilai_sikap" value="0"></div>
  <div class="form-row"><label>Keterampilan</label><input name="nilai_keterampilan" value="0"></div>
  <div class="form-row"><label>Catatan</label><textarea name="catatan"></textarea></div>
  <div>
    <button class="btn" type="submit">Simpan</button>
    <a class="btn" href="assessments.php">Batal</a>
  </div>
</form>

<?php include __DIR__ . '/footer.php'; ?>
