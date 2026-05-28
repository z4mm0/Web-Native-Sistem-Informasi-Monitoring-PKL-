<?php
include 'db/connection.php';

echo "Checking tbl_siswa table structure:\n";
$result = $mysqli->query('DESCRIBE tbl_siswa');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . ' - ' . $row['Type'] . "\n";
    }
} else {
    echo 'Error: ' . $mysqli->error . "\n";
}

echo "\nChecking if tempat_pkl_id column exists:\n";
$result = $mysqli->query("SHOW COLUMNS FROM tbl_siswa LIKE 'tempat_pkl_id'");
if ($result && $result->num_rows > 0) {
    echo "tempat_pkl_id column exists!\n";
} else {
    echo "tempat_pkl_id column does NOT exist!\n";
}

$mysqli->close();
?>
