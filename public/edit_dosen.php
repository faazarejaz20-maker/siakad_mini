<?php

session_start();

if(!isset($_SESSION['user_id'])){

    header('Location: login.php');
    exit;
}

require_once '../src/repositories/DosenRepository.php';

$repo = new DosenRepository();

$id = $_GET['id'];

$dosen = $repo->find($id);

if(!$dosen){

    die('Data tidak ditemukan');
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $foto = $dosen['foto'];

    if($_FILES['foto']['name']){

        $namaFile = time() . '_' . $_FILES['foto']['name'];

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            '../uploads/' . $namaFile
        );

        $foto = $namaFile;
    }

    $repo->update($id,[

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

    <title>Edit Dosen</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="container">

    <div class="card">

        <h1>Edit Dosen</h1>

        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">

                <label>NIDN</label>

                <input
                    type="text"
                    name="nidn"
                    value="<?= $dosen['nidn'] ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Nama</label>

                <input
                    type="text"
                    name="nama"
                    value="<?= $dosen['nama'] ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    value="<?= $dosen['email'] ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Program Studi</label>

                <select name="program_studi">

                    <option
                        value="Teknik Informatika"
                        <?= $dosen['program_studi'] == 'Teknik Informatika' ? 'selected' : '' ?>
                    >
                        Teknik Informatika
                    </option>

                    <option
                        value="Sistem Informasi"
                        <?= $dosen['program_studi'] == 'Sistem Informasi' ? 'selected' : '' ?>
                    >
                        Sistem Informasi
                    </option>

                    <option
                        value="Teknik Elektro"
                        <?= $dosen['program_studi'] == 'Teknik Elektro' ? 'selected' : '' ?>
                    >
                        Teknik Elektro
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Foto Lama</label>

                <br><br>

                <img
                    src="../uploads/<?= $dosen['foto'] ?>"
                    width="120"
                    style="border-radius:15px;"
                >

            </div>

            <div class="form-group">

                <label>Ganti Foto</label>

                <input
                    type="file"
                    name="foto"
                >

            </div>

            <button class="btn btn-warning">
                Update Data
            </button>

            <a
                href="dosen.php"
                class="btn btn-danger"
            >
                Kembali
            </a>

        </form>

    </div>

</div>

</body>
</html>