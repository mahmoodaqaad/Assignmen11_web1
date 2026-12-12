<?php

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/views.php";

$student = requireStudent($pdo);
$errors = [];

// الحذف بس بعد ما يضغط زر التأكيد
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validFormToken()) {
        http_response_code(403);
        $errors[] = "The form expired. Please submit it again.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$student["id"]]);
        if ($stmt->rowCount() === 0) {
            setFlash("error", "Student not found.");
        } else {
            setFlash("success", "Student deleted.");
        }
        backToStudents();
    }
}

pageHeader("Delete Student");
showErrors($errors);
?>

<form class="panel" method="POST">
    <input type="hidden" name="form_token" value="<?= escape(formToken()) ?>">
    <p>Delete <strong><?= escape($student["name"]) ?></strong> (<?= escape($student["email"]) ?>)?</p>
    <div class="form-actions">
        <button class="danger" type="submit">Yes, Delete Student</button>
        <a href="index.php">Cancel</a>
    </div>
</form>

<?php pageFooter(); ?>
