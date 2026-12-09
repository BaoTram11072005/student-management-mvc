<?php
// app/controllers/UserController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/UserModel.php';
class UserController {
    private $db;
    private $userModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        // Toàn bộ chức năng quản lý tài khoản chỉ dành cho admin
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $this->db = new DataBase();
        $this->userModel = new UserModel($this->db);
    }
    public function index() {
        $users = $this->userModel->all();
        require_once __DIR__ . '/../views/users/index.php';
    }
    public function create() {
        $error = '';
        $user = new UserModel($this->db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user->username = trim($_POST['username']);
            $user->role     = $_POST['role'] ?? 'user';
            $password       = $_POST['password'] ?? '';
            $confirm        = $_POST['confirm_password'] ?? '';
            if ($user->username === '' || $password === '') {
                $error = "Vui lòng nhập tên đăng nhập và mật khẩu!";
            } elseif (!array_key_exists($user->role, UserModel::ROLES)) {
                $error = "Vai trò không hợp lệ!";
            } elseif (strlen($password) < 6) {
                $error = "Mật khẩu phải có ít nhất 6 ký tự!";
            } elseif ($password !== $confirm) {
                $error = "Mật khẩu nhập lại không khớp!";
            } elseif ($this->userModel->findByUsername($user->username)) {
                $error = "Tên đăng nhập này đã tồn tại!";
            } else {
                $user->password = password_hash($password, PASSWORD_DEFAULT);
                try {
                    $user->save(false);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Đã tạo tài khoản " . $user->username];
                    header("Location: index.php?action=users");
                    exit();
                } catch (PDOException $e) {
                    $error = "Tạo tài khoản thất bại: " . $e->getMessage();
                }
            }
        }
        $isEdit = false;
        require_once __DIR__ . '/../views/users/form.php';
    }
    public function edit($id) {
        $user = $this->userModel->findByUsername($id);
        if (!$user) {
            header("Location: index.php?action=users");
            exit();
        }
        $isSelf = ($user->username === $_SESSION['user']['username']);
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $newRole  = $_POST['role'] ?? $user->role;
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm_password'] ?? '';
            if (!array_key_exists($newRole, UserModel::ROLES)) {
                $error = "Vai trò không hợp lệ!";
            } elseif ($isSelf && $newRole !== 'admin') {
                $error = "Bạn không thể tự hạ quyền admin của chính mình!";
            } elseif ($password !== '' && strlen($password) < 6) {
                $error = "Mật khẩu mới phải có ít nhất 6 ký tự!";
            } elseif ($password !== $confirm) {
                $error = "Mật khẩu nhập lại không khớp!";
            } else {
                $user->role = $newRole;
                $changePassword = ($password !== '');
                if ($changePassword) {
                    $user->password = password_hash($password, PASSWORD_DEFAULT);
                }
                try {
                    $user->save(true, $changePassword);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Đã cập nhật tài khoản " . $user->username];
                    header("Location: index.php?action=users");
                    exit();
                } catch (PDOException $e) {
                    $error = "Cập nhật tài khoản thất bại: " . $e->getMessage();
                }
            }
        }
        $isEdit = true;
        require_once __DIR__ . '/../views/users/form.php';
    }
    public function delete($id) {
        $user = $this->userModel->findByUsername($id);
        if ($user) {
            if ($user->username === $_SESSION['user']['username']) {
                $_SESSION['flash'] = ['type' => 'danger', 'msg' => "Bạn không thể xóa tài khoản đang đăng nhập!"];
            } elseif ($user->role === 'admin' && $this->userModel->countAdmins() <= 1) {
                $_SESSION['flash'] = ['type' => 'danger', 'msg' => "Không thể xóa admin cuối cùng của hệ thống!"];
            } else {
                try {
                    $user->delete();
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Đã xóa tài khoản " . $user->username];
                } catch (PDOException $e) {
                    $_SESSION['flash'] = ['type' => 'danger', 'msg' => "Xóa thất bại: " . $e->getMessage()];
                }
            }
        }
        header("Location: index.php?action=users");
        exit();
    }
}
