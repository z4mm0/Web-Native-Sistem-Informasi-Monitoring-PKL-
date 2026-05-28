<?php
include __DIR__ . '/db/connection.php';

// Add password column to tbl_siswa if it doesn't exist
$query = "ALTER TABLE tbl_siswa ADD COLUMN IF NOT EXISTS `password` VARCHAR(255) NOT NULL AFTER `kelas`";
if ($mysqli->query($query)) {
    echo "Kolom password berhasil ditambahkan ke tbl_siswa.\n";
} else {
    echo "Error menambahkan kolom password: " . $mysqli->error . "\n";
}

// Update existing records with a default plain text password if password is empty
$defaultPassword = 'password123';
$updateQuery = "UPDATE tbl_siswa SET password = ? WHERE password = '' OR password IS NULL";
$stmt = $mysqli->prepare($updateQuery);
if ($stmt) {
    $stmt->bind_param('s', $defaultPassword);
    if ($stmt->execute()) {
        echo "Password default berhasil diatur untuk siswa yang belum memiliki password.\n";
    } else {
        echo "Error mengatur password default: " . $stmt->error . "\n";
    }
    $stmt->close();
} else {
    echo "Error preparing update statement: " . $mysqli->error . "\n";
}

$mysqli->close();
?>
