<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $username = trim($_POST['username'] ?? ''); // New username field

    // Validation
    if (empty($email) || empty($password) || empty($confirm_password) || empty($username)) {
        die("Please fill all fields");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }

    if ($password !== $confirm_password) {
        die("Passwords do not match");
    }

    if (strlen($password) < 6) {
        die("Password must be at least 6 characters");
    }

    if (strlen($username) < 2) {
        die("Username must be at least 2 characters long");
    }

    try {
        $usersCollection = getUsersCollection();
        
        // Check if email exists
        $existingUser = $usersCollection->findOne(['email' => $email]);
        if ($existingUser) {
            die("Email already exists");
        }

        // Check if username exists
        $existingUsername = $usersCollection->findOne(['username' => $username]);
        if ($existingUsername) {
            die("Username already exists");
        }

        // Hash password and insert user
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $userDocument = [
            'username' => $username,
            'email' => $email,
            'password' => $hashed_password,
            'age' => null,
            'gender' => null,
            'qualification' => null,
            'phone' => null,
            'address' => null,
            'dob' => null,
            'comments' => null,
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'updated_at' => new MongoDB\BSON\UTCDateTime()
        ];

        $result = $usersCollection->insertOne($userDocument);

        if ($result->getInsertedCount() > 0) {
            // Create session
            $userId = (string)$result->getInsertedId();
            $sessionManager->createUserSession($userId, $userDocument);
            
            header("Location: ../login.html?registration=success");
            exit();
        } else {
            die("Registration failed");
        }

    } catch (Exception $e) {
        die("Registration failed: " . $e->getMessage());
    }
} else {
    header("Location: ../register.html");
    exit();
}
?>