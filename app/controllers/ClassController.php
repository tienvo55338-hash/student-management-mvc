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
            header('Location: index.php?action=login');
            exit();
        }
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            http_response_code(403);
            die('<div class="container mt-5"><div class="alert alert-danger">Bạn không có quyền quản lý lớp học.</div><a href="index.php?action=students">Quay lại</a></div>');
        }

        $this->db = new DataBase();
        $this->classModel = new ClassModel($this->db);
        $this->majorModel = new MajorModel($this->db);
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    private function verifyCsrf() {
        $token = $_POST['csrf_token'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(419);
            die('Yêu cầu không hợp lệ hoặc đã hết hạn. Vui lòng tải lại trang và thử lại.');
        }
    }

    private function validateInput() {
        $code = strtoupper(trim($_POST['class_code'] ?? ''));
        $name = trim($_POST['class_name'] ?? '');
        $major = trim($_POST['major_code'] ?? '');

        if ($code === '' || strlen($code) > 15) {
            return [null, 'Mã lớp không được để trống và tối đa 15 ký tự.'];
        }
        if ($name === '' || (function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name)) > 100) {
            return [null, 'Tên lớp không được để trống và tối đa 100 ký tự.'];
        }
        $validMajor = false;
        foreach ($this->majorModel->all() as $item) {
            if ($item['major_code'] === $major) {
                $validMajor = true;
                break;
            }
        }
        if (!$validMajor) {
            return [null, 'Vui lòng chọn ngành học hợp lệ.'];
        }
        return [[
            'class_code' => $code,
            'class_name' => $name,
            'major_code' => $major
        ], ''];
    }

    public function index() {
        $classes = $this->classModel->all();
        require __DIR__ . '/../views/classes/index.php';
    }

    public function create() {
        $error = '';
        $old = ['class_code' => '', 'class_name' => '', 'major_code' => ''];
        $majors = $this->majorModel->all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $old = [
                'class_code' => strtoupper(trim($_POST['class_code'] ?? '')),
                'class_name' => trim($_POST['class_name'] ?? ''),
                'major_code' => trim($_POST['major_code'] ?? '')
            ];
            [$data, $error] = $this->validateInput();
            if ($data) {
                if ($this->classModel->findById($data['class_code'])) {
                    $error = 'Mã lớp này đã tồn tại. Vui lòng nhập mã khác.';
                } else {
                    try {
                        $this->classModel->create($data['class_code'], $data['class_name'], $data['major_code']);
                        header('Location: index.php?action=classes&success=created');
                        exit();
                    } catch (PDOException $e) {
                        $error = 'Không thể thêm lớp. Vui lòng kiểm tra lại thông tin.';
                    }
                }
            }
        }
        require __DIR__ . '/../views/classes/create.php';
    }

    public function edit($id) {
        $class = $this->classModel->findById($id);
        if (!$class) {
            header('Location: index.php?action=classes&error=notfound');
            exit();
        }
        $error = '';
        $majors = $this->majorModel->all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            [$data, $error] = $this->validateInput();
            if ($data) {
                // Mã lớp là khóa chính nên giữ nguyên khi chỉnh sửa.
                if ($data['class_code'] !== $class['class_code']) {
                    $error = 'Không thể thay đổi mã lớp. Vui lòng giữ nguyên mã lớp ban đầu.';
                } else {
                    try {
                        $this->classModel->update($class['class_code'], $data['class_name'], $data['major_code']);
                        header('Location: index.php?action=classes&success=updated');
                        exit();
                    } catch (PDOException $e) {
                        $error = 'Không thể cập nhật lớp. Vui lòng kiểm tra lại thông tin.';
                    }
                }
            }
            $class['class_name'] = trim($_POST['class_name'] ?? $class['class_name']);
            $class['major_code'] = trim($_POST['major_code'] ?? $class['major_code']);
        }
        require __DIR__ . '/../views/classes/edit.php';
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Phương thức không được hỗ trợ.');
        }
        $this->verifyCsrf();
        $class = $this->classModel->findById($id);
        if (!$class) {
            header('Location: index.php?action=classes&error=notfound');
            exit();
        }
        if ($this->classModel->countStudents($id) > 0) {
            header('Location: index.php?action=classes&error=hasstudents');
            exit();
        }
        try {
            $this->classModel->delete($id);
            header('Location: index.php?action=classes&success=deleted');
            exit();
        } catch (PDOException $e) {
            header('Location: index.php?action=classes&error=deletefailed');
            exit();
        }
    }
}
