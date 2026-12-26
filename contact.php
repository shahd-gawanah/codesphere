<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeSphere - تواصل معنا</title>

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

    <!-- الحاوية الخاصة بصفحة تواصل معنا -->
    <div class="about-container">

        <!-- زر العودة للرئيسية في الأعلى -->
        <div class="contact-back-wrapper">
            <a href="index.php" class="back-home-link">
                <i class="bi bi-arrow-right"></i> العودة للرئيسية
            </a>
        </div>

        <!-- بطاقة محتوى التواصل -->
        <div class="about-card-custom">
            <h2 class="about-page-title"><i class="bi bi-headset"></i> تواصل معنا</h2>

            <!-- وصف الصفحة -->
            <p class="text-light opacity-75 fs-6 mb-4 text-center" style="line-height: 1.8;">
                نحن هنا لمساعدتك! إذا كان لديك أي استفسار أو اقتراح، فلا تتردد في مراسلتنا عبر القنوات أدناه.
            </p>

            <!-- قنوات الاتصال الحيوية والتفاعلية -->
            <div class="mb-5">
                <h5 class="text-info fw-bold mb-3 fs-5"><i class="bi bi-share-fill me-2"></i> قنوات الاتصال</h5>
                <div class="d-flex flex-column gap-3">

                    <!-- البريد الإلكتروني -->
                    <a href="mailto:support@codesphere.com" class="contact-channel-card">
                        <div class="icon-box bg-info bg-opacity-10 text-info">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div class="channel-info">
                            <span class="channel-title">البريد الإلكتروني</span>
                            <span class="channel-value">support@codesphere.com</span>
                        </div>
                        <i class="bi bi-chevron-left arrow-icon"></i>
                    </a>

                    <!-- مشروع GitHub -->
                    <a href="https://github.com/codesphere-project" target="_blank" class="contact-channel-card">
                        <div class="icon-box bg-light bg-opacity-10 text-light">
                            <i class="bi bi-github"></i>
                        </div>
                        <div class="channel-info">
                            <span class="channel-title">مشروع المنصة (GitHub)</span>
                            <span class="channel-value">github.com/codesphere-project</span>
                        </div>
                        <i class="bi bi-chevron-left arrow-icon"></i>
                    </a>

                    <!-- دعم Telegram -->
                    <a href="https://t.me/codesphere_support" target="_blank" class="contact-channel-card">
                        <div class="icon-box bg-info bg-opacity-10 text-info">
                            <i class="bi bi-telegram"></i>
                        </div>
                        <div class="channel-info">
                            <span class="channel-title">الدعم الفني (Telegram)</span>
                            <span class="channel-value">t.me/codesphere_support</span>
                        </div>
                        <i class="bi bi-chevron-left arrow-icon"></i>
                    </a>

                </div>
            </div>
            <!-- نموذج إرسال رسالة -->
            <form action="" method="POST" class="contact-form-fixed">
                <h5 style="color: #38bdf8; font-size: 1.1rem; margin-bottom: 15px; font-weight: 700;">أرسل لنا رسالة
                </h5>

                <div class="mb-3">
                    <label for="name" class="form-label">الاسم الكامل</label>
                    <input type="text" class="form-control" id="name" placeholder="أدخل اسمك الكامل..." required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">البريد الإلكتروني</label>
                    <input type="email" class="form-control" id="email" placeholder="@gmail.com" required>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">الرسالة</label>
                    <textarea class="form-control" id="message" rows="4" placeholder="اكتب رسالتك أو استفسارك هنا..."
                        required></textarea>
                </div>

                <button type="submit" class="btn-gradient w-100 py-2 mt-2"
                    style="border: none; border-radius: 10px; font-weight: 600;">إرسال الرسالة</button>
            </form>
        </div>
    </div>

    <!-- تضمين الفوتر -->
    <?php if(file_exists('includes/footer.php')) include 'includes/footer.php'; ?>

</body>

</html>