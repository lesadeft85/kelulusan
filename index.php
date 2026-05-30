<?php
// AMBIL DATA DARI DATABASE
include "config/koneksi.php";
$query = mysqli_query($koneksi, "SELECT * FROM profil_sekolah");
$data = mysqli_fetch_array($query);

// Tentukan URL web utama (diambil dari DB, fallback '#' jika belum diisi)
$url_web_utama = (!empty($data['url_web_utama']) && $data['url_web_utama'] !== '#')
    ? $data['url_web_utama']
    : '#';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['judul_web']); ?></title>
    <link rel="icon" href="assets/img/<?=$data['gambar']?>" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/3ba93a3de6.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
    
    <style>
        :root {
            --primary-maroon: #800000;
            --secondary-maroon: #A52A2A;
            --light-text: #f0f0f0;
            --lighter-text: #ffffff;
            --dark-text: #333333;
            --input-bg: rgba(255, 255, 255, 0.1);
            --input-border: rgba(255, 255, 255, 0.3);
            --shadow-color: rgba(0, 0, 0, 0.3);
            --alert-bg-light: rgba(255, 255, 255, 0.2);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            color: var(--dark-text);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-image: url('https://www.transparenttextures.com/patterns/clean-gray-paper.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            overflow: auto; 
        }

        .bg {
            background-color: var(--primary-maroon);
            border-radius: 20px; 
            box-shadow: 0 15px 40px var(--shadow-color); 
            max-width: 900px;
            width: 95%;
            padding: 40px; 
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 25px; 
            margin: 30px 0; 
            color: var(--light-text);
            position: relative;
        }

        .header {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 25px; 
            border-bottom: 2px solid rgba(255, 255, 255, 0.3);
            gap: 15px;
        }

        .header .logo img {
            height: 70px; 
            width: auto;
            border-radius: 8px; 
            object-fit: contain;
        }

        .header .main-title-section {
            flex-grow: 1;
            text-align: center;
        }

        .header .main-title-section p {
            font-size: 1.3rem;
            color: var(--light-text); 
            margin-bottom: 5px;
            font-weight: 600;
        }

        .header .main-title-section h1 {
            font-size: 3rem;
            color: var(--lighter-text); 
            margin: 0;
            font-weight: 800; 
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2); 
            line-height: 1.2;
        }

        .alert-maroon {
            background-color: var(--alert-bg-light); 
            color: var(--lighter-text); 
            border: 1px solid rgba(255, 255, 255, 0.4); 
            border-radius: 8px;
            padding: 15px 20px;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 600px;
        }
        
        .alert-maroon svg {
            color: var(--lighter-text); 
            margin-right: 10px;
        }

        .main {
            text-align: center;
            width: 100%;
        }

        .form {
            background-color: rgba(255, 255, 255, 0.15); 
            padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2); 
            max-width: 450px; 
            width: 100%;
            margin: 0 auto;
            margin-top: 25px; 
            border: 1px solid rgba(255, 255, 255, 0.2); 
        }

        .form h3 {
            font-size: 2rem; 
            color: var(--lighter-text); 
            margin-bottom: 30px;
            font-weight: 700;
        }

        .form input[type="text"] {
            width: calc(100% - 24px); 
            padding: 14px 12px; 
            margin-bottom: 25px; 
            border: 1px solid var(--input-border);
            border-radius: 8px; 
            font-size: 1.1rem; 
            background-color: var(--input-bg); 
            color: var(--lighter-text); 
            transition: border-color 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
        }
        
        .form input[type="text"]::placeholder {
            color: rgba(255, 255, 255, 0.6); 
        }

        .form input[type="text"]:focus {
            border-color: var(--lighter-text); 
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25); 
            background-color: rgba(255, 255, 255, 0.25); 
        }

        .form .btn {
            width: 100%;
            padding: 14px; 
            background-color: var(--secondary-maroon); 
            color: white;
            border: none;
            border-radius: 8px; 
            font-size: 1.2rem; 
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            font-weight: 700; 
            letter-spacing: 0.5px; 
        }

        .form .btn:hover {
            background-color: #B22222; 
            transform: translateY(-3px); 
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3); 
        }

        .copyright {
            margin-top: 50px; 
            font-size: 1rem; 
            color: var(--light-text); 
            font-weight: 400;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .copyright .sosm1 {
            color: var(--lighter-text); 
            font-size: 1.5rem;
            transition: transform 0.3s ease, color 0.3s ease;
        }
        
        .copyright .sosm1:hover {
            transform: scale(1.15); 
            color: var(--light-text);
        }

        /* Home Button Styling */
        .home-button {
            display: inline-flex; 
            align-items: center;
            justify-content: center;
            background-color: var(--secondary-maroon); 
            color: var(--lighter-text);
            border: none;
            border-radius: 50%; 
            width: 60px; 
            height: 60px; 
            font-size: 1.8rem; 
            position: fixed; 
            bottom: 30px; 
            right: 30px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.4);
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
            z-index: 1000; 
            text-decoration: none; 
        }

        .home-button:hover {
            background-color: #B22222; 
            transform: scale(1.1) rotate(5deg); 
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .home-button {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
                bottom: 20px;
                right: 20px;
            }
        }

        @media (max-width: 480px) {
            .home-button {
                width: 45px;
                height: 45px;
                font-size: 1.3rem;
                bottom: 15px;
                right: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="bg">
        <div class="header">
            <div class="logo">
                <img src="assets/img/dki.png" alt="DKI">
            </div>
            <div class="main-title-section">
                <p>Pengumuman Kelulusan</p>
                <h1><?= htmlspecialchars($data['nama_sekolah']) ?></h1>
            </div>
            <div class="logo">
                <img src="assets/img/dki2.jpg" alt="DKI Logo">
            </div>
        </div>

        <?php if ($data['status'] == 0): ?>
            <div class="alert alert-maroon" role="alert"> 
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2" viewBox="0 0 16 16" role="img" aria-label="Warning:">
                    <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                </svg>
                <div>
                    Mohon Maaf Portal Pengumuman Belum Dibuka
                </div>
            </div>
        <?php endif; ?>

        <div class="main">
            <?php if ($data['status'] == 1): ?>
                <div class="form">
                    <h3>Login Siswa</h3>
                    <form action="cek.php" method="POST">
                        <input type="text" name="nisn" placeholder="NISN" required />
                        <input class="btn" type="submit" name="login" value="Login" />
                    </form>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="copyright">
            &copy; <?= date('Y') ?> <?= htmlspecialchars($data['nama_sekolah']) ?>. All rights reserved. 
            <a title="Hubungi Admin via WhatsApp" href="https://api.whatsapp.com/send?phone=62<?= $data['wa'] ?>" target="_blank" class="sosm1">
                <i class="fab fa-whatsapp"></i>
            </a>
        </div>
    </div>

    <a href="<?= $url_web_utama ?>" class="home-button" title="Kembali ke Beranda">
        <i class="fas fa-home"></i>
    </a>
</body>
</html>