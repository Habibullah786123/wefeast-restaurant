<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validate inputs
    $errors = [];
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    }
    
    if (empty($errors)) {
        if (customerLogin($email, $password)) {
            header("Location: " . BASE_URL . "index.php?login=success");
            exit();
        } else {
            $errors[] = "Invalid email or password";
            $_SESSION['errors'] = $errors;
            header("Location: " . BASE_URL . "login.php");
            exit();
        }
    } else {
        $_SESSION['errors'] = $errors;
        header("Location: " . BASE_URL . "login.php");
        exit();
    }
}
?>