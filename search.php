<?php

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/views.php";

$search = textInput($_GET, "q");
$students = [];

if ($search !== "") {
    // بنبحث بجزء من الاسم او الايميل او التخصص
    $keyword = "%" . strtr($search, ["!" => "!!", "%" => "!%", "_" => "!_"]) . "%";
    $stmt = $pdo->prepare(
        "SELECT * FROM students
         WHERE name LIKE ? ESCAPE '!' OR email LIKE ? ESCAPE '!' OR major LIKE ? ESCAPE '!'
         ORDER BY name, id"
    );
    $stmt->execute([$keyword, $keyword, $keyword]);
    $students = $stmt->fetchAll();
}

pageHeader("Search Students");
?>

<form class="search-form" method="GET" action="search.php">
    <label for="q">Name, email or major</label>
    <div class="search-row">
        <input id="q" name="q" type="search" value="<?= escape($search) ?>" placeholder="Search students">
        <button type="submit">Search</button>
    </div>
</form>

<?php if ($search !== ""): ?>
    <?php if ($students): ?>
        <p class="muted"><?= count($students) ?> found</p>
        <?php showStudentTable($students); ?>
    <?php else: ?>
        <p class="panel">No students found.</p>
    <?php endif; ?>
<?php endif; ?>

<?php pageFooter(); ?>
