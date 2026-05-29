<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header('Location: login.php');
    exit;
}

require_once '../src/repositories/MataKuliahRepository.php';

$repo = new MataKuliahRepository();

if(isset($_GET['search'])){

    $keyword = $_GET['search'];

    $data = $repo->search($keyword);

}else{

    $data = $repo->all();
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Data Mata Kuliah</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="container">

    <div class="navbar">

        <h1>Data Mata Kuliah</h1>

        <a href="dashboard.php" class="btn btn-primary">
            Dashboard
        </a>

    </div>

    <div class="card">

        <div class="table-header">

            <h2>Daftar Mata Kuliah</h2>
            <p>
            Total Data:
            <b><?= count($data) ?></b>
            </p>
            <a href="tambah_mata_kuliah.php"
               class="btn btn-success">

                + Tambah Mata Kuliah

            </a>

        </div>

        <br>
    <form method="GET" class="search-form">

    <input
        type="text"
        name="search"
        placeholder="Cari mata kuliah..."
        class="search-input"
    >

    <button class="btn btn-primary">
        Cari
    </button>

</form>

<br>
        <table class="table">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php $no = 1; ?>

            <?php foreach($data as $mk): ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= $mk['kode'] ?></td>

                    <td><?= $mk['nama'] ?></td>

                    <td><?= $mk['sks'] ?></td>

                    <td>

                        <div class="action-group">

                            <a
                                href="edit_mata_kuliah.php?id=<?= $mk['id'] ?>"
                                class="btn btn-warning btn-sm"
                            >
                                Edit
                            </a>

                            <a
                                href="hapus_mata_kuliah.php?id=<?= $mk['id'] ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data?')"
                            >
                                Hapus
                            </a>

                        </div>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>