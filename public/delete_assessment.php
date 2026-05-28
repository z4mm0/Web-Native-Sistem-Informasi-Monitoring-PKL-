<?php
include __DIR__ . '/../db/connection.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id) {
    $mysqli->query("DELETE FROM tbl_penilaian WHERE id=".$id);
}
header('Location: assessments.php');
exit;
