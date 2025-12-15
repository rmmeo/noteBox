<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';

class Auth {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    public function register($email, $password) {
        // التحقق من وجود المستخدم
        $query = "SELECT id FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            return ["success" => false, "message" => "البريد الإلكتروني مسجل بالفعل"];
        }

        // تسجيل المستخدم الجديد
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (email, password_hash) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        
        if ($stmt->execute([$email, $password_hash])) {
            $_SESSION['user_id'] = $this->conn->lastInsertId();
            $_SESSION['user_email'] = $email;
            return ["success" => true, "message" => "تم التسجيل بنجاح"];
        } else {
            return ["success" => false, "message" => "خطأ في التسجيل"];
        }
    }

    public function login($email, $password) {
        $query = "SELECT id, email, password_hash FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            return ["success" => true, "message" => "تم تسجيل الدخول بنجاح"];
        } else {
            return ["success" => false, "message" => "البريد الإلكتروني أو كلمة المرور غير صحيحة"];
        }
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function logout() {
        session_destroy();
        header("Location: login.php");
        exit;
    }

    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'email' => $_SESSION['user_email']
            ];
        }
        return null;
    }
}

// إنشاء كائن المصادقة
$auth = new Auth();
?>