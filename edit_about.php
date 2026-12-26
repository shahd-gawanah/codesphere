<?php
error_reporting(E_ALL & ~E_NOTICE);
session_start();
require_once 'includes/db.php';

// التحقق من صلاحيات الأدمن
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$success_msg = "";

// معالجة الحفظ والتحديث (بدون الاحتفاظ بالقديم، يقبل القيم الفارغة مباشرة)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_about'])) {
    
    // استقبال القيمة كما هي (سواء كانت نصاً أو فارغة)
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    // تحقق هل يوجد سجل مسبقاً أم لا
    $check = $pdo->query("SELECT COUNT(*) FROM about_page")->fetchColumn();

    if ($check > 0) {
        $stmt = $pdo->prepare("UPDATE about_page SET title = ?, content = ? WHERE id = 1");
        $stmt->execute([$title, $content]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO about_page (title, content) VALUES (?, ?)");
        $stmt->execute([$title, $content]);
    }
    
    $success_msg = "تم حفظ التغييرات بنجاح!";
}

// جلب البيانات الحالية لعرضها في الحقول
$stmt = $pdo->query("SELECT * FROM about_page LIMIT 1");
$about = $stmt->fetch(PDO::FETCH_ASSOC);

require_once 'includes/header.php';
?>

<div class="main-container" style="max-width: 800px; margin: 50px auto; padding: 0 20px;">
    <div class="glow-section tech-bg-1 p-4"
        style="background: rgba(30, 41, 59, 0.85); padding: 30px; border-radius: 16px; border: 1px solid rgba(255,255,255,0.1);">

        <div style="margin-bottom: 25px; text-align: right;">
            <a href="dashboard.php"
                style="color: #38bdf8 !important; background: rgba(56, 189, 248, 0.1); padding: 8px 16px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 1px solid rgba(56, 189, 248, 0.2); font-weight: bold;">
                <i class="fas fa-arrow-right"></i> العودة لوحة التحكم
            </a>
        </div>

        <h3 style="color: #38bdf8; margin-bottom: 20px;">
            <i class="fas fa-edit"></i> تعديل محتوى "من نحن"
        </h3>

        <?php if (!empty($success_msg)): ?>
        <div
            style="background: rgba(16, 185, 129, 0.2); color: #34d399; padding: 12px; border-radius: 8px; margin-bottom: 20px; border: 1px solid rgba(52, 211, 153, 0.3);">
            <?= $success_msg; ?>
        </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #94a3b8;">العنوان:</label>
                <!-- بدون required لتسمح بالإرسال فارغاً -->
                <input type="text" name="title" value="<?= htmlspecialchars($about['title'] ?? ''); ?>"
                    style="width: 100%; padding: 12px; border-radius: 8px; background: #1e293b; border: 1px solid #475569; color: #fff;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #94a3b8;">المحتوى:</label>
                <!-- بدون required لتسمح بالإرسال فارغاً -->
                <textarea name="content" rows="8"
                    style="width: 100%; padding: 12px; border-radius: 8px; background: #1e293b; border: 1px solid #475569; color: #fff; line-height: 1.8;"><?= htmlspecialchars($about['content'] ?? ''); ?></textarea>
            </div>

            <button type="submit" name="update_about" class="btn-gradient btn-custom-size"
                style="cursor: pointer; padding: 10px 25px; border-radius: 8px; border: none; font-weight: bold;">
                حفظ التغييرات
            </button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>