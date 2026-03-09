<?php

require_once '../app/core/Database.php';

class Student
{
    private $conn;
    private $table = 'students';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll()
    {
        $query = "
            SELECT *
            FROM {$this->table}
            ORDER BY id DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($name, $studentId, $email)
    {
        $query = "
            INSERT INTO {$this->table} (student_name, student_id, email)
            VALUES (:name, :studentId, :email)
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':name' => $name,
            ':studentId' => $studentId,
            ':email' => $email
        ]);
    }

    public function delete($id)
    {
        $query = "
            DELETE
            FROM {$this->table}
            WHERE id = :id
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}