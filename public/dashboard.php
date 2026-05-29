<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header('Location: login.php');
    exit;
}

require_once '../src/repositories/DosenRepository.php';
require_once '../src/repositories/ActivityRepository.php';
require_once '../src/repositories/MataKuliahRepository.php';

$dosenRepo = new DosenRepository();
$logRepo = new ActivityRepository();
$mkRepo = new MataKuliahRepository();

$totalDosen = $dosenRepo->countAll();
$totalAktif = $dosenRepo->countAktif();
$totalNonaktif = $dosenRepo->countNonaktif();

$totalLog = $logRepo->countAll();
$totalMatkul = $mkRepo->countAll();
?>

<!DOCTYPE html>
<html>
<head>

    <title>Dashboard</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="container">

    <div class="navbar">

        <h1>
            SIAKAD MINI
        </h1>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>

    <div class="card">

        <h1 class="title">
            Dashboard
        </h1>

        <br>

        <h2>
            Selamat datang,
            <?= $_SESSION['username'] ?>
            👋
        </h2>

        <br>

        <p>
            Role:
            <b><?= $_SESSION['role'] ?></b>
        </p>

        <br><br>
        <div class="stats-grid">

    <div class="stats-card">

        <h2><?= $totalDosen ?></h2>

        <p>Total Dosen</p>

    </div>

    <div class="stats-card">

        <h2><?= $totalAktif ?></h2>

        <p>Dosen Aktif</p>

    </div>

    <div class="stats-card">

        <h2><?= $totalNonaktif ?></h2>

        <p>Dosen Nonaktif</p>

    </div>

    <div class="stats-card">

        <h2><?= $totalLog ?></h2>

        <p>Activity Log</p>

    </div>
    
    <div class="stats-card">

    <h2><?= $totalMatkul ?></h2>

    <p>Total Mata Kuliah</p>

</div>

</div>

<br>
    <div class="menu-grid">

        <a href="dosen_matkul.php" class="menu-card">

            <h2>🧠</h2>

            <h3>Dosen Mengampu</h3>

            <p>
                  Relasi dosen & mata kuliah
            </p>

        </a>

            <a href="mata_kuliah.php" class="menu-card">

                <h2>📚</h2>

                <h3>Mata Kuliah</h3>

                <p>
                    Kelola mata kuliah
                </p>

            </a>

            <a href="activity_log.php" 
               class="menu-card"
>

                <h2>📊</h2>

                <h3>Activity Log</h3>

                <p>
                    Riwayat aktivitas sistem
                </p>

            </a>


        </div>

    </div>

</div>
<div class="footer">
    SIAKAD MINI © 2026 | Dibuat oleh Faaza Rejaz
</div>
</body>
</html>