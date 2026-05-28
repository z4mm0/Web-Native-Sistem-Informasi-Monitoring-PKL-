<?php
include __DIR__ . '/../db/connection.php';
include __DIR__ . '/header.php'; ?>
<head>
 
<h2>Dashboard</h2>
<p>Selamat datang di portal pemantauan kinerja siswa PKL.</p>
<style>
  .dashboard-menu {
    display: flex;
    justify-content: center;
    gap: 25px; 
    flex-wrap: wrap; /* biar tetap rapi kalau layar kecil */
    margin-top: 30px;
}

.card {
    width: 150px;
    background: white;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: 0.3s;
    cursor: pointer;
}

.card:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}

.card img {
    width: 70px;
    height: 70px;
    margin-bottom: 10px;
}

.card div {
    font-size: 18px;
    font-weight: bold;
}
</style>
</head>

<div class="dashboard-menu">

    <a class="card" href="students.php">
        <img src="https://img.icons8.com/fluency/96/student-male.png" alt="siswa">
        <div>Siswa</div>
    </a>

    <a class="card" href="places.php">
        <img src="https://img.icons8.com/fluency/96/company.png" alt="tempat">
        <div>Tempat PKL</div>
    </a>

    <a class="card" href="aktivitas_list.php">
        <img src="https://img.icons8.com/fluency/96/task.png" alt="aktivitas">
        <div>Aktivitas</div>
    </a>

    <a class="card" href="assessments.php">
        <img src="https://img.icons8.com/fluency/96/feedback.png" alt="penilaian">
        <div>Penilaian</div>
    </a>

</div>


<?php include __DIR__ . '/footer.php'; ?>