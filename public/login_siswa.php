<?php
include __DIR__ . '/../db/connection.php';
// load page-specific stylesheet and JS
$extra_css = '../css/login-aktivitas.css';
$extra_js = '../js/login-aktivitas.js';
include __DIR__ . '/header.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = isset($_POST['nis']) ? trim($_POST['nis']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    if ($nis === '') {
        $err = 'Masukkan NIS.';
    } elseif ($password === '') {
        $err = 'Masukkan password.';
    } else {
        $stmt = $mysqli->prepare("SELECT id, nama, password FROM tbl_siswa WHERE nis = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $nis);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                if ($password === $row['password']) {
                    $_SESSION['siswa_id'] = $row['id'];
                    $_SESSION['siswa_name'] = $row['nama'];
                    // fetch jurusan and store in session to prefill aktivitas form
                    $stmtJ = $mysqli->prepare("SELECT jurusan FROM tbl_siswa WHERE id = ? LIMIT 1");
                    if ($stmtJ) {
                        $stmtJ->bind_param('i', $row['id']);
                        $stmtJ->execute();
                        $r = $stmtJ->get_result();
                        if ($rr = $r->fetch_assoc()) $_SESSION['siswa_jurusan'] = $rr['jurusan'];
                        $stmtJ->close();
                    }
                    header('Location: indexsiswa.php'); exit;
                } else {
                    $err = 'Password salah.';
                }
            } else {
                $err = 'NIS tidak ditemukan.';
            }
            $stmt->close();
        } else {
            $err = 'Gagal memeriksa database.';
        }
    }
}
?>
<div class="login-layout">
  <div class="login-side">
    <div class="card">
      <h2>Login Siswa</h2>
      <?php if ($err): ?><div class="error"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
      <form method="post" class="form-card">
    <div class="form-row">
      <label for="nis">NIS</label>
      <input id="nis" name="nis" placeholder="Masukkan NIS" required>
    </div>
    <div class="form-row">
      <label for="password">PASSWORD</label>
      <input id="password" name="password" placeholder="Masukkan Password" required>
    </div>
    <div class="form-actions">
      <a class="btn" href="index.php">Batal</a>
      <button class="btn" type="submit">Login</button>
    </div>
  </form>
    </div>
  <div class="login-spacer"></div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
