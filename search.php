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

$search_query = $_GET['q'] ?? '';
$search_tag = $_GET['tag'] ?? '';

// البحث المتقدم
if (!empty($search_query) || !empty($search_tag)) {
    $query = "SELECT * FROM notes WHERE user_id = ?";
    $params = [$user['id']];
    
    if (!empty($search_query)) {
        $query .= " AND (title LIKE ? OR content LIKE ?)";
        $params[] = "%$search_query%";
        $params[] = "%$search_query%";
    }
    
    if (!empty($search_tag)) {
        $query .= " AND JSON_SEARCH(tags, 'one', ?) IS NOT NULL";
        $params[] = $search_tag;
    }
    
    $query .= " ORDER BY updated_at DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $notes = $stmt->fetchAll();
} else {
    $notes = [];
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>البحث - NoteBox</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="logo">🔍 بحث - NoteBox</h1>
                <div class="user-menu">
                    <a href="dashboard.php" class="btn btn-secondary">العودة للرئيسية</a>
                    <a href="logout.php" class="btn btn-secondary">تسجيل الخروج</a>
                </div>
            </div>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <!-- نموذج البحث -->
            <div class="search-form-card">
                <form method="GET" action="search.php" class="search-form">
                    <div class="form-group">
                        <label for="search_query" class="form-label">بحث في النص</label>
                        <input type="text" id="search_query" name="q" class="form-input" 
                               value="<?php echo htmlspecialchars($search_query); ?>" 
                               placeholder="ابحث في العناوين والمحتوى...">
                    </div>
                    
                    <div class="form-group">
                        <label for="search_tag" class="form-label">بحث بالوسم</label>
                        <input type="text" id="search_tag" name="tag" class="form-input" 
                               value="<?php echo htmlspecialchars($search_tag); ?>" 
                               placeholder="ابحث بوسم معين...">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">بحث</button>
                </form>
            </div>

            <!-- نتائج البحث -->
            <div class="search-results">
                <h2>نتائج البحث 
                    <?php if (!empty($search_query)): ?>
                        لـ "<?php echo htmlspecialchars($search_query); ?>"
                    <?php endif; ?>
                    <?php if (!empty($search_tag)): ?>
                        في الوسم "<?php echo htmlspecialchars($search_tag); ?>"
                    <?php endif; ?>
                </h2>
                
                <?php if (empty($notes)): ?>
                    <div class="empty-state">
                        <p>لا توجد نتائج للبحث</p>
                    </div>
                <?php else: ?>
                    <div class="notes-grid">
                        <?php foreach ($notes as $note): ?>
                            <div class="note-card">
                                <div class="note-header">
                                    <h3 class="note-title"><?php echo htmlspecialchars($note['title']); ?></h3>
                                </div>
                                <div class="note-content">
                                    <?php echo nl2br(htmlspecialchars($note['content'])); ?>
                                </div>
                                
                                <!-- عرض الوسوم -->
                                <?php if ($note['tags']): ?>
                                    <div class="note-tags">
                                        <?php 
                                        $tags = json_decode($note['tags'], true);
                                        foreach ($tags as $tag): 
                                        ?>
                                            <span class="tag"><?php echo htmlspecialchars($tag); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="note-footer">
                                    <span class="note-date">
                                        <?php echo date('Y-m-d H:i', strtotime($note['updated_at'])); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>