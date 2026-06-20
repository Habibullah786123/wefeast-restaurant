<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($subject)) {
        $errors[] = "Subject is required";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required";
    }
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        
        if ($stmt->execute()) {
            // Send email notification (you'll need to implement this)
            
            $_SESSION['success'] = "Your message has been sent successfully!";
            header("Location: " . BASE_URL . "contact.php?success=1");
            exit();
        } else {
            $errors[] = "Failed to send message: " . $conn->error;
            $_SESSION['errors'] = $errors;
            header("Location: " . BASE_URL . "contact.php");
            exit();
        }
    } else {
        $_SESSION['errors'] = $errors;
        header("Location: " . BASE_URL . "contact.php");
        exit();
    }
}
?>