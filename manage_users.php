<?php
session_start();
require_once 'includes/db.php';

// 1. التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. التحقق من صلاحية الأدمن (إذا كان لديك حقل صلاحيات في قاعدة البيانات)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- باقي كود الـ HTML والـ header -->
    <?php
session_start();
require_once 'includes/db.php';

// (اختياري) التأكد من أن المستخدم مشرف (Admin) قبل السماح له بالدخول
// if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
//     header("Location: index.php");
//     exit;
// }

// معالجة حذف مستخدم عند الضغط على زر الحذف
if (isset($_GET['delete_user'])) {
    $user_id_to_delete = intval($_GET['delete_user']);
    try {
        $stmt_del = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt_del->execute([$user_id_to_delete]);
    } catch (Exception $e) {
        // في حال وجود خطأ في الحذف
    }
    header("Location: manage_users.php");
    exit;
}

// جلب جميع المستخدمين من قاعدة البيانات
$users = [];
try {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $users = [];
}
?>
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CodeSphere - إدارة المستخدمين</title>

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
    <?php if(file_exists('includes/header.php')) include 'includes/header.php'; ?>

    <!-- المحتوى الرئيسي للوحة إدارة المستخدمين -->
    <div style="margin-bottom: 25px; text-align: right;">
        <a href="dashboard.php"
            style="color: #38bdf8 !important; background: rgba(56, 189, 248, 0.1); padding: 8px 16px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 1px solid rgba(56, 189, 248, 0.2); font-weight: bold;">
            <i class="fas fa-arrow-right"></i> العودة لوحة التحكم
        </a>
    </div>

    <div class="card p-4 shadow-sm"
        style="background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1);">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0" style="background: transparent;">
                <thead>
                    <tr>
                        <th># ID</th>
                        <th>اسم المستخدم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الصلاحية</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <?= '<td>' . $user['id'] . '</td>' ?>
                        <?= '<td>' . htmlspecialchars($user['username'] ?? $user['name'] ?? 'مستخدم') . '</td>' ?>
                        <?= '<td>' . htmlspecialchars($user['email']) . '</td>' ?>
                        <td>
                            <span
                                class="badge <?= (isset($user['role']) && $user['role'] === 'admin') ? 'bg-danger' : 'bg-primary'; ?>">
                                <?= htmlspecialchars($user['role'] ?? 'user'); ?>
                            </span>
                        </td>
                        <td>
                            <a href="manage_users.php?delete_user=<?= $user['id']; ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">
                                <i class="bi bi-trash"></i> حذف
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">لا يوجد مستخدمين مسجلين حتى الآن.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    </div>

    <!-- تضمين الفوتر -->
    <?php if(file_exists('includes/footer.php')) include 'includes/footer.php'; ?>

</body>

</html>