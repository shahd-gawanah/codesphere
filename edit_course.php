<?php
session_start();
require_once 'includes/db.php';

// حماية الصفحة للأدمن فقط
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$error = "";
$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// جلب بيانات الكورس المحدد
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    header("Location: manage_courses.php");
    exit();
}

// معالجة تحديث البيانات للأجزاء الأربعة
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $image = trim($_POST['image']);
    $code_example = trim($_POST['code_example']);
    $external_sources = trim($_POST['external_sources']);

    if (!empty($title)) {
        $updateStmt = $pdo->prepare("UPDATE courses SET title = ?, description = ?, image = ?, code_example = ?, external_sources = ? WHERE id = ?");
        $updateStmt->execute([$title, $description, $image, $code_example, $external_sources, $course_id]);
        
        header("Location: manage_courses.php");
        exit();
    } else {
        $error = "عنوان الكورس مطلوب!";
    }
}

require_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل الكورس</title>
</head>

<body>

    <div class="main-container">
        <div class="glow-section tech-bg-3 my-4" style="max-width: 800px; margin: auto;">

            <!-- زر العودة لوحة التحكم -->
            <div style="margin-bottom: 25px; text-align: right;">
                <a href="dashboard.php"
                    style="color: #38bdf8 !important; background: rgba(56, 189, 248, 0.1); padding: 8px 16px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 1px solid rgba(56, 189, 248, 0.2); font-weight: bold;">
                    <i class="fas fa-arrow-right"></i> العودة لوحة التحكم
                </a>
            </div>

            <h2><span class="section-icon">✏️</span> تعديل محتوى وأجزاء الكورس</h2>

            <?php if (!empty($error)): ?>
            <div class="alert-danger"><?= $error; ?></div>
            <?php endif; ?>

            <form action="edit_course.php?id=<?= $course_id; ?>" method="POST">
                <!-- معلومات أساسية -->
                <div class="form-group mb-3">
                    <label class="rating-label-text">عنوان الكورس:</label>
                    <input type="text" name="title" required class="form-input"
                        value="<?= htmlspecialchars($course['title']); ?>">
                </div>

                <div class="form-group mb-3">
                    <label class="rating-label-text">رابط الصورة (Image URL):</label>
                    <input type="text" name="image" class="form-input"
                        value="<?= htmlspecialchars($course['image']); ?>">
                </div>

                <!-- الجزء الأول -->
                <div class="form-group mb-3">
                    <label class="rating-label-text">الجزء الأول (تفاصيل ومحتوى الكورس):</label>
                    <textarea name="description" rows="4"
                        class="form-textarea"><?= htmlspecialchars($course['description'] ?? ''); ?></textarea>
                </div>

                <!-- الجزء الثاني -->
                <div class="form-group mb-3">
                    <label class="rating-label-text">الجزء الثاني (الأمثلة والأكواد العملية):</label>
                    <textarea name="code_example" rows="4" class="form-textarea"
                        placeholder="اكتب الأكواد أو الأمثلة البرمجية..."><?= htmlspecialchars($course['code_example'] ?? ''); ?></textarea>
                </div>

                <!-- الجزء الثالث -->
                <div class="form-group mb-4">
                    <label class="rating-label-text">الجزء الثالث (المصادر والمقترحات والروابط):</label>
                    <textarea name="external_sources" rows="3" class="form-textarea"
                        placeholder="روابط أو مصادر خارجية إضافية..."><?= htmlspecialchars($course['external_sources'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn-gradient w-100">حفظ التعديلات الشاملة</button>
            </form>
        </div>
    </div>

    <?php require_once 'includes/footer.php'; ?>

</body>

</html>