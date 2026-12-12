<?php

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/views.php";

// بيانات الطالب الحالية بتنحط بالفورم
$student = requireStudent($pdo);
$id = (int) $student["id"];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student = studentInput();
    if (!validFormToken()) {
        http_response_code(403);
        $errors[] = "The form expired. Please submit it again.";
    } else {
        $errors = validateStudent($student);
        if (!$errors) {
            try {
                $stmt = $pdo->prepare(
                    "UPDATE students
                     SET name = :name, email = :email, age = :age, major = :major,
                         gpa = :gpa, is_active = :is_active
                     WHERE id = :id"
                );
                $values = studentValues($student);
                $values["id"] = $id;
                $stmt->execute($values);
                if ($stmt->rowCount() === 0) {
                    setFlash("error", "Student not found.");
                } else {
                    setFlash("success", "Student updated.");
                }
                backToStudents();
            } catch (PDOException $error) {
                if (($error->errorInfo[1] ?? null) !== 1062) {
                    throw $error;
                }
                $errors[] = "This email is already used by another student.";
            }
        }
    }
}

pageHeader("Edit Student");
showErrors($errors);
showStudentForm($student, "Save Changes");
pageFooter();
