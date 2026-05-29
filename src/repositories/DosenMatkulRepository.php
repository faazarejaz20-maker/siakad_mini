<?php

require_once __DIR__ . '/../config/database.php';

class DosenMatkulRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function all()
    {
        $stmt = $this->db->query("
            SELECT
                dm.semester,
                d.nama AS dosen,
                mk.nama AS matakuliah,
                mk.kode
            FROM dosen_matakuliah dm

            JOIN dosen d
            ON dm.dosen_id = d.id

            JOIN mata_kuliah mk
            ON dm.matakuliah_id = mk.id

            ORDER BY d.nama ASC
        ");

        return $stmt->fetchAll();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO dosen_matakuliah
            (
                dosen_id,
                matakuliah_id,
                semester
            )
            VALUES
            (
                :dosen_id,
                :matakuliah_id,
                :semester
            )
        ");

        return $stmt->execute([

            ':dosen_id' => $data['dosen_id'],
            ':matakuliah_id' => $data['matakuliah_id'],
            ':semester' => $data['semester']
        ]);
    }
}