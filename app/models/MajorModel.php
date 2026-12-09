<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    public $major_code;
    public $major_name;
    private $db;
    public function __construct(DataBase $db, $major_code = null, $major_name = '') {
        $this->db = $db;
        $this->major_code = $major_code;
        $this->major_name = $major_name;
    }
    // Lấy tất cả chuyên ngành, kèm số lớp thuộc mỗi ngành
    public function all() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT m.*,
                       (SELECT COUNT(*) FROM classes c WHERE c.major_code = m.major_code) AS class_count
                FROM majors m
                ORDER BY m.major_name ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    // Tìm 1 chuyên ngành theo mã, trả về đối tượng MajorModel (hoặc null)
    public function findById($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors WHERE major_code = :code LIMIT 1");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch();
        if (!$row) return null;
        return new MajorModel($this->db, $row['major_code'], $row['major_name']);
    }
    // Đếm số lớp đang thuộc chuyên ngành này (dùng để chặn xóa)
    public function countClasses() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM classes WHERE major_code = :code");
        $stmt->bindValue(':code', $this->major_code, PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
    // Thêm mới (false) hoặc cập nhật (true)
    public function save($is_update = false) {
        $pdo = $this->db->getConnection();
        if ($is_update) {
            $sql = "UPDATE majors SET major_name = :name WHERE major_code = :code";
        } else {
            $sql = "INSERT INTO majors (major_code, major_name) VALUES (:code, :name)";
        }
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':code', $this->major_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $this->major_name, PDO::PARAM_STR);
        return $stmt->execute();
    }
    public function delete() {
        if (!$this->major_code) return false;
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM majors WHERE major_code = :code");
        $stmt->bindValue(':code', $this->major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
