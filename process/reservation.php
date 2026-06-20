<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $date = $_POST['date'];
    $time = $_POST['time'];
    $party_size = intval($_POST['party_size']);
    $special_requests = trim($_POST['special_requests']);
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    }
    
    if (empty($date) || strtotime($date) < strtotime('today')) {
        $errors[] = "Valid date is required";
    }
    
    if (empty($time)) {
        $errors[] = "Time is required";
    }
    
    if ($party_size < 1 || $party_size > 20) {
        $errors[] = "Party size must be between 1 and 20";
    }
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO reservations (customer_name, customer_email, customer_phone, reservation_date, reservation_time, party_size, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssis", $name, $email, $phone, $date, $time, $party_size, $special_requests);
        
        if ($stmt->execute()) {
            // Send confirmation email (you'll need to implement this)
            
            $_SESSION['success'] = "Your reservation has been made successfully!";
            header("Location: " . BASE_URL . "reservation.php?success=1");
            exit();
        } else {
            $errors[] = "Failed to make reservation: " . $conn->error;
            $_SESSION['errors'] = $errors;
            header("Location: " . BASE_URL . "reservation.php");
            exit();
        }
    } else {
        $_SESSION['errors'] = $errors;
        header("Location: " . BASE_URL . "reservation.php");
        exit();
    }
}
?>