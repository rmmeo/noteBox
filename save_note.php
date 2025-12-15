<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $conn = $db->getConnection();
    $user = $auth->getCurrentUser();

    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $action = $_POST['action'] ?? '';
    $note_id = $_POST['note_id'] ?? '';

    if (empty($title)) {
        $_SESSION['error'] = "العنوان مطلوب";
        header("Location: dashboard.php");
        exit;
    }

    if ($action === 'create') {
        // إنشاء ملاحظة جديدة
        $query = "INSERT INTO notes (user_id, title, content) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->execute([$user['id'], $title, $content]);
        
        $_SESSION['success'] = "تم إنشاء الملاحظة بنجاح";
    } elseif ($action === 'edit' && $note_id) {
        // تعديل ملاحظة موجودة
        $query = "UPDATE notes SET title = ?, content = ?, updated_at = CURRENT_TIMESTAMP 
                  WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$title, $content, $note_id, $user['id']]);
        
        $_SESSION['success'] = "تم تحديث الملاحظة بنجاح";
    }

    header("Location: dashboard.php");
    exit;
}
?>