<?php
session_start();
include "config/koneksi.php";

// Pastikan request via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['nisn'])) {
    header('location: index.php');
    exit();
}

// Validasi: NISN hanya boleh berisi angka dan strip kosong
$nisn = trim($_POST['nisn']);
if (!ctype_digit($nisn)) {
    header('location: index.php');
    exit();
}

// Cek data di database menggunakan Prepared Statement (aman dari SQL Injection)
$stmt = mysqli_prepare($koneksi, "SELECT id FROM siswa WHERE nisn = ?");
mysqli_stmt_bind_param($stmt, "s", $nisn);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
$jumlah = mysqli_stmt_num_rows($stmt);
mysqli_stmt_close($stmt);

if ($jumlah > 0) {
    $_SESSION['nisn'] = $nisn;
    header('location: portal.php');
    exit();
} else {
    header('location: index.php');
    exit();
}
