<?php
// app/controllers/ClassController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';
class ClassController {
    private $db;
    private $classModel;
    private $majorModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->classModel = new ClassModel($this->db);
        $this->majorModel = new MajorModel($this->db);
    }
    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }
    public function index() {
        $classes = $this->classModel->all();
        require_once __DIR__ . '/../views/classes/index.php';
    }
    public function create() {
        $this->requireAdmin();
        $error = '';
        $class = new ClassModel($this->db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class->class_code = strtoupper(trim($_POST['class_code']));
            $class->class_name = trim($_POST['class_name']);
            $class->major_code = trim($_POST['major_code']);
            if ($class->class_code === '' || $class->class_name === '' || $class->major_code === '') {
                $error = "Vui lòng nhập đầy đủ mã lớp, tên lớp và chọn chuyên ngành!";
            } elseif ($this->classModel->findById($class->class_code)) {
                $error = "Mã lớp này đã tồn tại!";
            } else {
                try {
                    $class->save(false);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Đã thêm lớp " . $class->class_code];
                    header("Location: index.php?action=classes");
                    exit();
                } catch (PDOException $e) {
                    $error = "Thêm mới lớp thất bại: " . $e->getMessage();
                }
            }
        }
        $majors = $this->majorModel->all();
        $isEdit = false;
        require_once __DIR__ . '/../views/classes/form.php';
    }
    public function edit($id) {
        $this->requireAdmin();
        $class = $this->classModel->findById($id);
        if (!$class) {
            header("Location: index.php?action=classes");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class->class_name = trim($_POST['class_name']);
            $class->major_code = trim($_POST['major_code']);
            if ($class->class_name === '' || $class->major_code === '') {
                $error = "Vui lòng nhập tên lớp và chọn chuyên ngành!";
            } else {
                try {
                    $class->save(true);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Đã cập nhật lớp " . $class->class_code];
                    header("Location: index.php?action=classes");
                    exit();
                } catch (PDOException $e) {
                    $error = "Cập nhật lớp thất bại: " . $e->getMessage();
                }
            }
        }
        $majors = $this->majorModel->all();
        $isEdit = true;
        require_once __DIR__ . '/../views/classes/form.php';
    }
    public function delete($id) {
        $this->requireAdmin();
        $class = $this->classModel->findById($id);
        if ($class) {
            $count = $class->countStudents();
            if ($count > 0) {
                $_SESSION['flash'] = ['type' => 'danger', 'msg' => "Không thể xóa: lớp " . $class->class_code . " đang có $count sinh viên. Hãy xóa hoặc chuyển sinh viên sang lớp khác trước."];
            } else {
                try {
                    $class->delete();
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Đã xóa lớp " . $class->class_code];
                } catch (PDOException $e) {
                    $_SESSION['flash'] = ['type' => 'danger', 'msg' => "Xóa thất bại: " . $e->getMessage()];
                }
            }
        }
        header("Location: index.php?action=classes");
        exit();
    }
}
