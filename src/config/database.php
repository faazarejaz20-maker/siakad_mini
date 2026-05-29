<?php

class Database
{
    public static function connect()
    {
        try {

            $pdo = new PDO(
                "mysql:host=localhost;dbname=siakad_mini",
                "root",
                ""
            );

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $pdo;

        } catch (PDOException $e) {

            die("Koneksi database gagal: " . $e->getMessage());
        }
    }
}