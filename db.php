<?php

session_start();

$host = getenv("STUDENT_DB_HOST") ?: "127.0.0.1";
$port = getenv("STUDENT_DB_PORT") ?: "3306";
$username = getenv("STUDENT_DB_USER") ?: "root";
$password = (string) getenv("STUDENT_DB_PASSWORD");

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=student_management;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_FOUND_ROWS => true
    ]);
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(503);
    header("Content-Type: text/plain; charset=UTF-8");
    exit("Database connection failed. Check db.php and import database.sql.");
}

function escape($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

// الرسالة بتنقرأ مرة بعد التحويل
function setFlash(string $type, string $message): void {
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
}

function getFlash(): ?array {
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

function backToStudents(): never {
    header("Location: index.php", true, 303);
    exit;
}

function textInput(array $input, string $key): string {
    $value = $input[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

function formToken(): string {
    return $_SESSION["form_token"] ??= bin2hex(random_bytes(32));
}

function validFormToken(): bool {
    return hash_equals(formToken(), textInput($_POST, "form_token"));
}

function requireStudent(PDO $pdo): array {
    $id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($id !== false) {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$id]);
        $student = $stmt->fetch();
        if ($student) {
            return $student;
        }
    }

    setFlash("error", "Student not found.");
    backToStudents();
}

function studentInput(): array {
    return [
        "name" => textInput($_POST, "name"),
        "email" => textInput($_POST, "email"),
        "age" => textInput($_POST, "age"),
        "major" => textInput($_POST, "major"),
        "gpa" => textInput($_POST, "gpa"),
        "is_active" => textInput($_POST, "is_active") === "1" ? 1 : 0
    ];
}

// نفس الفحص للاضافة والتعديل
function validateStudent(array $student): array {
    $errors = [];

    if ($student["name"] === "" || mb_strlen($student["name"]) > 100) {
        $errors[] = "Enter a name of up to 100 characters.";
    }
    if (strlen($student["email"]) > 255 || !filter_var($student["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if ($student["major"] === "" || mb_strlen($student["major"]) > 100) {
        $errors[] = "Enter a major of up to 100 characters.";
    }
    $age = $student["age"];
    if ($age !== "" && (!ctype_digit($age) || (int) $age < 1 || (int) $age > 120)) {
        $errors[] = "Age must be a whole number between 1 and 120.";
    }
    $gpa = $student["gpa"];
    if (!preg_match('/^[0-4](?:\.[0-9]{1,2})?$/D', $gpa) || (float) $gpa > 4) {
        $errors[] = "Enter a GPA between 0 and 4 with up to two decimal places.";
    }

    return $errors;
}

function studentValues(array $student): array {
    $student["age"] = $student["age"] === "" ? null : (int) $student["age"];
    return $student;
}
