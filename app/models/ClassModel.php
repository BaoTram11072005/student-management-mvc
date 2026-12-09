<?php
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    public $major_name;
    private $db;
    public function __construct(DataBase $db, $class_code = null, $class_name = '', $major_code = '') {
        $this->db = $db;
        $this->class_code = $class_code;
        $this->class_name = $class_name;
        $this->major_code = $major_code;
    }
    // Lấy tất cả lớp (dạng mảng, dùng cho sidebar và danh sách lớp), kèm tên ngành và số sinh viên
    public function all() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name,
                       (SELECT COUNT(*) FROM students s WHERE s.class_code = c.class_code) AS student_count
                FROM classes c
                JOIN majors m ON c.major_code = m.major_code
                ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    // Tìm 1 lớp theo mã, trả về đối tượng ClassModel (hoặc null)
    public function findById($class_code) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name
                FROM classes c
                JOIN majors m ON c.major_code = m.major_code
                WHERE c.class_code = :code LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch();
        if (!$row) return null;
        $cl = new ClassModel($this->db, $row['class_code'], $row['class_name'], $row['major_code']);
        $cl->major_name = $row['major_name'];
        return $cl;
    }
    // Đếm số sinh viên đang thuộc lớp này (dùng để chặn xóa)
    public function countStudents() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE class_code = :code");
        $stmt->bindValue(':code', $this->class_code, PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
    // Thêm mới (false) hoặc cập nhật (true)
    public function save($is_update = false) {
        $pdo = $this->db->getConnection();
        if ($is_update) {
            $sql = "UPDATE classes SET class_name = :name, major_code = :major WHERE class_code = :code";
        } else {
            $sql = "INSERT INTO classes (class_code, class_name, major_code) VALUES (:code, :name, :major)";
        }
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':code',  $this->class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name',  $this->class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major', $this->major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
    public function delete() {
        if (!$this->class_code) return false;
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM classes WHERE class_code = :code");
        $stmt->bindValue(':code', $this->class_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
