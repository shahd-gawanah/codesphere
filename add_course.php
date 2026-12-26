<?php
session_start();
require_once 'includes/db.php';

// 1. التحقق من تسجيل الدخول وصلاحية الأدمن
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $image = trim($_POST['image']);

    if (!empty($title)) {
        $stmt = $pdo->prepare("INSERT INTO courses (title, description, image) VALUES (?, ?, ?)");
        $stmt->execute([$title, $description, $image]);
        header("Location: manage_courses.php");
        exit();
    } else {
        $msg = "عنوان الكورس مطلوب!";
    }
}

require_once 'includes/header.php';
?>

<div class="main-container">
    <div class="glow-section tech-bg-2 my-4" style="max-width: 700px; margin: auto;">

        <!-- زر العودة لإدارة الكورسات -->
        <div style="margin-bottom: 25px; text-align: right;">
            <a href="manage_courses.php"
                style="color: #38bdf8 !important; background: rgba(56, 189, 248, 0.1); padding: 8px 16px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 1px solid rgba(56, 189, 248, 0.2); font-weight: bold;">
                <i class="fas fa-arrow-right"></i> العودة لإدارة الكورسات
            </a>
        </div>

        <h2><span class="section-icon">✨</span> إضافة كورس جديد</h2>

        <?php if (!empty($msg)): ?>
        <div class="alert-danger"><?= $msg; ?></div>
        <?php endif; ?>

        <form action="add_course.php" method="POST">
            <div class="form-group mb-3">
                <label class="rating-label-text">عنوان الكورس:</label>
                <input type="text" name="title" required class="form-input"
                    placeholder="مثال: احتراف تطوير واجهات المستخدم...">
            </div>
            <div class="form-group mb-3">
                <label class="rating-label-text">رابط الصورة (Image URL):</label>
                <input type="text" name="image" class="form-input" placeholder="https://images.unsplash.com/...">
            </div>
            <div class="form-group mb-4">
                <label class="rating-label-text">تفاصيل ومحتوى الكورس:</label>
                <textarea name="description" rows="5" class="form-textarea"
                    placeholder="اكتب نبذة تفصيلية عن محاور الكورس..."></textarea>
            </div>
            <button type="submit" class="btn-gradient w-100">حفظ ونشر الكورس</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>