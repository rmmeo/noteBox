<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$user = $auth->getCurrentUser();

// جلب الوسوم الخاصة بالمستخدم
function getUserTags($conn, $user_id) {
    $query = "
        SELECT DISTINCT JSON_UNQUOTE(JSON_EXTRACT(tags, '$[*]')) as tag 
        FROM notes 
        WHERE user_id = ? AND tags IS NOT NULL
    ";
    $stmt = $conn->prepare($query);
    $stmt->execute([$user_id]);
    $tags = $stmt->fetchAll(PDO::FETCH_COLUMN);
    return array_filter($tags);
}

// معالجة إضافة وسوم جديدة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_tag'])) {
    $note_id = $_POST['note_id'];
    $new_tag = trim($_POST['new_tag']);
    
    if (!empty($new_tag)) {
        // جلب الوسوم الحالية
        $query = "SELECT tags FROM notes WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$note_id, $user['id']]);
        $note = $stmt->fetch();
        
        $current_tags = $note['tags'] ? json_decode($note['tags'], true) : [];
        $current_tags[] = $new_tag;
        $current_tags = array_unique($current_tags);
        
        // تحديث الوسوم
        $update_query = "UPDATE notes SET tags = ? WHERE id = ? AND user_id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->execute([json_encode($current_tags), $note_id, $user['id']]);
        
        header("Location: dashboard.php");
        exit;
    }
}
?>