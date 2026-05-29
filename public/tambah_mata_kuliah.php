<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header('Location: login.php');
    exit;
}

require_once '../src/repositories/MataKuliahRepository.php';

$repo = new MataKuliahRepository();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $repo->create([

        'kode' => $_POST['kode'],
        'nama' => $_POST['nama'],
        'sks' => $_POST['sks']
    ]);

    header('Location: mata_kuliah.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Tambah Mata Kuliah</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="container">

    <div class="card">

        <h1 class="title">
            Tambah Mata Kuliah
        </h1>

        <form method="POST">

            <div class="form-group">

                <label>Kode Mata Kuliah</label>

                <input
                    type="text"
                    name="kode"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>Nama Mata Kuliah</label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>SKS</label>

                <select
                    name="sks"
                    class="form-control"
                    required
                >

                    <option value="">-- Pilih SKS --</option>
                    <option value="1">1 SKS</option>
                    <option value="2">2 SKS</option>
                    <option value="3">3 SKS</option>
                    <option value="4">4 SKS</option>
                    <option value="5">5 SKS</option>
                    <option value="6">6 SKS</option>

                </select>

            </div>

            <button class="btn btn-success">
                Simpan
            </button>

            <a href="mata_kuliah.php"
               class="btn btn-danger">

                Kembali

            </a>

        </form>

    </div>

</div>

</body>
</html>