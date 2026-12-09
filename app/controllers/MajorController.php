<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';
class MajorController {
    private $db;
    private $majorModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->majorModel = new MajorModel($this->db);
    }
    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }
    public function index() {
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/majors/index.php';
    }
    public function create() {
        $this->requireAdmin();
        $error = '';
        $major = new MajorModel($this->db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major->major_code = strtoupper(trim($_POST['major_code']));
            $major->major_name = trim($_POST['major_name']);
            if ($major->major_code === '' || $major->major_name === '') {
                $error = "Vui lòng nhập đầy đủ mã ngành và tên ngành!";
            } elseif ($this->majorModel->findById($major->major_code)) {
                $error = "Mã ngành này đã tồn tại!";
            } else {
                try {
                    $major->save(false);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Đã thêm chuyên ngành " . $major->major_name];
                    header("Location: index.php?action=majors");
                    exit();
                } catch (PDOException $e) {
                    $error = "Thêm mới chuyên ngành thất bại: " . $e->getMessage();
                }
            }
        }
        $isEdit = false;
        require_once __DIR__ . '/../views/majors/form.php';
    }
    public function edit($id) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($id);
        if (!$major) {
            header("Location: index.php?action=majors");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major->major_name = trim($_POST['major_name']);
            if ($major->major_name === '') {
                $error = "Tên ngành không được để trống!";
            } else {
                try {
                    $major->save(true);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Đã cập nhật chuyên ngành " . $major->major_code];
                    header("Location: index.php?action=majors");
                    exit();
                } catch (PDOException $e) {
                    $error = "Cập nhật chuyên ngành thất bại: " . $e->getMessage();
                }
            }
        }
        $isEdit = true;
        require_once __DIR__ . '/../views/majors/form.php';
    }
    public function delete($id) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($id);
        if ($major) {
            $count = $major->countClasses();
            if ($count > 0) {
                $_SESSION['flash'] = ['type' => 'danger', 'msg' => "Không thể xóa: chuyên ngành " . $major->major_code . " đang có $count lớp. Hãy xóa hoặc chuyển các lớp này sang ngành khác trước."];
            } else {
                try {
                    $major->delete();
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Đã xóa chuyên ngành " . $major->major_code];
                } catch (PDOException $e) {
                    $_SESSION['flash'] = ['type' => 'danger', 'msg' => "Xóa thất bại: " . $e->getMessage()];
                }
            }
        }
        header("Location: index.php?action=majors");
        exit();
    }
}
