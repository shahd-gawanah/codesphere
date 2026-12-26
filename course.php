<?php
require_once 'includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 1;

// جلب تفاصيل الكورس المحدد من قاعدة البيانات
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    echo "<h2 style='text-align:center; margin-top:50px; font-family:Tahoma; color:#fff;'>عذراً، هذه الدورة غير موجودة.</h2>";
    exit;
}

$title = $course['title'];
$description = !empty($course['description']) ? $course['description'] : "تتناول هذه الدورة أحدث المفاهيم والممارسات البرمجية الأساسية لبناء وتطوير مشاريع رقمية قوية.";

// جلب الأمثلة البرمجية من قاعدة البيانات أو وضع الافتراضي حسب العنوان
$code_example = !empty($course['code_example']) ? $course['code_example'] : "// نموذج برمجي توضيحي لمفاهيم الكورس\nfunction initializeCourseProject() {\n    console.log('Welcome to Course: " . htmlspecialchars($title) . "');\n    return true;\n}\ninitializeCourseProject();";

if (empty($course['code_example'])) {
    if (strpos($title, 'جافا سكريبت') !== false || strpos($title, 'JavaScript') !== false || strpos($title, 'ES6') !== false) {
        $code_example = "// مثال عملي في جافا سكريبت\nconst calculateDiscount = (price) => {\n    let finalPrice = price - 20;\n    return finalPrice;\n};\nconsole.log(calculateDiscount(100));";
    } elseif (strpos($title, 'CSS') !== false) {
        $code_example = "/* تنسيق بطاقة مع تأثير التحول */\n.card {\n    background: #ffffff;\n    border-radius: 16px;\n    transition: all 0.4s ease;\n}";
    } elseif (strpos($title, 'HTML') !== false) {
        $code_example = "<!-- هيكلة صفحة HTML5 -->\n<header>\n    <h1>مرحباً بك في الكورس</h1>\n</header>";
    }
}

// جلب المصادر من قاعدة البيانات (الجزء الثالث)
$external_sources = $course['external_sources'] ?? '';

// معالجة حذف تعليق
if (isset($_GET['delete_comment'])) {
    $comment_id_to_delete = intval($_GET['delete_comment']);
    try {
        $pdo->prepare("DELETE FROM course_comments WHERE id = ? AND course_id = ?")->execute([$comment_id_to_delete, $id]);
    } catch (Exception $e) {}
    header("Location: course.php?id=" . $id);
    exit;
}

// جلب التعليقات من قاعدة البيانات
$comments = [];
try {
    $stmt_comm = $pdo->prepare("SELECT * FROM course_comments WHERE course_id = ? ORDER BY id DESC");
    $stmt_comm->execute([$id]);
    $comments = $stmt_comm->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $comments = [];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=2.2">
</head>

<body>

    <div class="course-page-container">

        <!-- القسم العلوي -->
        <div class="course-hero-grid">
            <div class="course-header-card">
                <div class="course-img-box">
                    <img src="<?= htmlspecialchars($course['image']); ?>" alt="صورة الكورس">
                </div>
                <h1 class="course-main-title"><?= htmlspecialchars($title); ?></h1>
                <div class="badges-row">
                    <span class="badge-tag">📊 المستوى: متاح للجميع</span>
                    <span class="badge-tag">⏱️ الحالة: معتمد</span>
                    <span class="badge-career">💼 يؤهل لسوق العمل</span>
                </div>
            </div>

            <div class="content-index">
                <h3>فهرس المحتوى</h3>
                <a href="#section1" class="index-item" onclick="setActive(this)"><span class="part-label">الجزء
                        الأول</span> تفاصيل ومحتوى الكورس</a>
                <a href="#section2" class="index-item" onclick="setActive(this)"><span class="part-label">الجزء
                        الثاني</span> الأمثلة والأكواد العملية</a>
                <a href="#section3" class="index-item" onclick="setActive(this)"><span class="part-label">الجزء
                        الثالث</span> مصادر إضافية</a>
                <a href="#section4" class="index-item" onclick="setActive(this)"><span class="part-label">الجزء
                        الرابع</span> تعليقات وآراء المتدربين</a>
                <a href="index.php" class="index-item back-btn">← الرجوع للقائمة الرئيسية</a>
            </div>
        </div>

        <!-- الجزء الأول: محتوى الكورس -->
        <div id="section1" class="course-section glow-section tech-bg-1">
            <h2><span class="section-icon">🎯</span> الجزء الأول: تفاصيل ومحتوى الكورس</h2>
            <p class="course-description-text"><?= nl2br(htmlspecialchars($description)); ?></p>
        </div>

        <!-- الجزء الثاني: الأمثلة البرمجية -->
        <div id="section2" class="course-section glow-section tech-bg-2">
            <h2><span class="section-icon">⚡</span> الجزء الثاني: نموذج وأمثلة برمجية</h2>
            <p>نموذج برمجي يوضح آلية التطبيق العملي ضمن هذا الكورس:</p>
            <div class="code-box">
                <pre><?= htmlspecialchars($code_example); ?></pre>
            </div>
        </div>

        <!-- الجزء الثالث: مصادر ومقترحات (بالتنسيق القديم والارتباط بقاعدة البيانات) -->
        <div id="section3" class="course-section glow-section external-links tech-bg-3">
            <h2><span class="section-icon">🔗</span> الجزء الثالث: مصادر ومقترحات</h2>
            <?php if (!empty($external_sources)): ?>
            <?= $external_sources; ?>
            <?php else: ?>
            <a href="https://www.udemy.com" target="_blank">منصة يوديمي (Udemy)</a>
            <a href="https://www.coursera.org" target="_blank">منصة كورسيرا (Coursera)</a>
            <a href="https://www.youtube.com" target="_blank">شروحات يوتيوب التقنية</a>
            <?php endif; ?>
        </div>

        <!-- الجزء الرابع: التعليقات والتقييمات -->
        <div id="section4" class="course-section glow-section tech-bg-4">
            <h2><span class="section-icon">💬</span> الجزء الرابع: تعليقات وآراء المتدربين</h2>

            <!-- قائمة التعليقات -->
            <div class="comments-list">
                <?php if (!empty($comments)): ?>
                <?php foreach ($comments as $comm): ?>
                <div class="comment-card">
                    <div class="comment-header">
                        <strong class="comment-user-name"><?= htmlspecialchars($comm['user_name']); ?></strong>
                        <div class="comment-rating-delete">
                            <span class="comment-stars"><?= str_repeat('⭐', intval($comm['rating'] ?? 1)); ?></span>
                            <a href="course.php?id=<?= $id; ?>&delete_comment=<?= $comm['id']; ?>" class="delete-btn"
                                onclick="return confirm('هل أنت متأكد من الحذف؟');">حذف</a>
                        </div>
                    </div>
                    <p class="comment-body-text"><?= htmlspecialchars($comm['comment_text']); ?></p>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <p class="no-comments-msg">لا توجد تعليقات حتى الآن. كن أول من يشارك برأيه!</p>
                <?php endif; ?>
            </div>

            <!-- نموذج إضافة تعليق -->
            <div class="add-comment-box">
                <h4 class="add-comment-title">أضف تقييمك ورأيك بعد حضور الكورس:</h4>
                <form action="add_comment.php" method="POST">
                    <input type="hidden" name="course_id" value="<?= $id; ?>">

                    <div class="rating-label-text">التقييم بالنجوم:</div>
                    <div class="star-rating">
                        <input type="radio" id="star5" name="rating" value="5" /><label for="star5">★</label>
                        <input type="radio" id="star4" name="rating" value="4" /><label for="star4">★</label>
                        <input type="radio" id="star3" name="rating" value="3" /><label for="star3">★</label>
                        <input type="radio" id="star2" name="rating" value="2" /><label for="star2">★</label>
                        <input type="radio" id="star1" name="rating" value="1" checked /><label for="star1">★</label>
                    </div>

                    <div class="form-group">
                        <input type="text" name="user_name" placeholder="اسم المتدرب..." required class="form-input">
                    </div>
                    <div class="form-group">
                        <textarea name="comment_text" rows="3" placeholder="اكتب تجربتك واستفادتك من الكورس..." required
                            class="form-textarea"></textarea>
                    </div>
                    <button type="submit" name="add_comment" class="btn-gradient">إرسال التعليق</button>
                </form>
            </div>
        </div>

    </div>

    <script>
    function setActive(element) {
        const items = document.querySelectorAll('.index-item');
        items.forEach(item => item.classList.remove('active'));
        element.classList.add('active');
    }
    </script>

</body>

</html>