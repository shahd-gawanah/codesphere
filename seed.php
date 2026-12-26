<?php
require_once 'includes/db.php';

try {
    $pdo->exec("SET foreign_key_checks = 0");
    $pdo->exec("TRUNCATE TABLE comments");
    $pdo->exec("TRUNCATE TABLE courses");
    $pdo->exec("SET foreign_key_checks = 1");

    // قائمة الـ 100 دورة مع ربط كل دورة بصورتها المحددة بدقة
    $courses_list = [
        // تطوير الواجهات الأمامية (Frontend)
        ['title' => 'احتراف HTML5 المتقدمة وتطوير الهيكلة', 'category' => 'تطوير الويب', 'image' => 'assets/images/HTML.avif'],
        ['title' => 'تصاميم CSS3 المتجاوبة والحديثة', 'category' => 'تطوير الويب', 'image' => 'assets/images/image(1).webp'],
        ['title' => 'أساسيات Flexbox و Grid باحترافية مطلقة', 'category' => 'تطوير الويب', 'image' => 'assets/images/image(2).webp'],
        ['title' => 'أسرار جافا سكريبت الحديثة ES6+ ومفاهيمها', 'category' => 'تطوير الويب', 'image' => 'assets/images/image(3).webp'],
        ['title' => 'التعامل المتقدم مع DOM والتفاعل الحي', 'category' => 'تطوير الويب', 'image' => 'assets/images/image(4).webp'],
        ['title' => 'بناء تطبيقات تفاعلية متكاملة بـ React.js', 'category' => 'تطوير الويب', 'image' => 'assets/images/image(5).webp'],
        ['title' => 'إدارة الحالة في React باستخدام Redux Toolkit', 'category' => 'تطوير الويب', 'image' => 'assets/images/image(6).webp'],
        ['title' => 'مقدمة في إطار العمل Vue.js لواجهات المستخدم', 'category' => 'تطوير الويب', 'image' => 'assets/images/image(7).webp'],
        ['title' => 'تطوير واجهات متقدمة باستخدام Angular Framework', 'category' => 'تطوير الويب', 'image' => 'assets/images/image.webp'],
        ['title' => 'TypeScript للمطورين وبناء أكواد آمنة وثابتة', 'category' => 'تطوير الويب', 'image' => 'assets/images/OIP (1).webp'],
        ['title' => 'تطوير تطبيقات الويب السريعة بـ Next.js', 'category' => 'تطوير الويب', 'image' => 'assets/images/OIP (2).webp'],
        ['title' => 'مكتبة Tailwind CSS لتصميم الواجهات العصرية', 'category' => 'تطوير الويب', 'image' => 'assets/images/OIP (3).webp'],
        ['title' => 'إطار العمل Bootstrap 5 لتصميم المواقع بسرعة', 'category' => 'تطوير الويب', 'image' => 'assets/images/OIP (4).webp'],
        ['title' => 'بناء تطبيقات الويب التقدمية PWA', 'category' => 'تطوير الويب', 'image' => 'assets/images/OIP (5).webp'],
        ['title' => 'تحسين محركات البحث SEO للمطورين التقنيين', 'category' => 'تطوير الويب', 'image' => 'assets/images/OIP (6).webp'],
        ['title' => 'مفاهيم Accessibility (أمان وسهولة الاستخدام)', 'category' => 'تطوير الويب', 'image' => 'assets/images/OIP (7).webp'],
        ['title' => 'رسوميات الويب المتحركة باستخدام CSS Animations', 'category' => 'تطوير الويب', 'image' => 'assets/images/OIP (8).webp'],
        ['title' => 'استخدام SASS و SCSS لهندسة ملفات CSS', 'category' => 'تطوير الويب', 'image' => 'assets/images/OIP (9).webp'],
        ['title' => 'اختبار الواجهات الأمامية عبر Cypress', 'category' => 'تطوير الويب', 'image' => 'assets/images/OIP (10).webp'],
        ['title' => 'مشروع عملي متكامل: بناء متجر إلكتروني بـ React', 'category' => 'تطوير الويب', 'image' => 'assets/images/OIP (11).webp'],

        // تطوير الخلفية وبرمجة السيرفر (Backend)
        ['title' => 'أساسيات لغة PHP من الصفر حتى الاحتراف', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (12).webp'],
        ['title' => 'البرمجة كائنية التوجه OOP في لغة PHP', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (13).webp'],
        ['title' => 'التعامل الآمن مع قواعد البيانات عبر PDO', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (14).webp'],
        ['title' => 'إطار العمل Laravel: الأساسيات والهيكل البرمجي', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (15).webp'],
        ['title' => 'بناء واجهات برمجة تطبيقات APIs في لارافل', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (16).webp'],
        ['title' => 'أساسيات Node.js وبناء الخوادم السريعة', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (17).webp'],
        ['title' => 'بناء تطبيقات الخلفية باستخدام Express.js', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (18).webp'],
        ['title' => 'تطوير السيرفرات بلغة C# و .NET Core', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (19).webp'],
        ['title' => 'أساسيات لغة Java لتطوير الأنظمة الضخمة', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (20).webp'],
        ['title' => 'إطار العمل Spring Boot للشركات والمؤسسات', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (21).webp'],
        ['title' => 'لغة Go (Golang) وبناء السيرفرات عالية الأداء', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (22).webp'],
        ['title' => 'تطوير الأنظمة السريعة باستخدام لغة Rust', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (23).webp'],
        ['title' => 'مصادقة المستخدمين باستخدام JWT و Sessions', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (24).webp'],
        ['title' => 'تأمين واجهات الويب وحماية ثغرات OWASP Top 10', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (25).webp'],
        ['title' => 'بناء هندسة الميكروسيرفيس Microservices Architecture', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (26).webp'],
        ['title' => 'التعامل مع بروتوكول WebSockets للاتصال الحي', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (27).webp'],
        ['title' => 'استخدام GraphQL بدلاً من REST APIs التقليدية', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (28).webp'],
        ['title' => 'اختبار الوحدات البرمجية Unit Testing في PHP', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (29).webp'],
        ['title' => 'إدارة الطوابير والمهام الخلفية Queue Management', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (30).webp'],
        ['title' => 'مشروع عملي متكامل: بناء نظام API شامل بـ Node.js', 'category' => 'برمجة السيرفر', 'image' => 'assets/images/OIP (31).webp'],

        // بايثون، الذكاء الاصطناعي وتطوير البيانات (AI & Data Science)
        ['title' => 'مدخل شامل إلى لغة Python البرمجية الشهيرة', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (32).webp'],
        ['title' => 'تحليل البيانات باستخدام مكتبة Pandas القوية', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (33).webp'],
        ['title' => 'الحسابات العلمية المتقدمة بمكتبة NumPy', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (34).webp'],
        ['title' => 'التمثيل البصري للبيانات عبر Matplotlib & Seaborn', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (35).webp'],
        ['title' => 'مقدمة في الذكاء الاصطناعي وتعلم الآلة Machine Learning', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (36).webp'],
        ['title' => 'خوارزميات التعلم العميق Deep Learning والشبكات العصبية', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (37).webp'],
        ['title' => 'معالجة اللغات الطبيعية NLP وتحليل النصوص', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (38).webp'],
        ['title' => 'رؤية الكمبيوتر Computer Vision وتعريف الصور', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (39).webp'],
        ['title' => 'تطوير الويب السريع باستخدام إطار Flask البايثوني', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (40).webp'],
        ['title' => 'إطار العمل القوي Django لتطوير مواقع الويب', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (41).webp'],
        ['title' => 'استخراج البيانات Web Scraping باستخدام BeautifulSoup', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (42).webp'],
        ['title' => 'أتمتة المهام اليومية والملفات بلغة Python', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (43).webp'],
        ['title' => 'مكتبة Scikit-Learn لتطبيقات تعلم الآلة', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (44).webp'],
        ['title' => 'استخدام نماذج اللغات الكبيرة LLMs وتطبيقاتها', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (45).webp'],
        ['title' => 'مشروع تحليل بيانات السوق المالي بـ Python', 'category' => 'بايثون والذكاء الاصطناعي', 'image' => 'assets/images/OIP (46).webp'],

        // قواعد البيانات (Databases)
        ['title' => 'أساسيات قواعد البيانات العلائقية ومفاهيمها', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (47).webp'],
        ['title' => 'إدارة قواعد بيانات MySQL وتطوير استعلاماتها', 'category' => 'قواعد البيانات', 'image' => 'assets/images/database.webp'],
        ['title' => 'لغة الاستعلامات المتقدمة SQL Queries واحترافها', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (48).webp'],
        ['title' => 'استعلامات الربط المعقدة Joins والتحليل', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (49).webp'],
        ['title' => 'تحسين أداء قواعد البيانات وفهرستها Indexes', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (50).webp'],
        ['title' => 'التعامل العملي مع قاعدة بيانات PostgreSQL', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (51).webp'],
        ['title' => 'مقدمة في قواعد البيانات غير العلائقية NoSQL', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (52).webp'],
        ['title' => 'إدارة قواعد بيانات MongoDB وتصميم مستنداتها', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (53).webp'],
        ['title' => 'التخزين المؤقت السريع للبيانات باستخدام Redis', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (54).webp'],
        ['title' => 'تصميم وتطوير قواعد البيانات النظيفة Normalization', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (55).webp'],
        ['title' => 'النسخ الاحتياطي واستعادة قواعد البيانات بأمان', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (56).webp'],
        ['title' => 'نظام إدارة قواعد البيانات Oracle الأساسي', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (57).webp'],
        ['title' => 'استخدام ORM لإدارة البيانات بدون كود SQL', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (58).webp'],
        ['title' => 'هندسة قواعد البيانات السحابية Cloud Databases', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (59).webp'],
        ['title' => 'مشروع شامل لتصميم قاعدة بيانات نظام ضخم', 'category' => 'قواعد البيانات', 'image' => 'assets/images/OIP (60).webp'],

        // أدوات التطوير، السيرفرات و DevOps
        ['title' => 'أساسيات نظام التحكم في الإصدارات Git واحترافه', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (61).webp'],
        ['title' => 'التعاون البرمجي الجماعي عبر منصة GitHub', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (62).webp'],
        ['title' => 'أوامر سطر الأوامر CLI ونظام Linux الأساسية', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (63).webp'],
        ['title' => 'إدارة الحاويات البرمجية باستخدام Docker باحتراف', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (64).webp'],
        ['title' => 'إدارة الحاويات المتعددة عبر Docker Compose', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (65).webp'],
        ['title' => 'مقدمة في Kubernetes لإدارة الحاويات الضخمة', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (66).webp'],
        ['title' => 'إعداد وتكوين خوادم الويب Nginx وإدارتها', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (67).webp'],
        ['title' => 'خطوط التكامل والنشر المستمر CI/CD Pipelines', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (68).webp'],
        ['title' => 'أمان السيرفرات وإدارة الصلاحيات والصيانة الدورية', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (69).webp'],
        ['title' => 'مراقبة أداء التطبيقات وسجلات النظام System Logs', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (70).webp'],
        ['title' => 'خدمات أمازون السحابية AWS للمطورين', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (71).webp'],
        ['title' => 'أدوات الأتمتة السحابية عبر Ansible', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (72).webp'],
        ['title' => 'إدارة البنية التحتية بالكود عبر Terraform', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (73).webp'],
        ['title' => 'مراقبة السيرفرات باستخدام Prometheus و Grafana', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (74).webp'],
        ['title' => 'نشر وتأمين التطبيقات على سيرفرات Linux', 'category' => 'أدوات التطوير DevOps', 'image' => 'assets/images/OIP (75).webp'],

        // علوم الحاسب وتطوير الموبايل
        ['title' => 'أساسيات الخوارزميات وحل المسائل البرمجية', 'category' => 'علوم الحاسب', 'image' => 'assets/images/OIP (76).webp'],
        ['title' => 'تحليل تعقيد الخوارزميات Big O Notation بشرح عميق', 'category' => 'علوم الحاسب', 'image' => 'assets/images/OIP (77).webp'],
        ['title' => 'هياكل البيانات: المصفوفات والقوائم المرتبطة Linked Lists', 'category' => 'علوم الحاسب', 'image' => 'assets/images/OIP (78).webp'],
        ['title' => 'هياكل البيانات: المكدس Stack والصف Queue', 'category' => 'علوم الحاسب', 'image' => 'assets/images/OIP (79).webp'],
        ['title' => 'هياكل البيانات: الأشجار الثنائية Binary Trees', 'category' => 'علوم الحاسب', 'image' => 'assets/images/OIP (80).webp'],
        ['title' => 'خوارزميات البحث والترتيب Sorting & Searching', 'category' => 'علوم الحاسب', 'image' => 'assets/images/OIP (81).webp'],
        ['title' => 'مفاهيم هندسة البرمجيات Software Engineering', 'category' => 'علوم الحاسب', 'image' => 'assets/images/OIP (82).webp'],
        ['title' => 'أنماط التصميم البرمجي Design Patterns الشائعة', 'category' => 'علوم الحاسب', 'image' => 'assets/images/OIP (83).webp'],
        ['title' => 'كتابة كود نظيف وقابل للصيانة Clean Code', 'category' => 'علوم الحاسب', 'image' => 'assets/images/OIP (84).webp'],
        ['title' => 'مبادئ شبكات الحاسب وبروتوكولات الإنترنت', 'category' => 'علوم الحاسب', 'image' => 'assets/images/OIP (85).webp'],
        ['title' => 'تطوير تطبيقات الهواتف الذكية عبر Flutter', 'category' => 'تطوير الموبايل', 'image' => 'assets/images/OIP (86).webp'],
        ['title' => 'أساسيات لغة Dart لتطبيقات الهواتف المحمولة', 'category' => 'تطوير الموبايل', 'image' => 'assets/images/OIP (87).webp'],
        ['title' => 'تطوير تطبيقات الأندرويد الأصلية باستخدام Kotlin', 'category' => 'تطوير الموبايل', 'image' => 'assets/images/OIP.webp'],
        ['title' => 'تطوير تطبيقات الآيفون عبر لغة Swift', 'category' => 'تطوير الموبايل', 'image' => 'assets/images/Swift.webp'],
        ['title' => 'تصميم واجهات المستخدم UI/UX واستخدام Figma', 'category' => 'تصميم واجهات المستخدم', 'image' => 'assets/images/UIUX_Figma.webp']
    ];

    $stmt = $pdo->prepare("INSERT INTO courses (title, intro, content, image) VALUES (?, ?, ?, ?)");
    
    foreach ($courses_list as $course) {
        $title = $course['title'];
        $intro = "دليل تدريبي شامل حول " . $title . " ضمن قسم " . $course['category'] . " لتعزيز مهاراتك التقنية باحترافية.";
        $content = "محتوى تعليمي مفصل يشرح النظريات والتطبيقات العملية الخاصة بموضوع " . $title . " مع أمثلة برمجية مباشرة ومشاريع حقيقية.";
        $image = $course['image'];
        
        $stmt->execute([$title, $intro, $content, $image]);
    }

    echo '<div style="font-family: Tahoma; direction: rtl; text-align: center; margin-top: 50px; color: green; font-size: 22px;">
            🎉 <strong>تمت إضافة الـ 100 دورة وربط كل صورة بصورتها المخصصة بدقة تامة!</strong> <br><br>
            <a href="index.php" style="background: #0d6efd; color: white; padding: 12px 25px; text-decoration: none; border-radius: 6px; font-weight: bold;">الذهاب للموقع لاستعراض الكورسات</a>
          </div>';

} catch (PDOException $e) {
    echo "خطأ في قاعدة البيانات: " . $e->getMessage();
}
?>