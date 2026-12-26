<?php
require_once 'includes/db.php';

// جلب بيانات صفحة "من نحن" من قاعدة البيانات
$stmt = $pdo->query("SELECT * FROM about_page LIMIT 1");
$about = $stmt->fetch(PDO::FETCH_ASSOC);

// النصوص الافتراضية
$default_title = "من نحن";
$default_content = "مرحباً بكم في منصة CodeSphere، وجهتكم الأولى لتعلم البرمجة وتطوير الويب باحترافية وسهولة.\n\nنؤمن في CodeSphere بأن البرمجة هي لغة المستقبل، وهدفنا الرئيسي هو تمكين الطلاب والمبرمجين الطموحين من بناء أساس قوي ومستدام في عالم التكنولوجيا والبرمجة من الصفر وحتى الاحتراف.\n\nنقدم كورسات تعليمية شاملة ومصممة بعناية لتغطي أحدث التقنيات وأدوات الويب، مع التركيز على الجانب التطبيقي والمشاريع العملية لضمان جاهزيتك لسوق العمل. انضم إلينا اليوم وابدأ رحلتك في صناعة المستقبل الرقمي!";

$title = !empty($about['title']) ? $about['title'] : $default_title;
if ($title == "عن منصة CodeSphere") { $title = "من نحن"; }

$content = !empty($about['content']) ? $about['content'] : $default_content;

// تقسيم النص إلى فقرات بناءً على الأسطر الفارغة لتلوين كل فقرة بشكل مستقل
$paragraphs = array_filter(explode("\n\n", $content));
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title); ?> - CodeSphere</title>
    <!-- ربط مكتبة الأيقونات والخطوط -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- ربط ملف الـ CSS الخارجي -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="about-container">
        <!-- زر العودة للرئيسية في الأعلى بنفس تنسيق صفحة تواصل معنا -->
        <div class="contact-back-wrapper">
            <a href="index.php" class="back-home-link">
                <i class="fas fa-arrow-right"></i> العودة للرئيسية
            </a>
        </div>

        <!-- بطاقة المحتوى -->
        <div class="about-card-custom">
            <h1 class="about-page-title">
                <i class="fas fa-info-circle"></i> <?= htmlspecialchars($title); ?>
            </h1>

            <div class="about-page-content">
                <?php 
                $index = 0;
                foreach ($paragraphs as $para) {
                    $index++;
                    echo '<p class="about-para para-' . $index . '">' . nl2br(htmlspecialchars(trim($para))) . '</p>';
                }
                ?>
            </div>
        </div>

    </div>

</body>

</html>