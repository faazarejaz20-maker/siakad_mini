```php
<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header('Location: login.php');
    exit;
}

require_once '../src/repositories/DosenRepository.php';

$repo = new DosenRepository();

if(isset($_GET['search'])){

    $keyword = $_GET['search'];

    $dosen = $repo->search($keyword);

}else{

    $dosen = $repo->all();
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Data Dosen</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="container">

    <div class="navbar">

        <h1>Data Dosen</h1>

        <a href="dashboard.php" class="btn btn-primary">
            Dashboard
        </a>

    </div>

    <div class="card">

        <div class="table-header">

            <h2>Daftar Dosen</h2>

            <a href="tambah_dosen.php" class="btn btn-success">
                + Tambah Dosen
            </a>

        </div>

        <br>

        <form method="GET" class="search-form">

    <input
        type="text"
        name="search"
        value="<?= $_GET['search'] ?? '' ?>"
        placeholder="Cari nama dosen..."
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
                    <th>NIDN</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Program Studi</th>
                    <th>Status</th>
                    <th>Foto</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php $no = 1; ?>

            <?php foreach($dosen as $d): ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= $d['nidn'] ?></td>

                    <td><?= $d['nama'] ?></td>

                    <td><?= $d['email'] ?></td>

                    <td><?= $d['program_studi'] ?></td>

                    <td><?= $d['status'] ?></td>

                    <td>

                        <?php if($d['foto']): ?>

                            <img
                                src="../uploads/<?= $d['foto'] ?>"
                                width="80"
                                height="80"
                                style="
                                    object-fit:cover;
                                    border-radius:12px;
                                "
                            >

                        <?php else: ?>

                            Tidak ada foto

                        <?php endif; ?>

                    </td>

                    <td>

                        <div class="action-group">

                            <a
                                href="edit_dosen.php?id=<?= $d['id'] ?>"
                                class="btn btn-warning btn-sm"
                            >
                                Edit
                            </a>

                            <a
                                href="hapus_dosen.php?id=<?= $d['id'] ?>"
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
```
