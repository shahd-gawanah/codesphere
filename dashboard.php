<?php
error_reporting(E_ALL & ~E_NOTICE);
session_start();
require_once 'includes/db.php';

// 1. التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. التحقق من صلاحية الأدمن
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

require_once 'includes/header.php';
?>

<div class="main-container">
    <div class="glow-section tech-bg-1 my-4">
        <h2><i class="bi bi-gear-fill dashboard-main-icon"></i> لوحة التحكم</h2>
        <p class="course-description-text mb-4">
            مرحباً بكِ، <strong><?= htmlspecialchars($_SESSION['username'] ?? 'مستخدم') ?></strong>!
        </p>

        <!-- صندوق إدارة النظام بدون أي بوردر داخلي -->
        <div class="system-admin-box">
            <div class="system-admin-info">
                <h5 class="system-admin-title">
                    <i class="bi bi-shield-lock-fill system-icon"></i> إدارة النظام والتحكم
                </h5>
                <p class="text-muted mb-0">إدارة المستخدمين، الكورسات، وإضافة محتوى جديد للمنصة.</p>
            </div>

            <div class="dashboard-actions-group">
                <a href="manage_users.php" class="btn-custom-size">
                    <i class="bi bi-people-fill btn-icon"></i> إدارة المستخدمين
                </a>
                <a href="manage_courses.php" class="btn-custom-size">
                    <i class="bi bi-journal-bookmark-fill btn-icon"></i> إدارة الكورسات
                </a>
                <a href="add_course.php" class="btn-custom-size">
                    <i class="bi bi-plus-circle-fill btn-icon"></i> إضافة كورس جديد
                </a>
                <a href="edit_about.php" class="btn-custom-size">
                    <i class="bi bi-info-circle-fill btn-icon"></i> إدارة من نحن
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>