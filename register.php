<?php
require_once 'includes/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // 1. التحقق من معايير اسم المستخدم (بدون مسافات، مسموح فقط بالحروف والأرقام و _ و .)
    if (!preg_match('/^[a-zA-Z0-9_.]+$/', $username)) {
        $errors[] = "اسم المستخدم يجب ألا يحتوي على مسافات، ويُسمح فقط بالحروف الإنجليزية، الأرقام، الشرطة السفلية (_) والنقطة (.).";
    }

    // 2. معالجة الحفظ عند عدم وجود أخطاء
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashedPassword]);
            header("Location: login.php?registered=1");
            exit;
        } catch (PDOException $e) {
            $errors[] = "اسم المستخدم أو البريد الإلكتروني مسجل بالفعل.";
        }
    }
}

// الهيدر بعد المعالجة، حتى يشتغل التحويل
require_once 'includes/header.php';
?>

<div class="row justify-content-center my-4">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm p-4">
            <h3 class="card-title text-center mb-4">إنشاء حساب جديد</h3>

            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <form action="register.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">اسم المستخدم</label>
                    <input type="text" name="username" class="form-control" pattern="[a-zA-Z0-9_.]+"
                        title="يُسمح فقط بالحروف الإنجليزية، الأرقام، الشرطة السفلية (_) والنقطة (.) بدون مسافات"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                    <div class="form-text" style="color:#F5F5F0 !important;">مسموح بالحروف والأرقام و (_) و (.) فقط بدون
                        مسافات.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">كلمة المرور</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="registerPassword" required class="form-input"
                            placeholder="ادخل كلمة المرور">
                        <button type="button" id="registerEye" class="toggle-password"
                            aria-label="إظهار/إخفاء كلمة المرور"></button>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">تسجيل الحساب</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function() {
    var input = document.getElementById('registerPassword');
    var btn = document.getElementById('registerEye');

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