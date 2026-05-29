<?php

require_once __DIR__ . '/../config/database.php';

class MataKuliahRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function all()
    {
        $stmt = $this->db->query("
            SELECT *
            FROM mata_kuliah
            ORDER BY id DESC
        ");

        return $stmt->fetchAll();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO mata_kuliah
            (
                kode,
                nama,
                sks
            )
            VALUES
            (
                :kode,
                :nama,
                :sks
            )
        ");

        return $stmt->execute([

            ':kode' => $data['kode'],
            ':nama' => $data['nama'],
            ':sks' => $data['sks']
        ]);
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM mata_kuliah
            WHERE id = :id
        ");

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch();
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE mata_kuliah
            SET
                kode = :kode,
                nama = :nama,
                sks = :sks
            WHERE id = :id
        ");

        return $stmt->execute([

            ':kode' => $data['kode'],
            ':nama' => $data['nama'],
            ':sks' => $data['sks'],
            ':id' => $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("
            DELETE FROM mata_kuliah
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id
        ]);
    }

    public function search($keyword)
{
    $stmt = $this->db->prepare("
        SELECT *
        FROM mata_kuliah
        WHERE
            kode LIKE :keyword
            OR nama LIKE :keyword
            OR sks LIKE :keyword
        ORDER BY id DESC
    ");

    $stmt->execute([
        ':keyword' => "%$keyword%"
    ]);

    return $stmt->fetchAll();
}
    public function countAll()
{
    $stmt = $this->db->query("
        SELECT COUNT(*) as total
        FROM mata_kuliah
    ");

    $result = $stmt->fetch();

    return $result['total'];
}
}