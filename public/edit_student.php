<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) { header('Location: students.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nis = isset($_POST['nis']) ? trim($_POST['nis']) : '';
  $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
  $kelas = isset($_POST['kelas']) ? trim($_POST['kelas']) : '';
  $password = isset($_POST['password']) ? trim($_POST['password']) : '';
  $jurusan_id = isset($_POST['jurusan_id']) ? intval($_POST['jurusan_id']) : null;
  $tempat_pkl_id = isset($_POST['tempat_pkl_id']) ? intval($_POST['tempat_pkl_id']) : null;
  $jk = isset($_POST['jenis_kelamin']) ? $_POST['jenis_kelamin'] : 'L';

  if (!empty($password)) {
    $stmt = $mysqli->prepare("UPDATE tbl_siswa SET nis=?, nama=?, kelas=?, password=?, jurusan_id=?, tempat_pkl_id=?, jenis_kelamin=? WHERE id = ?");
    $stmt->bind_param('ssssiisi', $nis, $nama, $kelas, $password, $jurusan_id, $tempat_pkl_id, $jk, $id);
  } else {
    $stmt = $mysqli->prepare("UPDATE tbl_siswa SET nis=?, nama=?, kelas=?, jurusan_id=?, tempat_pkl_id=?, jenis_kelamin=? WHERE id = ?");
    $stmt->bind_param('sssiisi', $nis, $nama, $kelas, $jurusan_id, $tempat_pkl_id, $jk, $id);
  }
  if ($stmt) {
    $stmt->execute();
    $stmt->close();
  }
  header('Location: students.php'); exit;
}

$stmtR = $mysqli->prepare("SELECT id,nis,nama,kelas,password,jurusan_id,tempat_pkl_id,jenis_kelamin FROM tbl_siswa WHERE id = ? LIMIT 1");
$row = [];
if ($stmtR) {
  $stmtR->bind_param('i', $id);
  $stmtR->execute();
  $resR = $stmtR->get_result();
  $row = $resR->fetch_assoc();
  $stmtR->close();
}

?>
<h2>Edit Siswa</h2>
<form method="post">
  <div class="form-row">
    <label>NIS</label>
    <input name="nis" value="<?php echo htmlspecialchars($row['nis']); ?>">
  </div>
  <div class="form-row">
    <label>Nama</label>
    <input name="nama" value="<?php echo htmlspecialchars($row['nama']); ?>">
  </div>
  <div class="form-row">
    <label>Kelas</label>
    <input name="kelas" value="<?php echo htmlspecialchars($row['kelas']); ?>">
  </div>
  <div class="form-row">
    <label>Password</label>
    <input name="password" type="password" placeholder="Kosongkan jika tidak ingin mengubah">
  </div>
  <div class="form-row">
    <label>Jurusan</label>
    <select name="jurusan_id">
      <option value="">-- Pilih Jurusan --</option>
      <?php
        $rj = $mysqli->query("SELECT id,nama FROM jurusan ORDER BY nama");
        while ($jj = $rj->fetch_assoc()) {
          $sel = ($row['jurusan_id'] == $jj['id']) ? ' selected' : '';
          echo '<option value="' . $jj['id'] . '"' . $sel . '>' . htmlspecialchars($jj['nama']) . '</option>';
        }
      ?>
    </select>
  </div>
  <div class="form-row">
    <label>Tempat PKL</label>
    <select name="tempat_pkl_id">
      <option value="">-- Pilih Tempat PKL --</option>
      <?php
        $rj = $mysqli->query("SELECT id,nama FROM tbl_tempat_pkl ORDER BY nama");
        while ($jj = $rj->fetch_assoc()) {
          $sel = ($row['tempat_pkl_id'] == $jj['id']) ? ' selected' : '';
          echo '<option value="' . $jj['id'] . '"' . $sel . '>' . htmlspecialchars($jj['nama']) . '</option>';
        }
      ?>
    </select>
  </div>
  <div class="form-row">
    <label>Jenis Kelamin</label>
    <select name="jenis_kelamin"><option value="L" <?php if($row['jenis_kelamin']=='L') echo 'selected'; ?>>L</option><option value="P" <?php if($row['jenis_kelamin']=='P') echo 'selected'; ?>>P</option></select>
  </div>
  <div>
    <button class="btn" type="submit">Simpan</button>
    <a class="btn" href="students.php">Batal</a>
  </div>
</form>

<?php include __DIR__ . '/footer.php'; ?>
