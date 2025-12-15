<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

if (!$auth->isLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'غير مصرح']);
    exit;
}

if (!isset($_GET['id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'معرف الملاحظة مطلوب']);
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$user = $auth->getCurrentUser();

$note_id = $_GET['id'];

// جلب الملاحظة مع تاريخ التحديث
$query = "SELECT id, title, content, tags, created_at, updated_at FROM notes WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$note_id, $user['id']]);
$note = $stmt->fetch();

header('Content-Type: application/json');

if ($note) {
    echo json_encode([
        'success' => true,
        'note' => [
            'id' => $note['id'],
            'title' => $note['title'],
            'content' => $note['content'],
            'tags' => $note['tags'] ?: '[]',
            'updated_at' => $note['updated_at']
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'الملاحظة غير موجودة'
    ]);
}
?>