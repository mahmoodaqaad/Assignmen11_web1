<?php

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/views.php";

// كل صفحة بتعرض عشرة طلاب
$perPage = 10;
$totalStudents = (int) $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalPages = max(1, (int) ceil($totalStudents / $perPage));
$requestedPage = filter_var($_GET["page"] ?? 1, FILTER_VALIDATE_INT);
$currentPage = min($totalPages, max(1, $requestedPage ?: 1));
$offset = ($currentPage - 1) * $perPage;

$stmt = $pdo->prepare("SELECT * FROM students ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(":limit", $perPage, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();
$students = $stmt->fetchAll();

pageHeader("Students");
?>

<p class="muted"><?= $totalStudents ?> students</p>

<?php if (!$students): ?>
    <p class="panel">No students yet. <a href="add.php">Add a student</a>.</p>
<?php else: ?>
    <?php showStudentTable($students); ?>
<?php endif; ?>

<?php if ($totalPages > 1): ?>
    <nav class="pagination" aria-label="Pagination">
        <?php if ($currentPage > 1): ?>
            <a href="?page=<?= $currentPage - 1 ?>">Previous</a>
        <?php endif; ?>
        <?php for ($page = max(1, $currentPage - 2); $page <= min($totalPages, $currentPage + 2); $page++): ?>
            <a href="?page=<?= $page ?>" <?= $page === $currentPage ? 'class="active" aria-current="page"' : "" ?>><?= $page ?></a>
        <?php endfor; ?>
        <?php if ($currentPage < $totalPages): ?>
            <a href="?page=<?= $currentPage + 1 ?>">Next</a>
        <?php endif; ?>
        <span class="muted">Page <?= $currentPage ?> of <?= $totalPages ?></span>
    </nav>
<?php endif; ?>

<?php pageFooter(); ?>
