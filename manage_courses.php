<?php
session_start();
require_once 'includes/db.php';

// 1. التحقق من تسجيل الدخول والصلاحية
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// معالجة حذف كورس
if (isset($_GET['delete_course'])) {
    $course_id = intval($_GET['delete_course']);
    $pdo->prepare("DELETE FROM courses WHERE id = ?")->execute([$course_id]);
    header("Location: manage_courses.php");
    exit();
}

// جلب جميع الكورسات من قاعدة البيانات
$courses = $pdo->query("SELECT * FROM courses ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';
?>

<div class="main-container">
    <div class="glow-section tech-bg-2 my-4">

        <!-- زر العودة لوحة التحكم -->
        <div style="margin-bottom: 25px; text-align: right;">
            <a href="dashboard.php"
                style="color: #38bdf8 !important; background: rgba(56, 189, 248, 0.1); padding: 8px 16px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 1px solid rgba(56, 189, 248, 0.2); font-weight: bold;">
                <i class="fas fa-arrow-right"></i> العودة لوحة التحكم
            </a>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h2><span class="section-icon">📚</span> إدارة الكورسات</h2>
            <a href="add_course.php" class="btn-gradient">➕ إضافة كورس جديد</a>
        </div>

        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>عنوان الكورس</th>
                        <th>الوصف المختصر</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($courses)): ?>
                    <?php foreach ($courses as $index => $course): ?>
                    <tr>
                        <td><?= $index + 1; ?></td>
                        <td><strong><?= htmlspecialchars($course['title']); ?></strong></td>
                        <td><?= htmlspecialchars(mb_substr($course['description'] ?? '', 0, 50)) . '...'; ?></td>
                        <td>
                            <a href="edit_course.php?id=<?= $course['id']; ?>" class="action-btn edit-btn">تعديل</a>
                            <a href="manage_courses.php?delete_course=<?= $course['id']; ?>"
                                class="action-btn delete-btn"
                                onclick="return confirm('هل أنت متأكد من حذف هذا الكورس؟');">حذف</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">لا توجد كورسات مضافة حتى الآن.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>