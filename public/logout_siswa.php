<?php
include __DIR__ . '/header.php';
// destroy session for siswa
if (session_status() == PHP_SESSION_NONE) session_start();
unset($_SESSION['siswa_id']);
unset($_SESSION['siswa_name']);
session_destroy();
header('Location: login_siswa.php'); exit;
?>