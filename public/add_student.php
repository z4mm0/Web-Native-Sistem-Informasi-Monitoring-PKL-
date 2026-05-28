<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nis = isset($_POST['nis']) ? trim($_POST['nis']) : '';
  $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
  $kelas = isset($_POST['kelas']) ? trim($_POST['kelas']) : '';
  $password = isset($_POST['password']) ? trim($_POST['password']) : '';
  $jurusan_id = isset($_POST['jurusan_id']) ? intval($_POST['jurusan_id']) : null;
  $tempat_pkl_id = isset($_POST['tempat_pkl_id']) ? intval($_POST['tempat_pkl_id']) : null;
  $jk = isset($_POST['jenis_kelamin']) ? $_POST['jenis_kelamin'] : 'L';

  $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $mysqli->prepare("INSERT INTO tbl_siswa (nis,nama,kelas,password,jurusan_id,tempat_pkl_id,jenis_kelamin) VALUES (?, ?, ?, ?, ?, ?, ?)");
  if ($stmt) {
    $stmt->bind_param('ssssiss', $nis, $nama, $kelas, $hashedPassword, $jurusan_id, $tempat_pkl_id, $jk);
    $stmt->execute();
    $stmt->close();
  }
  header('Location: students.php');
  exit;
}

?>
<h2>Tambah Siswa</h2>
<form method="post">
  <div class="form-row">
    <label>NIS</label>
    <input name="nis">
  </div>
  <div class="form-row">
    <label>Nama</label>
    <input name="nama">
  </div>
  <div class="form-row">
    <label>Kelas</label>
    <input name="kelas">
  </div>
  <div class="form-row">
    <label>Password</label>
    <input name="password" type="password">
  </div>
  <div class="form-row">
    <label>Jurusan</label>
    <select name="jurusan_id">
      <option value="">-- Pilih Jurusan --</option>
      <?php
        $rj = $mysqli->query("SELECT id,nama FROM jurusan ORDER BY nama");
        while ($jj = $rj->fetch_assoc()) {
          echo '<option value="' . $jj['id'] . '">' . htmlspecialchars($jj['nama']) . '</option>';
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
          echo '<option value="' . $jj['id'] . '">' . htmlspecialchars($jj['nama']) . '</option>';
        }
      ?>
    </select>
  </div>
  <div class="form-row">
    <label>Jenis Kelamin</label>
    <select name="jenis_kelamin"><option value="L">L</option><option value="P">P</option></select>
  </div>
  <div>
    <button class="btn" type="submit">Simpan</button>
    <a class="btn" href="students.php">Batal</a>
  </div>
</form>

<?php include __DIR__ . '/footer.php'; ?>
