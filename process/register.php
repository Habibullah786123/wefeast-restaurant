<?php
// process/register.php
require_once __DIR__ . '/../includes/config.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . rtrim(BASE_URL, '/') . "/pages/register.php");
    exit();
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

// Validate inputs
$errors = [];

if (empty($name)) {
    $errors[] = "Name is required";
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Valid email is required";
}

if (empty($password) || strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters long";
}

if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match";
}

// Check if email already exists
if (empty($errors)) {
    $check_stmt = $conn->prepare("SELECT id FROM customers WHERE email = ?");
    if ($check_stmt) {
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        if ($check_result && $check_result->num_rows > 0) {
            $errors[] = "Email already registered";
        }
        $check_stmt->close();
    } else {
        $errors[] = "Database error (check statement): " . $conn->error;
    }
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: " . rtrim(BASE_URL, '/') . "/pages/register.php");
    exit();
}

// All good — insert user
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO customers (name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    $_SESSION['errors'] = ["Registration failed: " . $conn->error];
    header("Location: " . rtrim(BASE_URL, '/') . "/pages/register.php");
    exit();
}

$stmt->bind_param("sssss", $name, $email, $hashed_password, $phone, $address);

if ($stmt->execute()) {
    // Correct way to get last insert id
    $new_id = $conn->insert_id;

    // Auto-login after registration
    $_SESSION['user_id'] = $new_id;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;

    $stmt->close();
    header("Location: " . rtrim(BASE_URL, '/') . "/pages/index.php?registered=1");
    exit();
} else {
    $errors[] = "Registration failed: " . $stmt->error;
    $_SESSION['errors'] = $errors;
    $stmt->close();
    header("Location: " . rtrim(BASE_URL, '/') . "/pages/register.php");
    exit();
}
?>