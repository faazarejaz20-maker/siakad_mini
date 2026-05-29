<?php

require_once __DIR__ . '/../config/database.php';

class DosenRepository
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
            FROM dosen
            WHERE deleted_at IS NULL
            ORDER BY id DESC
        ");

        return $stmt->fetchAll();
    }
    public function create($data)
{
    $stmt = $this->db->prepare("
        INSERT INTO dosen
        (
            nidn,
            nama,
            email,
            program_studi,
            foto
        )
        VALUES
        (
            :nidn,
            :nama,
            :email,
            :program_studi,
            :foto
        )
    ");

    return $stmt->execute([

        ':nidn' => $data['nidn'],
        ':nama' => $data['nama'],
        ':email' => $data['email'],
        ':program_studi' => $data['program_studi'],
        ':foto' => $data['foto']
    ]);
}
    public function find($id)
{
    $stmt = $this->db->prepare("
        SELECT *
        FROM dosen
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
        UPDATE dosen
        SET
            nidn = :nidn,
            nama = :nama,
            email = :email,
            program_studi = :program_studi,
            foto = :foto
        WHERE id = :id
    ");

    return $stmt->execute([

        ':nidn' => $data['nidn'],
        ':nama' => $data['nama'],
        ':email' => $data['email'],
        ':program_studi' => $data['program_studi'],
        ':foto' => $data['foto'],
        ':id' => $id
    ]);
}

    public function delete($id)
{
    $stmt = $this->db->prepare("
        UPDATE dosen
        SET deleted_at = NOW()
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
        FROM dosen
        WHERE
            deleted_at IS NULL
            AND
            (
                nama LIKE :keyword
                OR nidn LIKE :keyword
                OR email LIKE :keyword
            )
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
        FROM dosen
        WHERE deleted_at IS NULL
    ");

    return $stmt->fetch()['total'];
}

    public function countAktif()
{
    $stmt = $this->db->query("
        SELECT COUNT(*) as total
        FROM dosen
        WHERE status = 'aktif'
        AND deleted_at IS NULL
    ");

    return $stmt->fetch()['total'];
}

    public function countNonaktif()
{
    $stmt = $this->db->query("
        SELECT COUNT(*) as total
        FROM dosen
        WHERE status = 'nonaktif'
        AND deleted_at IS NULL
    ");

    return $stmt->fetch()['total'];
}
}



