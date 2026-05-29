```php
<?php

session_start();

if(!isset($_SESSION['user_id'])){

    header('Location: login.php');
    exit;
}

require_once '../src/repositories/ActivityRepository.php';

$repo = new ActivityRepository();

$logs = $repo->all();
?>

<!DOCTYPE html>
<html>
<head>

    <title>Activity Log</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="container">

    <div class="navbar">

        <h1>Activity Log</h1>

        <div class="action-group">

            <a
                href="dashboard.php"
                class="btn btn-primary"
            >
                Dashboard
            </a>

            <a
                href="dosen.php"
                class="btn btn-success"
            >
                Data Dosen
            </a>

        </div>

    </div>

    <div class="card">

        <table class="table">

            <thead>

                <tr>

                    <th>No</th>
                    <th>User</th>
                    <th>Aksi</th>
                    <th>Entitas</th>
                    <th>Keterangan</th>
                    <th>Waktu</th>

                </tr>

            </thead>

            <tbody>

            <?php $no = 1; ?>

            <?php foreach($logs as $log): ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= $log['username'] ?></td>

                    <td><?= $log['aksi'] ?></td>

                    <td><?= $log['entitas'] ?></td>

                    <td><?= $log['keterangan'] ?></td>

                    <td><?= $log['created_at'] ?></td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</body>


</html>
```
