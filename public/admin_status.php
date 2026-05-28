<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php';

// Minimal admin status page
$gd = extension_loaded('gd') ? 'enabled' : 'missing';
$php = phpversion();
$uploadDir = __DIR__ . '/../uploads';
$uploadsWritable = is_writable($uploadDir) ? 'writable' : 'not writable';

?>
<div class="panel">
  <h2>Admin Status</h2>
  <ul>
    <li><strong>PHP version:</strong> <?php echo htmlspecialchars($php); ?></li>
    <li><strong>GD extension:</strong> <?php echo htmlspecialchars($gd); ?></li>
    <li><strong>Uploads folder (<?php echo htmlspecialchars($uploadDir); ?>):</strong> <?php echo htmlspecialchars($uploadsWritable); ?></li>
  </ul>
  <p>If GD is missing, enable it in your php.ini (uncomment <code>extension=gd</code> or <code>extension=php_gd2.dll</code>), then restart Apache.</p>
  <p><a class="btn" href="index.php">Back</a></p>
</div>

<?php include __DIR__ . '/footer.php'; ?>
