<?php
session_start();
include __DIR__ . '/../db/connection.php';
require __DIR__ . '/../lib/fpdf.php';

// Cek login siswa
if (!isset($_SESSION['siswa_id'])) {
    header("Location: login_siswa.php");
    exit;
}

$siswa_id = $_SESSION['siswa_id'];

// Ambil data siswa
$student = $mysqli->prepare("SELECT nama FROM tbl_siswa WHERE id = ?");
$student->bind_param("i", $siswa_id);
$student->execute();
$siswa = $student->get_result()->fetch_assoc();

// Ambil histori aktivitas
$stmt = $mysqli->prepare("
    SELECT tanggal, uraian, foto
    FROM tbl_aktivitas
    WHERE siswa_id = ?
    ORDER BY tanggal DESC
");
$stmt->bind_param("i", $siswa_id);
$stmt->execute();
$result = $stmt->get_result();

// ---------------- PDF GENERATOR ----------------
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Helvetica','B',16);

// Judul
$pdf->Cell(0, 10, "Histori Aktivitas Siswa", 0, 1, 'C');

$pdf->SetFont('Helvetica','',12);
$pdf->Cell(0, 8, "Nama: " . $siswa['nama'], 0, 1);
$pdf->Ln(4);

// Header tabel
$pdf->SetFont('Helvetica','B',12);
$pdf->Cell(30, 10, "Tanggal", 1);
$pdf->Cell(100, 10, "Uraian Aktivitas", 1);
$pdf->Cell(40, 10, "Foto", 1);
$pdf->Ln();

$pdf->SetFont('Helvetica','',11);

// Tabel isi
while ($row = $result->fetch_assoc()) {
    $startY = $pdf->GetY();

    // Kolom tanggal
    $pdf->Cell(30, 10, $row['tanggal'], 1);

    // Kolom uraian, multi-line
    $y = $pdf->GetY();
    $x = $pdf->GetX();
    $pdf->MultiCell(100, 10, $row['uraian'], 1);

    // Hitung tinggi yang dibutuhkan untuk baris ini
    $currentY = $pdf->GetY();
    $rowHeight = $currentY - $startY;

    // Kembali ke posisi awal untuk kolom foto
    $pdf->SetXY($x + 100, $startY);

    // Kolom foto
    if ($row['foto'] && file_exists(__DIR__ . '/../uploads/' . $row['foto'])) {
        // Jika ada foto, tampilkan gambar
        $imagePath = __DIR__ . '/../uploads/' . $row['foto'];
        // Dapatkan dimensi gambar
        $size = getimagesize($imagePath);
        if ($size) {
            $imgWidth = 35; // Lebar maksimal dalam PDF
            $imgHeight = ($size[1] * $imgWidth) / $size[0]; // Hitung tinggi proporsional

            // Jika tinggi gambar melebihi tinggi baris, sesuaikan
            if ($imgHeight > $rowHeight) {
                $imgHeight = $rowHeight - 2; // Kurangi margin
                $imgWidth = ($size[0] * $imgHeight) / $size[1];
            }

            $pdf->Image($imagePath, $pdf->GetX() + 2, $pdf->GetY() + 1, $imgWidth, $imgHeight);
        }
    }
    $pdf->Cell(40, $rowHeight, '', 1);

    // Pindah ke baris berikutnya
    $pdf->Ln($rowHeight);
}

$pdf->Output("I", "Histori_Aktivitas.pdf");
exit;
?>
