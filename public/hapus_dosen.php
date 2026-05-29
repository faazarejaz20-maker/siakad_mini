<?php

session_start();

require_once '../src/repositories/DosenRepository.php';

$repo = new DosenRepository();

$id = $_GET['id'];

$repo->delete($id);

header('Location: dosen.php');
exit;