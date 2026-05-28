<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php';

$res = $mysqli->query("SELECT * FROM tbl_tempat_pkl ORDER BY id DESC");

?>
<h2>Tempat PKL</h2>
<p><a class="btn" href="add_place.php">Tambah Tempat</a> <a class="btn" href="index.php">Kembali</a></p>

<table>
  <thead>
    <tr><th>#</th><th>Nama</th><th>Alamat</th><th>Kontak</th><th>Aksi</th></tr>
  </thead>
  <tbody>
  <?php while($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo htmlspecialchars($row['nama']); ?></td>
      <td><?php echo htmlspecialchars($row['alamat']); ?></td>
      <td><?php echo htmlspecialchars($row['kontak']); ?></td>
      <td class="actions">
        <a href="edit_place.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a href="delete_place.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>

<?php include __DIR__ . '/footer.php'; ?>
