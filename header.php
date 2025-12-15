<?php
// بدء الجلسة إذا لم تكن بدأت
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التحقق إذا كان المستخدم مسجل الدخول
$isLoggedIn = isset($_SESSION['user_id']);
$userEmail = $isLoggedIn ? $_SESSION['user_email'] : '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php 
        if (isset($pageTitle)) {
            echo htmlspecialchars($pageTitle) . " - ";
        }
        ?>NoteBox
    </title>
    <meta name="description" content="منصة NoteBox لإدارة الملاحظات الشخصية بشكل آمن وسهل">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
    
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- خلفية متحركة -->
    <div class="background-animation">
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
        <div class="floating-shape shape-3"></div>
    </div>

    <!-- شريط التنقل -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <!-- الشعار -->
                <a href="<?php echo $isLoggedIn ? 'dashboard.php' : 'index.php'; ?>" class="logo">
                    <i class="fas fa-sticky-note"></i>
                    NoteBox
                </a>
                

                <!-- قائمة التنقل -->
                <nav class="nav-menu">
                    <?php if ($isLoggedIn): ?>
                        <!-- مستخدم مسجل الدخول -->
                        <div class="nav-links">
                            <a href="dashboard.php" class="nav-link">
                                <i class="fas fa-home"></i>
                                الرئيسية
                            </a>
                            <a href="search.php" class="nav-link">
                                <i class="fas fa-search"></i>
                                البحث
                            </a>
                        </div>
                        
                        <div class="user-section">
                            <div class="user-info">
                                <i class="fas fa-user-circle"></i>
                                <span class="user-email"><?php echo htmlspecialchars($userEmail); ?></span>
                            </div>
                            <a href="logout.php" class="btn btn-secondary btn-sm">
                                <i class="fas fa-sign-out-alt"></i>
                                تسجيل الخروج
                            </a>
                        </div>
                    <?php else: ?>
                        <!-- زائر -->
                        <div class="nav-links">
                            <a href="login.php" class="nav-link">
                                <i class="fas fa-sign-in-alt"></i>
                                تسجيل الدخول
                            </a>
                            <a href="register.php" class="btn btn-primary btn-sm">
                                <i class="fas fa-user-plus"></i>
                                إنشاء حساب
                            </a>
                        </div>
                    <?php endif; ?>
                </nav>

                <!-- زر القائمة للموبايل -->
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- القائمة الجانبية للموبايل -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-header">
            <span>القائمة</span>
            <button class="mobile-menu-close" id="mobileMenuClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="mobile-menu-content">
            <?php if ($isLoggedIn): ?>
                <a href="dashboard.php" class="mobile-nav-link">
                    <i class="fas fa-home"></i>
                    الرئيسية
                </a>
                <a href="search.php" class="mobile-nav-link">
                    <i class="fas fa-search"></i>
                    البحث
                </a>
                <div class="mobile-user-info">
                    <i class="fas fa-user-circle"></i>
                    <?php echo htmlspecialchars($userEmail); ?>
                </div>
                <a href="logout.php" class="mobile-nav-link logout">
                    <i class="fas fa-sign-out-alt"></i>
                    تسجيل الخروج
                </a>
            <?php else: ?>
                <a href="login.php" class="mobile-nav-link">
                    <i class="fas fa-sign-in-alt"></i>
                    تسجيل الدخول
                </a>
                <a href="register.php" class="mobile-nav-link">
                    <i class="fas fa-user-plus"></i>
                    إنشاء حساب
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- المحتوى الرئيسي -->
    <main class="main">