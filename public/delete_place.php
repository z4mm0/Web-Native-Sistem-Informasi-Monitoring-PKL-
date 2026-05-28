<?php
include __DIR__ . '/../db/connection.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id) {
    $mysqli->query("DELETE FROM tbl_tempat_pkl WHERE id=".$id);
}
header('Location: places.php');
exit;
