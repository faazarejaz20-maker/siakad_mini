<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header('Location: login.php');
    exit;
}

require_once '../src/repositories/DosenRepository.php';

$repo = new DosenRepository();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $foto = null;

    if (!empty($_FILES['foto']['name'])) {

        $filename =
            time() . '_' .
            $_FILES['foto']['name'];

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            '../uploads/' . $filename
        );

        $foto = $filename;
    }

    $repo->create([

        'nidn' => $_POST['nidn'],
        'nama' => $_POST['nama'],
        'email' => $_POST['email'],
        'program_studi' => $_POST['program_studi'],
        'foto' => $foto
    ]);

    header('Location: dosen.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Tambah Dosen</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="container">

    <div class="navbar">

        <h1>Tambah Dosen</h1>

        <a href="dosen.php" class="btn btn-primary">
            Kembali
        </a>

    </div>

    <div class="card">

        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">

                <label class="form-label">
                    NIDN
                </label>

                <input
                    type="text"
                    name="nidn"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label class="form-label">
                    Nama
                </label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label class="form-label">
                    Program Studi
                </label>

                <select
                    name="program_studi"
                    class="form-control"
                    required
                >

                    <option value="">
                        -- Pilih --
                    </option>

                    <option value="Teknik Informatika">
                        Teknik Informatika
                    </option>

                    <option value="Sistem Informasi">
                        Sistem Informasi
                    </option>

                    <option value="Teknik Elektro">
                        Teknik Elektro
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label class="form-label">
                    Foto
                </label>

                <input
                    type="file"
                    name="foto"
                    class="form-control"
                >

            </div>

            <button class="btn btn-success">
                Simpan Data
            </button>

        </form>

    </div>

</div>

</body>
</html>