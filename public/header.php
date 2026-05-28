<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="../css/style.css">
  <?php
  if (!empty($extra_css)) {
    if (is_array($extra_css)) {
      foreach ($extra_css as $css) {
        echo '<link rel="stylesheet" href="' . htmlspecialchars($css) . '">';
      }
    } else {
      echo '<link rel="stylesheet" href="' . htmlspecialchars($extra_css) . '">';
    }
  }
  ?>
  <title>PKL Monitor</title>
</head>
<body>
  <div class="topbar">
    <div class="brand">SMKTAG &nbsp; <small style="opacity:.9">PORTAL-PKL</small></div>
    <div style="margin-left:auto; display:flex; gap:8px; align-items:center">
      <?php if (isset($_SESSION['siswa_id'])): ?>
        <div style="color:#fff; margin-right:8px"><?php echo htmlspecialchars($_SESSION['siswa_jurusan'] ?? ''); ?></div>
        <a class="btn" href="aktivitas.php">Aktivitas</a>
        <a class="btn" href="logout_siswa.php">Logout (<?php echo htmlspecialchars($_SESSION['siswa_name'] ?? 'Siswa'); ?>)</a>
      <?php else: ?>
     
      <?php endif; ?>
    </div>
  </div>
  <div class="container">
