<?php
include __DIR__ . '/../db/connection.php';
// load page-specific stylesheet and JS
$extra_css = '../css/login-aktivitas.css';
$extra_js = '../js/aktivitas.js';
include __DIR__ . '/header.php';

// create uploads dir if not exists
$uploadDir = __DIR__ . '/../uploads';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$errors = [];
$success = false;

// fetch student's jurusan from session

// require siswa session
if (empty($_SESSION['siswa_id'])) {
  header('Location: login_siswa.php'); exit;
}

$siswa_id = intval($_SESSION['siswa_id']);
$siswa_name = $_SESSION['siswa_name'] ?? '';
              




// get jurusan and tempat_pkl for logged-in siswa (prefer session value)
$jurusan = $_SESSION['siswa_jurusan'] ?? '';
$tempat_pkl = $_SESSION['siswa_tempat_pkl'] ?? '';
  if (!$jurusan || !$tempat_pkl) {
    $stmtJ = $mysqli->prepare("SELECT j.nama AS jurusan_name, tp.nama AS tempat_pkl_name FROM tbl_siswa s LEFT JOIN jurusan j ON s.jurusan_id = j.id LEFT JOIN tbl_tempat_pkl tp ON s.tempat_pkl_id = tp.id WHERE s.id = ? LIMIT 1");
    if ($stmtJ) {
      $stmtJ->bind_param('i', $siswa_id);
      $stmtJ->execute();
      $rj = $stmtJ->get_result();
      if ($rrow = $rj->fetch_assoc()) {
        $jurusan = $rrow['jurusan_name'];
        $tempat_pkl = $rrow['tempat_pkl_name'] ?? '';
        $_SESSION['siswa_jurusan'] = $jurusan;
        $_SESSION['siswa_tempat_pkl'] = $tempat_pkl;
      }
      $stmtJ->close();
    }
  }
  


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siswa_id = $siswa_id; // from session
    $tanggal = isset($_POST['tanggal']) ? $_POST['tanggal'] : '';
    $jurusan = $jurusan; // use jurusan from session/student record
    $tempat_pkl = $tempat_pkl; // from session/student record
    $uraian = isset($_POST['uraian']) ? trim($_POST['uraian']) : '';

    if (!$siswa_id) $errors[] = 'Sesi siswa tidak ditemukan. Silakan login.';
    if (!$tanggal) $errors[] = 'Masukkan tanggal.';
    if (!$uraian) $errors[] = 'Uraian pekerjaan harus diisi.';}

    $fotoPath = null;
    $fotoThumb = null;
    if (!empty($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['foto'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Terjadi kesalahan saat mengunggah foto.';
        } else {
        // file size limit: 3 MB
        $maxSize = 3 * 1024 * 1024;
        if ($f['size'] > $maxSize) {
          $errors[] = 'Ukuran file terlalu besar. Maksimal 3 MB.';
        } else {
            $allowed = ['image/jpeg','image/png','image/gif'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $f['tmp_name']);
            finfo_close($finfo);
            if (!in_array($mime, $allowed)) {
                $errors[] = 'Tipe file tidak didukung. Gunakan JPG/PNG/GIF.';
            } else {
                $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
                $name = 'aktivitas_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                $target = $uploadDir . '/' . $name;
                if (move_uploaded_file($f['tmp_name'], $target)) {
                    $fotoPath = 'uploads/' . $name; // relative to project root/public

            // create thumbnail (600x400) using GD
            $thumbDir = $uploadDir . '/thumbs';
            if (!is_dir($thumbDir)) mkdir($thumbDir, 0755, true);
            $thumbName = 'thumb_' . $name;
            $thumbPath = $thumbDir . '/' . $thumbName;

            // create image resource from original (only if GD is available)
            if (extension_loaded('gd') && function_exists('imagecreatetruecolor')) {
              try {
                $imgInfo = getimagesize($target);
                if ($imgInfo !== false) {
                  $width = $imgInfo[0];
                  $height = $imgInfo[1];
                  $mimeType = $imgInfo['mime'];

                  switch ($mimeType) {
                    case 'image/jpeg': $srcImg = imagecreatefromjpeg($target); break;
                    case 'image/png':  $srcImg = imagecreatefrompng($target); break;
                    case 'image/gif':  $srcImg = imagecreatefromgif($target); break;
                    default: $srcImg = null; break;
                  }

                  if ($srcImg) {
                    $thumbW = 600; $thumbH = 400;
                    // maintain aspect ratio
                    $srcRatio = $width / $height;
                    $thumbRatio = $thumbW / $thumbH;
                    if ($srcRatio > $thumbRatio) {
                      $newH = $thumbH;
                      $newW = (int)($thumbH * $srcRatio);
                    } else {
                      $newW = $thumbW;
                      $newH = (int)($thumbW / $srcRatio);
                    }
                    $tmpImg = imagecreatetruecolor($thumbW, $thumbH);
                    // fill white background for PNG/GIF transparency
                    $white = imagecolorallocate($tmpImg, 255,255,255);
                    imagefill($tmpImg,0,0,$white);
                    // resample and center crop
                    $resized = imagecreatetruecolor($newW, $newH);
                    imagecopyresampled($resized, $srcImg, 0,0,0,0, $newW, $newH, $width, $height);
                    // copy centered
                    $dstX = (int)(($thumbW - $newW) / 2);
                    $dstY = (int)(($thumbH - $newH) / 2);
                    imagecopy($tmpImg, $resized, $dstX, $dstY, 0,0, $newW, $newH);

                    // save thumbnail depending on type
                    switch ($mimeType) {
                      case 'image/jpeg': imagejpeg($tmpImg, $thumbPath, 85); break;
                      case 'image/png':  imagepng($tmpImg, $thumbPath); break;
                      case 'image/gif':  imagegif($tmpImg, $thumbPath); break;
                    }
                    imagedestroy($srcImg);
                    imagedestroy($resized);
                    imagedestroy($tmpImg);
                    $fotoThumb = 'uploads/thumbs/' . $thumbName;
                  }
                }
              } catch (Exception $e) {
                // thumbnail creation failed but don't block upload
                error_log('Thumbnail error: ' . $e->getMessage());
              }
            } else {
              // GD not available: log and continue without thumbnail
              error_log('GD extension not available: skipping thumbnail creation.');
              // don't show technical info to end-users; silently continue without thumbnail
            }
                } else {
                    $errors[] = 'Gagal memindahkan file upload.';
                }
            }
        }
    }

    if (empty($errors)) {
      // include foto_thumb column (may be null)
      $stmt = $mysqli->prepare("INSERT INTO tbl_aktivitas (siswa_id, tanggal, jurusan, tempat_pkl, uraian, foto, foto_thumb) VALUES (?, ?, ?, ?, ?, ?, ?)");
      if ($stmt) {
            // bind foto and foto_thumb (use null when not available)
            if ($fotoThumb) {
              $stmt->bind_param('issssss', $siswa_id, $tanggal, $jurusan, $tempat_pkl, $uraian, $fotoPath, $fotoThumb);
            } else {
              $nullThumb = null;
              $stmt->bind_param('issssss', $siswa_id, $tanggal, $jurusan, $tempat_pkl, $uraian, $fotoPath, $nullThumb);
            }
        $stmt->execute();
        $stmt->close();
        $success = true;
      } else {
        $errors[] = 'Gagal menyimpan ke database.';
      }
    }
}
?>

<div class="card aktivitas-card">

  <div class="aktivitas-title">AKTIVITAS - <?ph
  p echo htmlspecialchars($siswa_name); ?></div>

  <?php if ($success): ?>
    <p style="color:green; text-align:center;">✔ Aktivitas berhasil disimpan.</p>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div style="color:#b71c1c; margin-bottom:12px;">
      <?php foreach($errors as $e) echo '<div>⚠ ' . htmlspecialchars($e) . '</div>'; ?>
    </div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="form-card">

    <!-- TANGGAL -->
    <div class="form-row">
      <label for="tanggal">TANGGAL*</label>
      <input id="tanggal" name="tanggal" type="date" 
      value="<?php echo isset($_POST['tanggal']) ? htmlspecialchars($_POST['tanggal']) : ''; ?>">
    </div>

    <!-- JURUSAN -->
    <div class="form-row">
      <label for="jurusan">JURUSAN</label>
      <input type="text" id="jurusan" value="<?php echo htmlspecialchars($jurusan); ?>" disabled>
      <input type="hidden" name="jurusan" value="<?php echo htmlspecialchars($jurusan); ?>">
    </div>

     <!-- TEMPAT_PKL -->
    <div class="form-row">
      <label for="tempat_pkl">TEMPAT PKL</label>
      <input type="text" id="tempat_pkl" value="<?php echo htmlspecialchars($tempat_pkl); ?>" disabled>
      <input type="hidden" name="tempat_pkl" value="<?php echo htmlspecialchars($tempat_pkl); ?>">
    </div>

    <!-- URAIAN -->
    <div class="form-row">
      <label for="uraian">URAIAN SINGKAT PEKERJAAN YANG DILAKUKAN*</label>
      <textarea id="uraian" name="uraian" placeholder="Ringkasan kegiatan"><?php 
      echo isset($_POST['uraian']) ? htmlspecialchars($_POST['uraian']) : ''; ?></textarea>
    </div>

    <!-- FILE UPLOAD -->
    <div class="form-row">
      <label>DOKUMENTASI KEGIATAN*</label>
      <div class="file-area">
        <input type="file" name="foto" accept="image/*">
      </div>
    </div>

    <!-- BUTTON -->
    <div class="btn-row">
      <a href="indexsiswa.php" class="btn btn-grey">Batal</a>
      <button class="btn btn-red" type="submit">Selesai</button>
    </div>

  </form>
</div>
</div>
<?php include __DIR__ . '/footer.php'; ?>       