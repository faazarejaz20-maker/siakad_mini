<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header('Location: login.php');
    exit;
}

require_once '../src/repositories/MataKuliahRepository.php';

$repo = new MataKuliahRepository();

$id = $_GET['id'];

$repo->delete($id);

header('Location: mata_kuliah.php');
exit;