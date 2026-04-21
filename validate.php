<?php
// validate.php

function validateRegistration($data) {
    $errors = [];
    
    // Trim inputs
    $username = trim($data['username'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $confirm_password = $data['confirm_password'] ?? '';
    
    // Check username
    if (empty($username)) {
        $errors[] = "Username is required";
    } elseif (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters";
    } elseif (strlen($username) > 20) {
        $errors[] = "Username must be less than 20 characters";
    }
    
    // Check email
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email is not valid";
    }
    
    // Check password
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    // Check confirm password
    if (empty($confirm_password)) {
        $errors[] = "Confirm password is required";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // Strong password check (optional)
    if (!preg_match("/^(?=.*[0-9]).{8,}$/", $password)) {
        $errors[] = "Password must be at least 8 characters and contain at least one number.";
    }
    
    return $errors;
}

function validateLogin($data) {
    $errors = [];
    
    $login = trim($data['login'] ?? '');
    $password = $data['password'] ?? '';
    
    if (empty($login)) {
        $errors[] = "Username or email is required";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    }
    
    return $errors;
}

function logError($message) {
    $date = date('Y-m-d H:i:s');
    $logMessage = "[$date] $message\n";
    @file_put_contents('error.log', $logMessage, FILE_APPEND);
}
?>
