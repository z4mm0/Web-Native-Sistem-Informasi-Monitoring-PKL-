<head>
  <title>Dashboard Siswa PKL</title>  
  <style>
    body {
    margin: 0;
    padding: 0;
    font-family: "Poppins", sans-serif;
    background: #ffffff;
    color: #333;
}

/* ===== TOPBAR ===== */
.topbar {
    width: 100%;
    padding: 15px 25px;
    display: flex;
    align-items: center;
    background: #cc0000;  /* merah */
    color: white;
}

.brand {
    font-size: 22px;
    font-weight: bold;
}

/* ===== BUTTON ===== */
.btn {
    padding: 8px 16px;
    background: white;
    color: #cc0000;
    text-decoration: none;
    border-radius: 8px;
    border: 2px solid white;
    transition: 0.3s;
    font-weight: 500;
}

.btn:hover {
    background: #ffdddd;
    border-color: #ffffff;
    color: #990000;
}

/* ===== DASHBOARD TITLE ===== */
h2 {
    text-align: center;
    margin-top: 40px;
    font-size: 32px;
    font-weight: 700;
    color: #cc0000;
}

p {
    text-align: center;
    font-size: 17px;
    margin-bottom: 30px;
    color: #444;
}

/* ===== CARDS WRAPPER ===== */
.cards {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
    padding: 20px;
}

/* ===== CARD ITEM ===== */
.card {
    width: 220px;
    background: white;
    padding: 20px;
    border-radius: 18px;
    text-align: center;
    text-decoration: none;
    color: #cc0000;
    border: 2px solid #cc0000;
    transition: 0.3s;
    box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
}

.card img {
    width: 90px;
    margin-bottom: 10px;
}

.card:hover {
    transform: translateY(-8px);
    background: #ffeded;
    border-color: #a40000;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .cards {
        flex-direction: column;
        align-items: center;
    }
}
  </style>
</head>



<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php';
?>

<h2>Dashboard</h2>
<p>Selamat datang di portal pemantauan kinerja siswa PKL.</p>

<div class="cards">
  <a class="card" href="aktivitas.php">
    <img src="https://img.icons8.com/fluency/96/000000/student-center.png" alt="siswa">
    <div>Upload Aktivitas</div>
  </a>

  <a class="card" href="lihataktv.php">
    <img src="https://img.icons8.com/fluency/96/000000/test-passed.png" alt="aktivitas">
    <div>Histori Aktivitas</div>
  </a>

  
</div>

<?php
// Show history for logged-in siswa

include __DIR__ . '/footer.php'; ?>
