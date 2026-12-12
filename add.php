<?php

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/views.php";

$student = ["name" => "", "email" => "", "age" => "", "major" => "", "gpa" => "0.00", "is_active" => 1];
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
                    "INSERT INTO students (name, email, age, major, gpa, is_active)
                     VALUES (:name, :email, :age, :major, :gpa, :is_active)"
                );
                $stmt->execute(studentValues($student));
                setFlash("success", "Student added.");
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

pageHeader("Add Student");
showErrors($errors);
showStudentForm($student, "Add Student");
pageFooter();
