<?php
// 1. Jalankan session & output buffering di baris paling atas
session_start();
ob_start();

include "config/koneksi.php";

// 2. CEK SESI LOGIN SISWA
if (empty($_SESSION['nisn'])) {
    header('location:index.php');
    exit();
}

define('Home', TRUE);

// 3. AMBIL DATA PROFIL SEKOLAH
$query_profil = mysqli_query($koneksi, "SELECT * FROM profil_sekolah LIMIT 1");
$data_sekolah = mysqli_fetch_array($query_profil);

$judul_web = isset($data_sekolah['judul_web']) ? $data_sekolah['judul_web'] : "Kelulusan";
$logo_sekolah = (isset($data_sekolah['gambar']) && !empty($data_sekolah['gambar'])) ? $data_sekolah['gambar'] : "tutwuri.png";

// 4. AMBIL DATA SISWA YANG SEDANG LOGIN
$nisn_siswa = mysqli_real_escape_string($koneksi, $_SESSION['nisn']);
$query_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nisn='$nisn_siswa'");
$data_siswa = mysqli_fetch_array($query_siswa);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | <?= $judul_web; ?></title>
    <link class="rounded" rel="icon" href="assets/img/<?= $logo_sekolah ?>" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-custom {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
        }

        .navbar-brand img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .btn-logout {
            color: #64748b;
            font-weight: 500;
            transition: all 0.2s ease;
            border-radius: 8px;
        }

        .btn-logout:hover {
            color: #ef4444;
            background: #fef2f2;
        }

        .welcome-card {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.2);
            position: relative;
            overflow: hidden;
        }

        .welcome-card::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }

        .action-box {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .btn-action-main {
            background: #10b981;
            color: #ffffff;
            font-weight: 600;
            padding: 1rem 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-action-main:hover {
            background: #059669;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
        }

        .btn-announcement {
            font-weight: 500;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        /* Styling Box Informasi Sekolah Modern */
        .info-school-box {
            background: #fffbeb;
            border: 1px solid #fef3c7;
            border-radius: 12px;
            color: #78350f;
            margin-top: 1.5rem;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-3" href="portal.php">
                <img src="assets/img/<?= $logo_sekolah ?>" alt="Logo Sekolah">
                <div>
                    <span class="fw-bold d-block text-dark lh-sm" style="font-size: 16px;"><?= htmlspecialchars($judul_web) ?></span>
                    <small class="text-muted" style="font-size: 12px;">Sistem Kelulusan Siswa</small>
                </div>
            </a>
            <div class="d-flex align-items-center">
                <a href="logout.php" class="btn btn-logout px-3 py-2">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>Keluar
                </a>
            </div>
        </div>
    </nav>

    <div class="container my-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                
                <div class="welcome-card mb-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <span class="badge bg-white bg-opacity-20 text-white mb-3 px-3 py-2 rounded-pill">Selamat Datang</span>
                            <h1 class="fw-bold mb-2">Hai, <?= htmlspecialchars($data_siswa['nama_siswa']) ?>!</h1>
                            <p class="lead mb-0 opacity-75" style="font-size: 16px;">
                                Silakan periksa status kelulusan Anda serta pengumuman resmi dari pihak sekolah melalui tombol di bawah ini.
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end text-center d-none d-md-block">
                            <i class="fa-solid fa-graduation-cap opacity-25" style="font-size: 120px;"></i>
                        </div>
                    </div>
                </div>

                <div class="action-box p-4 p-md-5 text-center">
                    <h4 class="fw-bold mb-3">Gerbang Status Kelulusan</h4>
                    <p class="text-muted mx-auto mb-4" style="max-width: 550px;">
                        "Teruslah belajar, berkarya, dan jadilah pribadi penebar manfaat di manapun kamu berada."
                    </p>

                    <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-3">
                        <a href="final.php?nis=<?= urlencode($_SESSION['nisn']) ?>" class="btn-action-main">
                            <i class="fa-solid fa-envelope-open-text fs-5"></i> Lihat Pengumuman Lulus
                        </a>

                        <?php
                        $query_pengumuman = mysqli_query($koneksi, "SELECT * FROM pengumuman LIMIT 1");
                        $data_pengumuman = mysqli_fetch_array($query_pengumuman);
                        
                        if ($data_pengumuman && !empty($data_pengumuman['judul'])) {
                            // JIKA SEDANG DIBUKA, TOMBOL DIARAHKAN BERSIH KE portal.php (MENGHILANGKAN PARAMETER URL)
                            if (isset($_GET['info']) && $_GET['info'] == 'buka') {
                        ?>
                                <a href="portal.php" class="btn btn-danger btn-announcement shadow-sm">
                                    <i class="fa-solid fa-circle-xmark"></i> Tutup Informasi
                                </a>
                        <?php } else { ?>
                                <a href="portal.php?info=buka" class="btn btn-outline-danger btn-announcement">
                                    <i class="fa-solid fa-bullhorn"></i> Informasi Sekolah
                                </a>
                        <?php 
                            }
                        } 
                        ?>
                    </div>

                    <?php if (isset($_GET['info']) && $_GET['info'] == 'buka' && !empty($data_pengumuman['judul'])) { ?>
                        <div class="info-school-box p-4 text-start border shadow-sm">
                            <h5 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-bullhorn text-danger"></i> <?= htmlspecialchars($data_pengumuman['judul']) ?>
                            </h5>
                            <hr class="my-3" style="border-color: #fcd34d;">
                        <div style="line-height: 1.8; color: #4b5563; font-size: 15px;">
                                <?= $data_pengumuman['isi'] ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>

            </div>
        </div>
    </div>

    <footer class="text-center py-4 bg-white border-top mt-auto">
        <p class="m-0 text-muted small">&copy; <?= date('Y') ?> <?= htmlspecialchars($judul_web) ?>. All Rights Reserved.</p>
    </footer>

</body>

</html>