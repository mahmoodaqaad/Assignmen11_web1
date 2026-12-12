<?php

function pageHeader(string $title): void {
    $flash = getFlash();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= escape($title) ?> | Student Management System</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <header class="site-header">
        <div class="container header-content">
            <a class="site-name" href="index.php">Student Management System</a>
            <nav aria-label="Main navigation">
                <a href="index.php">Students</a>
                <a href="search.php">Search</a>
                <a class="button" href="add.php">Add Student</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php if ($flash): ?>
            <p class="alert <?= escape($flash["type"]) ?>" role="status"><?= escape($flash["message"]) ?></p>
        <?php endif; ?>
        <h1><?= escape($title) ?></h1>
    <?php
}

function pageFooter(): void {
    ?>
    </main>
    </body>
    </html>
    <?php
}

function showErrors(array $errors): void {
    if (!$errors) {
        return;
    }
    ?>
    <ul class="alert error" role="alert">
        <?php foreach ($errors as $error): ?>
            <li><?= escape($error) ?></li>
        <?php endforeach; ?>
    </ul>
    <?php
}

// نفس الجدول للقائمة ونتائج البحث
function showStudentTable(array $students): void {
    ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Age</th>
                    <th scope="col">Major</th>
                    <th scope="col">GPA</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= (int) $student["id"] ?></td>
                        <th scope="row"><?= escape($student["name"]) ?></th>
                        <td><?= escape($student["email"]) ?></td>
                        <td><?= escape($student["age"] ?? "—") ?></td>
                        <td><?= escape($student["major"]) ?></td>
                        <td><?= escape($student["gpa"]) ?></td>
                        <td><?= $student["is_active"] ? "Active" : "Inactive" ?></td>
                        <td class="actions">
                            <a href="edit.php?id=<?= (int) $student["id"] ?>">Edit</a>
                            <a class="delete-link" href="delete.php?id=<?= (int) $student["id"] ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

function showStudentForm(array $student, string $buttonText): void {
    ?>
    <form class="panel student-form" method="POST">
        <input type="hidden" name="form_token" value="<?= escape(formToken()) ?>">

        <label for="name">Name</label>
        <input id="name" name="name" value="<?= escape($student["name"]) ?>" maxlength="100" required>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= escape($student["email"]) ?>" maxlength="255" required>

        <label for="major">Major</label>
        <input id="major" name="major" value="<?= escape($student["major"]) ?>" maxlength="100" required>

        <div class="form-row">
            <div>
                <label for="age">Age <span class="muted">(optional)</span></label>
                <input id="age" name="age" type="number" value="<?= escape($student["age"]) ?>" min="1" max="120" step="1">
            </div>
            <div>
                <label for="gpa">GPA</label>
                <input id="gpa" name="gpa" type="number" value="<?= escape($student["gpa"]) ?>" min="0" max="4" step="0.01" required>
            </div>
        </div>

        <label class="checkbox">
            <input name="is_active" type="checkbox" value="1" <?= $student["is_active"] ? "checked" : "" ?>>
            Active student
        </label>

        <div class="form-actions">
            <button type="submit"><?= escape($buttonText) ?></button>
            <a href="index.php">Cancel</a>
        </div>
    </form>
    <?php
}
