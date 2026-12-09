<?php
// app/models/UserModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class UserModel {
    // Các vai trò hợp lệ (đổi lại nếu bảng users dùng giá trị khác)
    const ROLES = [
        'admin' => 'Quản trị viên (admin)',
        'user'  => 'Người dùng (user)'
    ];
    public $username;
    public $password;
    public $role;
    private $db;
    public function __construct(DataBase $db, $username = null, $password = '', $role = 'user') {
        $this->db = $db;
        $this->username = $username;
        $this->password = $password;
        $this->role = $role;
    }
    public function authenticate($username, $password) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
    // Lấy danh sách tài khoản (không lấy cột mật khẩu)
    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT username, role FROM users ORDER BY role ASC, username ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    // Tìm 1 tài khoản theo username, trả về đối tượng UserModel (hoặc null)
    public function findByUsername($username) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch();
        if (!$row) return null;
        return new UserModel($this->db, $row['username'], $row['password'], $row['role']);
    }
    // Đếm số tài khoản admin (để không xóa / hạ quyền admin cuối cùng)
    public function countAdmins() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'admin'");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
    // Thêm mới (false) hoặc cập nhật (true).
    // $this->password phải là mật khẩu ĐÃ MÃ HÓA bằng password_hash().
    // Khi cập nhật, $update_password = false thì giữ nguyên mật khẩu cũ.
    public function save($is_update = false, $update_password = true) {
        $pdo = $this->db->getConnection();
        if ($is_update) {
            if ($update_password) {
                $sql = "UPDATE users SET password = :password, role = :role WHERE username = :username";
            } else {
                $sql = "UPDATE users SET role = :role WHERE username = :username";
            }
        } else {
            $sql = "INSERT INTO users (username, password, role) VALUES (:username, :password, :role)";
        }
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':username', $this->username, PDO::PARAM_STR);
        $stmt->bindValue(':role', $this->role, PDO::PARAM_STR);
        if (!$is_update || $update_password) {
            $stmt->bindValue(':password', $this->password, PDO::PARAM_STR);
        }
        return $stmt->execute();
    }
    public function delete() {
        if (!$this->username) return false;
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM users WHERE username = :username");
        $stmt->bindValue(':username', $this->username, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
