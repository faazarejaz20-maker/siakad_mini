<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header('Location: login.php');
    exit;
}

require_once '../src/repositories/MataKuliahRepository.php';

$repo = new MataKuliahRepository();

$id = $_GET['id'];

$data = $repo->find($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $repo->update($id,[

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

    <title>Edit Mata Kuliah</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="container">

    <div class="card">

        <h1 class="title">
            Edit Mata Kuliah
        </h1>

        <form method="POST">

            <div class="form-group">

                <label>Kode Mata Kuliah</label>

                <input
                    type="text"
                    name="kode"
                    class="form-control"
                    value="<?= $data['kode'] ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Nama Mata Kuliah</label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    value="<?= $data['nama'] ?>"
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

                    <option value="1"
                        <?= $data['sks'] == 1 ? 'selected' : '' ?>>
                        1 SKS
                    </option>

                    <option value="2"
                        <?= $data['sks'] == 2 ? 'selected' : '' ?>>
                        2 SKS
                    </option>

                    <option value="3"
                        <?= $data['sks'] == 3 ? 'selected' : '' ?>>
                        3 SKS
                    </option>

                    <option value="4"
                        <?= $data['sks'] == 4 ? 'selected' : '' ?>>
                        4 SKS
                    </option>

                    <option value="5"
                        <?= $data['sks'] == 5 ? 'selected' : '' ?>>
                        5 SKS
                    </option>

                    <option value="6"
                        <?= $data['sks'] == 6 ? 'selected' : '' ?>>
                        6 SKS
                    </option>

                </select>

            </div>

            <button class="btn btn-warning">
                Update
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