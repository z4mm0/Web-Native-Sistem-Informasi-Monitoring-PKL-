<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) { header('Location: assessments.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siswa = $_POST['siswa_id'];
    $tempat = $_POST['tempat_id'] ? $_POST['tempat_id'] : 'NULL';
    $kehadiran = intval($_POST['nilai_kehadiran']);
    $sikap = intval($_POST['nilai_sikap']);
    $ketr = intval($_POST['nilai_keterampilan']);
    $cat = $_POST['catatan'];

    $mysqli->query("UPDATE tbl_penilaian SET siswa_id=".$siswa.", tempat_id=".$tempat.", nilai_kehadiran=".$kehadiran.", nilai_sikap=".$sikap.", nilai_keterampilan=".$ketr.", catatan='".$cat."' WHERE id=".$id);
    header('Location: assessments.php'); exit;
}

$res = $mysqli->query("SELECT * FROM tbl_penilaian WHERE id=".$id);
$row = $res->fetch_assoc();

$siswa_res = $mysqli->query("SELECT id,nama FROM tbl_siswa ORDER BY nama");
$temp_res = $mysqli->query("SELECT id,nama FROM tbl_tempat_pkl ORDER BY nama");

?>
<h2>Edit Penilaian</h2>
<form method="post">
  <div class="form-row">
    <label>Siswa</label>
    <select name="siswa_id">
      <?php while($s = $siswa_res->fetch_assoc()): ?>
        <option value="<?php echo $s['id']; ?>" <?php if($s['id']==$row['siswa_id']) echo 'selected'; ?>><?php echo $s['nama']; ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="form-row">
    <label>Tempat PKL (opsional)</label>
    <select name="tempat_id">
      <option value="">-- Pilih --</option>
      <?php while($t = $temp_res->fetch_assoc()): ?>
        <option value="<?php echo $t['id']; ?>" <?php if($t['id']==$row['tempat_id']) echo 'selected'; ?>><?php echo $t['nama']; ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="form-row"><label>Kehadiran</label><input name="nilai_kehadiran" value="<?php echo $row['nilai_kehadiran']; ?>"></div>
  <div class="form-row"><label>Sikap</label><input name="nilai_sikap" value="<?php echo $row['nilai_sikap']; ?>"></div>
  <div class="form-row"><label>Keterampilan</label><input name="nilai_keterampilan" value="<?php echo $row['nilai_keterampilan']; ?>"></div>
  <div class="form-row"><label>Catatan</label><textarea name="catatan"><?php echo $row['catatan']; ?></textarea></div>
  <div>
    <button class="btn" type="submit">Simpan</button>
    <a class="btn" href="assessments.php">Batal</a>
  </div>
</form>

<?php include __DIR__ . '/footer.php'; ?>
