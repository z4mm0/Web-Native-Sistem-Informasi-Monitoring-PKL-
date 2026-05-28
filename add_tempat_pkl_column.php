<?php
include 'db/connection.php';

echo "Adding tempat_pkl column to tbl_aktivitas...\n";

$query = "ALTER TABLE tbl_aktivitas ADD COLUMN tempat_pkl VARCHAR(200) DEFAULT NULL";

if ($mysqli->query($query)) {
    echo "Column added successfully!\n";
} else {
    echo "Error: " . $mysqli->error . "\n";
}

$mysqli->close();
?>
