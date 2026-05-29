<?php

session_start();

require_once '../src/config/database.php';
require_once '../src/repositories/ActivityRepository.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $db = Database::connect();

    $stmt = $db->prepare("
        SELECT * FROM users
        WHERE username = :username
    ");

    $stmt->execute([
        ':username' => $username
    ]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    $log = new ActivityRepository();

    $log->create(

        $user['id'],
        'login',
        'users',
        $user['id'],
        'User login ke sistem'
    );

    header('Location: dashboard.php');
    exit;

    }else{

    $error = 'Username atau password salah!';
}
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Login SIAKAD</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="login-wrapper">

    <div class="card login-card">

        <h1 class="title">
            Login SIAKAD
        </h1>

        <br>

        <?php if($error): ?>

            <div class="alert-danger">
                <?= $error ?>
            </div>

            <br>

        <?php endif; ?>

        <form method="POST">

            <div class="form-group">

                <label class="form-label">
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >

            </div>

            <button class="btn btn-primary" style="width:100%;">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>