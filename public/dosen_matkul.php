<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header('Location: login.php');
    exit;
}

require_once '../src/repositories/DosenRepository.php';
require_once '../src/repositories/MataKuliahRepository.php';
require_once '../src/repositories/DosenMatkulRepository.php';

$dosenRepo = new DosenRepository();
$mkRepo = new MataKuliahRepository();
$repo = new DosenMatkulRepository();

$dosen = $dosenRepo->all();
$matkul = $mkRepo->all();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $repo->create([

        'dosen_id' => $_POST['dosen_id'],
        'matakuliah_id' => $_POST['matakuliah_id'],
        'semester' => $_POST['semester']
    ]);

    header('Location: dosen_matkul.php');
    exit;
}

$data = $repo->all();
?>

<!DOCTYPE html>
<html>
<head>

    <title>Dosen Mengampu Mata Kuliah</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="container">

    <div class="navbar">

        <h1>Dosen Mengampu Mata Kuliah</h1>

        <a href="dashboard.php"
           class="btn btn-primary">

            Dashboard

        </a>

    </div>

    <div class="card">

        <h2>Tambah Relasi</h2>

        <br>

        <form method="POST">

            <div class="form-group">

                <label>Dosen</label>

                <select
                    name="dosen_id"
                    class="form-control"
                    required
                >

                    <option value="">
                        -- Pilih Dosen --
                    </option>

                    <?php foreach($dosen as $d): ?>

                        <option value="<?= $d['id'] ?>">

                            <?= $d['nama'] ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label>Mata Kuliah</label>

                <select
                    name="matakuliah_id"
                    class="form-control"
                    required
                >

                    <option value="">
                        -- Pilih Mata Kuliah --
                    </option>

                    <?php foreach($matkul as $mk): ?>

                        <option value="<?= $mk['id'] ?>">

                            <?= $mk['kode'] ?>
                            -
                            <?= $mk['nama'] ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label>Semester</label>

                <select
                    name="semester"
                    class="form-control"
                    required
                >

                    <option value="Ganjil">
                        Ganjil
                    </option>

                    <option value="Genap">
                        Genap
                    </option>

                </select>

            </div>

            <button class="btn btn-success">

                Simpan

            </button>

        </form>

        <br><br>

        <table class="table">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Dosen</th>
                    <th>Kode MK</th>
                    <th>Mata Kuliah</th>
                    <th>Semester</th>

                </tr>

            </thead>

            <tbody>

            <?php $no = 1; ?>

            <?php foreach($data as $item): ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= $item['dosen'] ?></td>

                    <td><?= $item['kode'] ?></td>

                    <td><?= $item['matakuliah'] ?></td>

                    <td><?= $item['semester'] ?></td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>