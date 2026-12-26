<?php
session_start();
require_once 'includes/db.php';

$error = "";
$success = "";

// رسالة نجاح بعد إنشاء الحساب
if (isset($_GET['registered']) && $_GET['registered'] == '1') {
    $success = "تم إنشاء حسابك بنجاح! سجّلي الدخول الآن.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        // البحث عن المستخدم بالبريد الإلكتروني أو اسم المستخدم
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // التحقق من المستخدم وتوجيهه حسب الصلاحية
        if ($user && ($password === $user['password'] || password_verify($password, $user['password']))) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // حفظ الصلاحية

            if ($user['role'] === 'admin') {
                header("Location: dashboard.php");
                exit();
            } else {
                header("Location: index.php");
                exit();
            }
        } else {
            $error = "البيانات المدخلة غير صحيحة!";
            $success = ""; // لا نعرض رسالة النجاح مع الخطأ
        }
    } else {
        $error = "الرجاء إتمام جميع الحقول!";
        $success = "";
    }
}

require_once 'includes/header.php';
?>

<div class="main-container">
    <div class="glow-section tech-bg-1 my-4" style="max-width: 500px; margin: auto;">
        <h2><span class="section-icon">🔐</span> تسجيل الدخول </h2>

        <?php if (!empty($success)): ?>
        <div class="alert-success"><?= htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
        <div class="alert-danger"><?= $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group mb-3">
                <label class="rating-label-text">البريد الإلكتروني أو اسم المستخدم:</label>
                <input type="text" name="email" required class="form-input" placeholder="أدخل البريد أو اسم المستخدم">
            </div>

            <div class="form-group mb-4">
                <label class="rating-label-text">كلمة المرور:</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="loginPassword" required class="form-input"
                        placeholder="ادخل كلمة المرور">
                    <button type="button" id="loginEye" class="toggle-password"
                        aria-label="إظهار/إخفاء كلمة المرور"></button>
                </div>
            </div>

            <button type="submit" class="btn-gradient w-100">تسجيل الدخول</button>
        </form>
    </div>
</div>

<script>
(function() {
    var input = document.getElementById('loginPassword');
    var btn = document.getElementById('loginEye');

    var eyeOpen =
        '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    var eyeClosed =
        '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/><line x1="3" y1="3" x2="21" y2="21"/></svg>';

    btn.innerHTML = eyeOpen;

    btn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        if (input.type === 'password') {
            input.type = 'text';
            btn.innerHTML = eyeClosed;
        } else {
            input.type = 'password';
            btn.innerHTML = eyeOpen;
        }
    }, true);
})();
</script>

<?php require_once 'includes/footer.php'; ?>