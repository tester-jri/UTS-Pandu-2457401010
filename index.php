<?php
/**
 * NIM   : 2457401010
 * Nama  : Pandu
 * Kelas : MI24
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - UTS PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Menu Navigasi -->
    <div class="navbar">
        <div class="navbar-brand">UTS PHP</div>
        <div class="navbar-links">
            <a href="index.php" class="active">Beranda</a>
            <a href="2457401010_login.php">Form Login</a>
            <a href="2457401010_loop.php">Form Loop</a>
            <a href="2457401010_profil.php">Form Profil</a>
        </div>
    </div>

    <!-- Konten Beranda -->
    <div class="container">
        <div class="beranda-box">
            <div class="avatar">P</div>
            <h2>Pandu</h2>
            <p class="subtitle">Mahasiswa PHP dan MySQL &mdash; Kelas MI24</p>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">NIM</div>
                    <div class="info-value">2457401010</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Kelas</div>
                    <div class="info-value">MI24</div>
                </div>
                <div class="info-item" style="grid-column: span 2;">
                    <div class="info-label">Mata Kuliah</div>
                    <div class="info-value">PHP dan MySQL</div>
                </div>
            </div>

            <div class="nav-links">
                <a href="2457401010_login.php">Form Login</a>
                <a href="2457401010_loop.php" class="green">Form Loop</a>
                <a href="2457401010_profil.php" class="green">Form Profil</a>
            </div>
        </div>
    </div>

</body>
</html>
