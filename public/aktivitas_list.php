<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php';

// fetch latest 10 activities
$q = "SELECT a.id, a.tanggal, a.uraian, a.foto, a.foto_thumb, a.tempat_pkl, s.nama AS siswa_nama, j.nama AS jurusan_nama
      FROM tbl_aktivitas a
      LEFT JOIN tbl_siswa s ON a.siswa_id = s.id
      LEFT JOIN jurusan j ON s.jurusan_id = j.id
      ORDER BY a.created_at DESC
      LIMIT 10";
$res = $mysqli ->query($q);

?>
<div class="panel">
  <h2>Semua Aktivitas</h2>
  <p>Menampilkan 10 aktivitas terbaru.</p>

  <?php if ($res && $res->num_rows > 0): ?>
    <table class="table">
      <thead>
        <tr>
          <th>Siswa</th>
          <th>Jurusan</th>
          <th>Tempat PKL</th>
          <th>Tanggal</th>
          <th>Aktivitas</th>
          <th>Foto</th>
        </tr>
      </thead>
      <tbody>
        <?php while($r = $res->fetch_assoc()):
          $thumb = $r['foto_thumb'] ?: $r['foto'];
          $thumbPath = $thumb ? '../' . $thumb : null;
          $thumbUrl = ($thumbPath && file_exists($thumbPath)) ? htmlspecialchars($thumbPath) : ($r['foto'] ? '../' . htmlspecialchars($r['foto']) : 'assets/placeholder-aktivitas.svg');
        ?>
        <tr>
          <td><?php echo htmlspecialchars($r['siswa_nama'] ?? '-'); ?></td>
          <td><?php echo htmlspecialchars($r['jurusan_nama'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($r['tempat_pkl'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($r['tanggal']); ?></td>
          <td><?php echo nl2br(htmlspecialchars($r['uraian'])); ?></td>
          <td>
            <?php if ($thumb): ?>
              <img src="<?php echo $thumbUrl; ?>" width="80" style="object-fit:cover;border-radius:4px">
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

  <?php else: ?>
    <p class="muted">Belum ada aktivitas.</p>
  <?php endif; ?>

  <p style="margin-top:12px"><a class="btn" href="index.php">Kembali ke Dashboard</a></p>
</div>

<?php include __DIR__ . '/footer.php'; ?>
