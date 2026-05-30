<?php
session_start();
ob_start();

// 1. CEK SESI LOGIN SISWA
if (empty($_SESSION['nisn'])) {
    header('location:index.php');
    exit();
}

include "config/koneksi.php";

// 2. AMBIL DATA PROFIL SEKOLAH
$kuery_profil = mysqli_query($koneksi, "SELECT * FROM profil_sekolah LIMIT 1");
$title = mysqli_fetch_array($kuery_profil);

$judul_web = isset($title['judul_web']) ? $title['judul_web'] : "Kelulusan";
$logo_sekolah = (isset($title['gambar']) && !empty($title['gambar'])) ? $title['gambar'] : "dki.png";

// 3. SECURE PARAMETER & UPDATE STATUS BACA (Siswa sudah melihat pengumuman)
$nisn_siswa = mysqli_real_escape_string($koneksi, $_SESSION['nisn']);
mysqli_query($koneksi, "UPDATE siswa SET status='1' WHERE nisn='$nisn_siswa'");

// 4. AMBIL DATA SISWA
$kuery_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nisn='$nisn_siswa'");
$data = mysqli_fetch_array($kuery_siswa);

// 5. ATUR JALUR DAN NAMA FILE SKL BERDASARKAN NISN SISWA
$nama_file_skl = $data['nisn'] . ".pdf";
$jalur_file_skl = "assets/skl/" . $nama_file_skl;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Kelulusan | <?= htmlspecialchars($judul_web) ?></title>
    <link class="rounded" rel="icon" href="assets/img/dki.png" type="image/x-icon">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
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
            border-radius: 8px;
            transition: all 0.2s;
        }
        .btn-logout:hover {
            color: #ef4444;
            background: #fef2f2;
        }

        .result-card {
            background: #ffffff;
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .result-header {
            padding: 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px dashed #e2e8f0;
        }

        .status-box {
            border-radius: 16px;
            padding: 2.5rem 1.5rem;
            margin: 2rem 0;
            text-align: center;
        }

        /* Kondisi Lulus */
        .status-lulus {
            background: #ecfdf5;
            border: 2px solid #a7f3d0;
            color: #065f46;
        }
        .status-lulus .status-title {
            font-size: 3rem;
            font-weight: 800;
            letter-spacing: 2px;
            color: #047857;
            margin-bottom: 0.5rem;
        }

        /* Kondisi Tidak Lulus */
        .status-gagal {
            background: #fff1f2;
            border: 2px solid #fecdd3;
            color: #9f1239;
        }
        .status-gagal .status-title {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: 1px;
            color: #be123c;
            margin-bottom: 0.5rem;
        }

        .student-details th {
            color: #64748b;
            font-weight: 500;
            width: 35%;
        }
        .student-details td {
            font-weight: 600;
            color: #0f172a;
        }

        .btn-back {
            background: #ffffff;
            color: #4f46e5;
            border: 1px solid #e2e8f0;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            transition: all 0.2s;
        }
        .btn-back:hover {
            background: #f8fafc;
            color: #3730a3;
            border-color: #cbd5e1;
        }

        /* Tombol SKL Baru */
        .btn-skl {
            background: #4f46e5;
            color: #ffffff;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }
        .btn-skl:hover {
            background: #3730a3;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.3);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-3" href="portal.php">
                <img src="assets/img/dki.png" alt="Logo Sekolah">
                <div>
                    <span class="fw-bold d-block text-dark lh-sm" style="font-size: 16px;"><?= htmlspecialchars($judul_web) ?></span>
                    <small class="text-muted" style="font-size: 12px;">Surat Keputusan Kelulusan</small>
                </div>
            </a>
            <a href="logout.php" class="btn btn-logout px-3 py-2">
                <i class="fa-solid fa-right-from-bracket me-2"></i>Keluar
            </a>
        </div>
    </nav>

    <div class="container my-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                
                <div class="card result-card">
                    <div class="result-header bg-light">
                        <img src="assets/img/dki.png" alt="Logo" class="mb-3" style="height: 60px; width: auto;">
                        <h5 class="fw-bold text-secondary m-0 mb-1" style="letter-spacing: 1px;">SURAT KEPUTUSAN RESMI</h5>
                        <h4 class="fw-extrabold text-dark m-0">PENGUMUMAN KELULUSAN TAHUN <?= date('Y') ?></h4>
                    </div>

                    <div class="card-body p-4 p-sm-5">
                        <div class="table-responsive mb-4">
                            <table class="table table-sm table-borderless student-details align-middle m-0">
                                <tr>
                                    <th><i class="fa-solid fa-id-card me-2"></i> Nomor NISN</th>
                                    <td>: &nbsp;<span class="font-monospace text-secondary"><?= htmlspecialchars($data['nisn']) ?></span></td>
                                </tr>
                                <tr>
                                    <th><i class="fa-solid fa-user me-2"></i> Nama Lengkap</th>
                                    <td>: &nbsp;<span class="text-uppercase"><?= htmlspecialchars($data['nama_siswa']) ?></span></td>
                                </tr>
                                <tr>
                                    <th><i class="fa-solid fa-school me-2"></i> Kelas / Ruang</th>
                                    <td>: &nbsp;<span><?= htmlspecialchars($data['kelas']) ?></span></td>
                                </tr>
                            </table>
                        </div>

                        <p class="text-center text-muted small m-0">Berdasarkan hasil rapat pleno dewan guru, siswa tersebut di atas dinyatakan:</p>

                        <?php if ($data['keterangan'] == 0) { ?>
                            <div class="status-box status-gagal">
                                <div class="status-title">TIDAK LULUS</div>
                                <p class="m-0 fw-medium">"Perjuanganmu tidak selesai di sini. Tetap semangat, jangan menyerah, dan jadikan ini sebagai awal langkah baru yang lebih kuat!"</p>
                            </div>
                        <?php } else { ?>
                            <div class="status-box status-lulus">
                                <i class="fa-solid fa-circle-check fs-1 text-success mb-2"></i>
                                <div class="status-title">LULUS</div>
                                <h5 class="fw-bold text-dark mb-2">SELAMAT ATAS KEBERHASILANMU!</h5>
                                <p class="m-0 small opacity-75">Pertahankan prestasimu dan bersiaplah menyambut gerbang masa depan yang gemilang.</p>
                            </div>
                        <?php } ?>

                    </div>

                    <div class="card-footer bg-light p-4 d-flex flex-wrap gap-2 justify-content-center border-top-0">
                        <a href="portal.php" class="btn btn-back">
                            <i class="fa-solid fa-arrow-left"></i> Kembali
                        </a>
                        
                        <?php if ($data['keterangan'] == 1 && file_exists($jalur_file_skl)) { ?>
                            <a href="<?= htmlspecialchars($jalur_file_skl) ?>" download="<?= htmlspecialchars($nama_file_skl) ?>" class="btn btn-skl">
                                <i class="fa-solid fa-file-pdf"></i> Buka / Unduh SKL
                            </a>
                        <?php } elseif ($data['keterangan'] == 1) { ?>
                            <span class="btn btn-skl opacity-50" title="File SKL belum tersedia">
                                <i class="fa-solid fa-clock"></i> SKL Belum Tersedia
                            </span>
                        <?php } ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <footer class="text-center py-4 bg-white border-top mt-auto">
        <p class="m-0 text-muted small">&copy; <?= date('Y') ?> <?= htmlspecialchars($judul_web) ?>. Hak Cipta Dilindungi.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bundle.min.js"></script>
</body>
</html>