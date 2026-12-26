<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeSphere</title>

    <!-- Bootstrap RTL CSS & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- ملف الـ CSS المخصص للمشروع -->
    <link rel="stylesheet" href="assets/css/style.css?v=2.4">

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    <!-- ملف الجافاسكريبت الخاص بالتحقق من الإدخالات (مربوط جاهز) -->
    <script src="assets/js/main.js" defer></script>

    <style>
    /* تحكم واضح ومضمون بإظهار وإخفاء القائمة في الشاشات الصغيرة */
    @media (max-width: 1199.98px) {
        #navbarNav:not(.is-open) {
            display: none !important;
        }

        #navbarNav.is-open {
            display: block !important;
        }
    }
    </style>
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-xl navbar-dark bg-dark py-3 shadow-sm custom-navbar" dir="rtl">
        <div class="container-fluid container">
            <!-- الشعار -->
            <a class="navbar-brand fw-bold fs-4 text-white ms-3" href="index.php">CodeSphere</a>

            <!-- زر القائمة للشاشات الصغيرة (بدون data-bs-toggle لمنع التعارض) -->
            <button id="navbarToggler" class="navbar-toggler border-0 shadow-none text-white fs-3 lh-1 px-2"
                type="button" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span id="togglerIcon"><i class="bi bi-list"></i></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between mt-3 mt-xl-0" id="navbarNav">
                <!-- روابط التنقل -->
                <ul class="navbar-nav mb-2 mb-xl-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : ''; ?>"
                            href="index.php">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'about.php') ? 'active' : ''; ?>" href="about.php">من
                            نحن</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'contact.php') ? 'active' : ''; ?>"
                            href="contact.php">تواصل معنا</a>
                    </li>
                </ul>

                <!-- صندوق البحث -->
                <form class="d-flex mx-auto my-2 my-xl-0 col-12 col-xl-4 search-form-nav" action="index.php"
                    method="GET">
                    <div class="input-group search-box-wrapper w-100">
                        <input class="form-control" type="search" name="search" placeholder="ابحث عن دورة..."
                            aria-label="Search" value="<?= htmlspecialchars($_GET['search'] ?? ''); ?>">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-search"></i> بحث
                        </button>
                    </div>
                </form>

                <!-- أزرار المستخدم -->
                <div class="d-flex flex-column flex-xl-row gap-2 mt-3 mt-xl-0 align-xl-center">
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="dashboard.php" class="btn btn-outline-light btn-sm text-nowrap">لوحة التحكم</a>
                    <?php endif; ?>
                    <a href="profile.php" class="btn btn-outline-light btn-sm text-nowrap">الملف الشخصي</a>
                    <a href="logout.php" class="btn btn-danger btn-sm text-nowrap">خروج</a>
                    <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light btn-sm text-nowrap">تسجيل الدخول</a>
                    <a href="register.php" class="btn btn-primary btn-sm text-nowrap">حساب جديد</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const toggler = document.getElementById("navbarToggler");
        const navCollapse = document.getElementById("navbarNav");
        const togglerIcon = document.getElementById("togglerIcon");
        if (!toggler || !navCollapse || !togglerIcon) return;

        function syncMenuState(isOpen) {
            navCollapse.classList.toggle("is-open", isOpen);
            navCollapse.classList.toggle("show", isOpen);
            navCollapse.classList.remove("collapsing");
            navCollapse.style.height = "";
            toggler.setAttribute("aria-expanded", isOpen ? "true" : "false");
            togglerIcon.innerHTML = isOpen ?
                '<i class="bi bi-x-lg"></i>' :
                '<i class="bi bi-list"></i>';
        }

        syncMenuState(false);

        toggler.addEventListener("click", function(e) {
            e.preventDefault();
            e.stopPropagation();
            const currentlyOpen = navCollapse.classList.contains("is-open");
            syncMenuState(!currentlyOpen);
        });
    });
    </script>

    <div class="container main-container my-4">