<?php
$pageTitle = "لوحة التحكم";
require_once 'includes/header.php';
?>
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

// جلب الملاحظات
$query = "SELECT * FROM notes WHERE user_id = ? ORDER BY updated_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute([$user['id']]);
$notes = $stmt->fetchAll();

// معالجة حذف الملاحظة
if (isset($_POST['delete_note'])) {
    $note_id = $_POST['note_id'];
    $delete_query = "DELETE FROM notes WHERE id = ? AND user_id = ?";
    $delete_stmt = $conn->prepare($delete_query);
    $delete_stmt->execute([$note_id, $user['id']]);
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - NoteBox</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <!-- الشريط العلوي -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="logo">📝 NoteBox</h1>
                <div class="user-menu">
                    <span class="user-email">مرحباً، <?php echo $user['email']; ?></span>
                    <a href="logout.php" class="btn btn-secondary">تسجيل الخروج</a>
                </div>
            </div>
        </div>
    </header>

    <!-- المحتوى الرئيسي -->
    <main class="main">
        <div class="container">
            <!-- إحصائيات سريعة -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>إجمالي الملاحظات</h3>
                    <p class="stat-number"><?php echo count($notes); ?></p>
                </div>
                <div class="stat-card">
                    <h3>آخر تحديث</h3>
                    <p class="stat-number">
                        <?php 
                        if (!empty($notes)) {
                            echo date('Y-m-d', strtotime($notes[0]['updated_at']));
                        } else {
                            echo "لا توجد";
                        }
                        ?>
                    </p>
                </div>
            </div>

            <!-- شريط الإجراءات -->
            <div class="action-bar">
                <button onclick="openModal('createNoteModal')" class="btn btn-primary">
                    ➕ إنشاء ملاحظة جديدة
                </button>
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="ابحث في ملاحظاتك..." class="form-input">
                </div>
            </div>

            <!-- شبكة الملاحظات -->
            <!-- شبكة الملاحظات -->
<div class="notes-grid" id="notesGrid">
    <?php if (empty($notes)): ?>
        <div class="empty-state">
            <h2>لا توجد ملاحظات بعد</h2>
            <p>ابدأ بإنشاء ملاحظتك الأولى!</p>
            <button onclick="openModal('createNoteModal')" class="btn btn-primary">
                إنشاء ملاحظة جديدة
            </button>
        </div>
    <?php else: ?>
        <?php foreach ($notes as $note): ?>
            <div class="note-card" data-note-id="<?php echo $note['id']; ?>">
                <div class="note-header">
                    <h3 class="note-title"><?php echo htmlspecialchars($note['title']); ?></h3>
                    <div class="note-actions">
                        <button onclick="editNote(<?php echo $note['id']; ?>)" class="btn-icon" title="تعديل">
                            ✏️
                        </button>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="note_id" value="<?php echo $note['id']; ?>">
                            <button type="submit" name="delete_note" class="btn-icon" title="حذف" 
                                    onclick="return confirm('هل أنت متأكد من حذف هذه الملاحظة؟')">
                                🗑️
                            </button>
                        </form>
                    </div>
                </div>
                <div class="note-content">
                    <?php 
                    $content = htmlspecialchars($note['content']);
                    if (strlen($content) > 150) {
                        echo substr($content, 0, 150) . '...';
                    } else {
                        echo $content;
                    }
                    ?>
                </div>
                
                <!-- عرض الوسوم -->
                <?php if ($note['tags']): ?>
                    <div class="note-tags">
                        <?php 
                        $tags = json_decode($note['tags'], true);
                        if (is_array($tags)) {
                            foreach ($tags as $tag): 
                        ?>
                            <span class="tag"><?php echo htmlspecialchars($tag); ?></span>
                        <?php 
                            endforeach;
                        }
                        ?>
                    </div>
                <?php endif; ?>
                
                <div class="note-footer">
                    <span class="note-date">
                        <?php echo date('Y-m-d H:i', strtotime($note['updated_at'])); ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
        </div>
    </main>

    <!-- مودال إنشاء ملاحظة -->
<div id="createNoteModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>إنشاء ملاحظة جديدة</h2>
            <button onclick="closeModal('createNoteModal')" class="btn-close">×</button>
        </div>
        <form method="POST" action="save_note.php">
            <div class="modal-body">
                <div class="form-group">
                    <label for="note_title" class="form-label">عنوان الملاحظة</label>
                    <input type="text" id="note_title" name="title" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="note_content" class="form-label">المحتوى</label>
                    <textarea id="note_content" name="content" class="form-input form-textarea" rows="6"></textarea>
                </div>
                
                <!-- إضافة الوسوم -->
                <div class="form-group">
                    <label class="form-label">الوسوم</label>
                    <div class="tags-input-container">
                        <div id="selectedTags" class="selected-tags"></div>
                        <input type="text" id="tagInput" class="form-input" placeholder="أضف وسوماً...">
                        <div id="tagSuggestions" class="tag-suggestions"></div>
                    </div>
                    <input type="hidden" name="tags" id="hiddenTags">
                </div>
                
                <input type="hidden" name="action" value="create">
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeModal('createNoteModal')" class="btn btn-secondary">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ الملاحظة</button>
            </div>
        </form>
    </div>
</div>

    <!-- مودال تعديل الملاحظة -->
    <div id="editNoteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>تعديل الملاحظة</h2>
                <button onclick="closeModal('editNoteModal')" class="btn-close">×</button>
            </div>
            <form method="POST" action="save_note.php" id="editNoteForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_note_title" class="form-label">عنوان الملاحظة</label>
                        <input type="text" id="edit_note_title" name="title" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_note_content" class="form-label">المحتوى</label>
                        <textarea id="edit_note_content" name="content" class="form-input form-textarea" rows="6"></textarea>
                    </div>
                    <!-- إضافة الوسوم في التحرير -->
                    <div class="form-group">
                        <label class="form-label">الوسوم</label>
                        <div class="tags-input-container">
                            <div id="editSelectedTags" class="selected-tags"></div>
                            <input type="text" id="editTagInput" class="form-input" placeholder="أضف وسوماً...">
                            <div id="editTagSuggestions" class="tag-suggestions"></div>
                        </div>
                        <input type="hidden" name="tags" id="editHiddenTags">
                    </div>
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="note_id" id="edit_note_id">
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeModal('editNoteModal')" class="btn btn-secondary">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>

        <!-- مودال عرض الملاحظة الكاملة -->
    <div id="viewNoteModal" class="modal">
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h2 id="view_note_title">عنوان الملاحظة</h2>
                <button onclick="closeModal('viewNoteModal')" class="btn-close">×</button>
            </div>
            <div class="modal-body">
                <div class="note-meta">
                    <span id="view_note_date" class="note-date"></span>
                    <div class="note-actions-inline">
                        <button onclick="editCurrentNote()" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i>
                            تعديل
                        </button>
                        <button onclick="deleteCurrentNote()" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                            حذف
                        </button>
                    </div>
                </div>
                
                <div class="note-content-full">
                    <div id="view_note_content" class="note-content-text"></div>
                </div>
                
                <div id="view_note_tags" class="note-tags-full"></div>
            </div>
            <div class="modal-footer">
                <button onclick="closeModal('viewNoteModal')" class="btn btn-secondary">إغلاق</button>
            </div>
        </div>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>
<?php require_once 'includes/footer.php'; ?>