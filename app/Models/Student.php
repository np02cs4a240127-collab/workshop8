<?php

namespace App\Models;

class Student
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function all()
    {
        $stmt = $this->conn->query("SELECT * FROM students");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function create($name, $email, $course)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO students (name, email, course) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$name, $email, $course]);
    }

    public function update($id, $name, $email, $course)
    {
        $stmt = $this->conn->prepare(
            "UPDATE students SET name=?, email=?, course=? WHERE id=?"
        );
        return $stmt->execute([$name, $email, $course, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM students WHERE id=?");
        return $stmt->execute([$id]);
    }
}
