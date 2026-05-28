<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php';

$res = $mysqli->query("SELECT p.*, s.nama AS siswa, t.nama AS tempat FROM tbl_penilaian p LEFT JOIN tbl_siswa s ON p.siswa_id=s.id LEFT JOIN tbl_tempat_pkl t ON p.tempat_id=t.id ORDER BY p.id DESC");

?>
<h2>Penilaian</h2>
<p><a class="btn" href="add_assessment.php">Tambah Penilaian</a> <a class="btn" href="index.php">Kembali</a></p>

<table>
  <thead>
    <tr><th>#</th><th>Siswa</th><th>Tempat</th><th>Kehadiran</th><th>Sikap</th><th>Keterampilan</th><th>Catatan</th><th>Aksi</th></tr>
  </thead>
  <tbody>
  <?php while($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['siswa']; ?></td>
      <td><?php echo $row['tempat']; ?></td>
      <td><?php echo $row['nilai_kehadiran']; ?></td>
      <td><?php echo $row['nilai_sikap']; ?></td>
      <td><?php echo $row['nilai_keterampilan']; ?></td>
      <td><?php echo $row['catatan']; ?></td>
      <td class="actions">
        <a href="edit_assessment.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a href="delete_assessment.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>

<?php include __DIR__ . '/footer.php'; ?>
