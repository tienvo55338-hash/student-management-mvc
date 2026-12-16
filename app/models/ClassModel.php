<?php
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';

class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    private $db;

    public function __construct(DataBase $db) {
        $this->db = $db;
    }

    public function all() {
        $sql = "SELECT c.*, m.major_name,
                       (SELECT COUNT(*) FROM students s WHERE s.class_code = c.class_code) AS student_count
                FROM classes c
                INNER JOIN majors m ON c.major_code = m.major_code
                ORDER BY c.class_code ASC";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($class_code) {
        $stmt = $this->db->getConnection()->prepare(
            "SELECT * FROM classes WHERE class_code = :code LIMIT 1"
        );
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($class_code, $class_name, $major_code) {
        $stmt = $this->db->getConnection()->prepare(
            "INSERT INTO classes (class_code, class_name, major_code)
             VALUES (:code, :name, :major)"
        );
        return $stmt->execute([
            ':code' => $class_code,
            ':name' => $class_name,
            ':major' => $major_code
        ]);
    }

    public function update($class_code, $class_name, $major_code) {
        $stmt = $this->db->getConnection()->prepare(
            "UPDATE classes SET class_name = :name, major_code = :major
             WHERE class_code = :code"
        );
        return $stmt->execute([
            ':code' => $class_code,
            ':name' => $class_name,
            ':major' => $major_code
        ]);
    }

    public function countStudents($class_code) {
        $stmt = $this->db->getConnection()->prepare(
            "SELECT COUNT(*) FROM students WHERE class_code = :code"
        );
        $stmt->execute([':code' => $class_code]);
        return (int)$stmt->fetchColumn();
    }

    public function delete($class_code) {
        // Không xóa lớp đang có sinh viên để tránh mất dữ liệu liên quan.
        if ($this->countStudents($class_code) > 0) {
            return false;
        }
        $stmt = $this->db->getConnection()->prepare(
            "DELETE FROM classes WHERE class_code = :code"
        );
        return $stmt->execute([':code' => $class_code]);
    }
}
