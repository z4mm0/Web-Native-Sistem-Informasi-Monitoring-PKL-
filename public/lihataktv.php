<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php';

if (empty($_SESSION['siswa_id'])) {
    header("Location: login_siswa.php");
    exit;
}

$siswa_id = $_SESSION['siswa_id'];
$stmt = $mysqli->prepare("
    SELECT tanggal, uraian, foto, foto_thumb, created_at, tempat_pkl
    FROM tbl_aktivitas
    WHERE siswa_id = ?
    ORDER BY tanggal DESC
");
$stmt->bind_param("i", $siswa_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<h2>Histori Aktivitas</h2>

<table class="table">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Aktivitas</th>
            <th>Tempat PKL</th>
            <th>Foto</th>
            <th>Dibuat</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($a = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($a['tanggal']); ?></td>
            <td><?= nl2br(htmlspecialchars($a['uraian'])); ?></td>
            <td><?= htmlspecialchars($a['tempat_pkl']); ?></td>
            <td>
                <?php
                $thumb = $a['foto_thumb'] ?: $a['foto'];
                if ($thumb): ?>
                    <img src="../<?= htmlspecialchars($thumb); ?>" width="80"><br>
                    <?php if ($a['foto'] && file_exists(__DIR__ . '/../' . $a['foto'])): ?>
                        <a href="../<?= htmlspecialchars($a['foto']); ?>" download>Download</a>
                    <?php endif; ?>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($a['created_at']); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<div>
    <p style="margin-top:12px"><a class="btn" href="indexsiswa.php">Kembali ke Dashboard</a></p>
    <a href="export.php" class="btn" style="margin-bottom:15px;">
    Export ke PDF
</a>

</div>
<?php include __DIR__ . '/footer.php'; ?>
