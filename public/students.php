<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php';

$res = $mysqli->query("SELECT s.*, j.nama AS jurusan_nama, tp.nama AS tempat_pkl_nama FROM tbl_siswa s LEFT JOIN jurusan j ON s.jurusan_id = j.id LEFT JOIN tbl_tempat_pkl tp ON s.tempat_pkl_id = tp.id ORDER BY s.id DESC");


?>
<h2>Data Siswa</h2>
<p><a class="btn" href="add_student.php">Tambah Siswa</a> <a class="btn" href="index.php">Kembali</a></p>

<table>
  <thead>
    <tr><th>#</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Jurusan</th><th>Tempat PKL</th><th>JK</th><th>Password</th><th>Aksi</th></tr>
  </thead>
  <tbody>
  <?php while($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['nis']; ?></td>
      <td><?php echo $row['nama']; ?></td>
      <td><?php echo $row['kelas']; ?></td>
      <td><?php echo htmlspecialchars($row['jurusan_nama'] ?? ''); ?></td>
      <td><?php echo htmlspecialchars($row['tempat_pkl_nama'] ?? ''); ?></td>
      <td><?php echo $row['jenis_kelamin']; ?></td>
      <td><?php echo $row['password']; ?></td>
      <td class="actions">
        <a href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a href="delete_student.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>

<?php include __DIR__ . '/footer.php'; ?>
