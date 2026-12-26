<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// استخدام المسار المطلق لضمان عمله بسلاسة على كافة الأجهزة والشبكات
require_once __DIR__ . '/includes/db.php';
// التحقق مما إذا كان المستخدم قد قام بإدخال كلمة في البحث
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($search)) {
    // استعلام البحث باستخدام LIKE لجلب الدورات التي تتطابق مع كلمة البحث
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE title LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$search%"]);
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // جلب جميع الدورات إذا لم يتم البحث عن شيء
    $stmt = $pdo->query("SELECT * FROM courses ORDER BY id DESC");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeSphere - الرئيسية</title>

    <!-- ربط ملفات الـ CSS والـ Icons الأساسية -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- ملف الـ CSS المخصص للمشروع -->
    <link rel="stylesheet" href="assets/css/style.css?v=2.2">

    <!-- ملفات الـ JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="assets/js/main.js" defer></script>
</head>

<body>

    <!-- تضمين الهيدر العلوي للموقع -->
    <?php if(file_exists(__DIR__ . '/includes/header.php')) include __DIR__ . '/includes/header.php'; ?>

    <!-- حاوية عريضة ومتناسقة مع الهيدر -->
    <div class="main-container">
        <h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 1.5rem; color: var(--text-main);">جميع الدورات
            المتاحة</h2>

        <!-- شبكة العرض بـ 4 أعمدة ثابتة ومتساوية -->
        <div class="courses-grid">
            <?php if (!empty($courses)): ?>
            <?php foreach ($courses as $course): ?>
            <div class="custom-card course-card">
                <div class="card-img-wrapper">
                    <img src="<?= htmlspecialchars($course['image'] ?? 'assets/images/default.png'); ?>"
                        alt="صورة الكورس">
                </div>
                <div class="card-body-custom">
                    <h3 class="card-title-custom"><?= htmlspecialchars($course['title']); ?></h3>
                    <p class="card-desc-custom">
                        <?= htmlspecialchars(substr($course['intro'] ?? $course['description'] ?? 'شرح تفصيلي للمفاهيم البرمجية الحديثة.', 0, 90)); ?>...
                    </p>
                    <a href="course.php?id=<?= $course['id']; ?>" class="btn-gradient">عرض الدورة ←</a>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="alert alert-warning d-inline-block px-4 py-3 shadow-sm" role="alert"
                    style="font-size: 1.1rem; font-weight: 600; background-color: rgba(56, 189, 248, 0.1); border: 1px solid rgba(56, 189, 248, 0.3); color: #38bdf8; border-radius: 12px;">
                    <i class="bi bi-exclamation-circle me-2"></i> لا توجد دورات مطابقة لبحثك.
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- تضمين الفوتر -->
    <?php if(file_exists(__DIR__ . '/includes/footer.php')) include __DIR__ . '/includes/footer.php'; ?>

</body>

</html>