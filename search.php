<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$q = trim($_GET['q'] ?? '');

if (!empty($q)) {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE title LIKE ? OR description LIKE ?");
    $stmt->execute(["%$q%", "%$q%"]);
    $results = $stmt->fetchAll();
} else {
    $results = [];
}
?>

<h3>نتائج البحث عن: "<?= htmlspecialchars($q) ?>"</h3>
<div class="row mt-4">
    <?php if (empty($results)): ?>
    <p class="text-muted">لم يتم العثور على أي دورات مطابقة للبحث.</p>
    <?php else: ?>
    <?php foreach ($results as $course): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold"><?= htmlspecialchars($course['title']) ?></h5>
                <p class="card-text text-muted">
                    <?= htmlspecialchars(mb_strimwidth($course['description'] ?? '', 0, 100, '...')) ?></p>
                <a href="course.php?id=<?= $course['id'] ?>" class="btn btn-outline-primary mt-auto">عرض الدورة</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>