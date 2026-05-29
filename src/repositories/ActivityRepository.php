<?php

require_once __DIR__ . '/../config/database.php';

class ActivityRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create(
        $user_id,
        $aksi,
        $entitas,
        $entitas_id,
        $keterangan
    ){

        $stmt = $this->db->prepare("
            INSERT INTO activity_log
            (
                user_id,
                aksi,
                entitas,
                entitas_id,
                keterangan
            )
            VALUES
            (
                :user_id,
                :aksi,
                :entitas,
                :entitas_id,
                :keterangan
            )
        ");

        return $stmt->execute([

            ':user_id' => $user_id,
            ':aksi' => $aksi,
            ':entitas' => $entitas,
            ':entitas_id' => $entitas_id,
            ':keterangan' => $keterangan
        ]);
    }

    public function all()
    {
        $stmt = $this->db->query("
            SELECT
                activity_log.*,
                users.username
            FROM activity_log
            LEFT JOIN users
            ON users.id = activity_log.user_id
            ORDER BY activity_log.id DESC
        ");

        return $stmt->fetchAll();
    }
    public function countAll()
{
    $stmt = $this->db->query("
        SELECT COUNT(*) as total
        FROM activity_log
    ");

    return $stmt->fetch()['total'];
}
}