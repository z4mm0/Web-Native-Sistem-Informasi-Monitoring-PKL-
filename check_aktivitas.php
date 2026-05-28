<?php
include 'db/connection.php';

$result = $mysqli->query("SELECT id, foto, foto_thumb FROM tbl_aktivitas ORDER BY id DESC LIMIT 5");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . " - Foto: " . $row['foto'] . " - Thumb: " . $row['foto_thumb'] . "\n";
    }
} else {
    echo "Error: " . $mysqli->error;
}

$mysqli->close();
?>
