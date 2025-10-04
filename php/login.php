<?php
session_start();
require_once 'config.php';

// Start output buffering to catch any errors before header redirect
ob_start();

echo "<!-- Login process started -->\n";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    echo "<!-- Email: $email -->\n";
    echo "<!-- Password length: " . strlen($password) . " -->\n";

    // Check login attempts
    if (!$sessionManager->checkLoginAttempts($email)) {
        $error = "Too many login attempts. Please try again in 15 minutes.";
        echo "<!-- Too many attempts -->\n";
        ob_end_clean();
        die($error);
    }

    try {
        $usersCollection = getUsersCollection();
        
        // Find user by email
        $user = $usersCollection->findOne(['email' => $email]);
        
        if ($user) {
            echo "<!-- User found in database -->\n";
            
            if (password_verify($password, $user['password'])) {
                echo "<!-- Password verified successfully -->\n";
                
                // Clear login attempts on successful login
                $sessionManager->clearLoginAttempts($email);
                
                // Create session
                $userId = (string)$user['_id'];
                $userArray = iterator_to_array($user);
                $sessionManager->createUserSession($userId, $userArray);
                
                echo "<!-- Session created, redirecting to profile -->\n";
                
                // Clear any output and redirect
                ob_end_clean();
                header("Location: profile.php");
                exit();
                
            } else {
                echo "<!-- Password verification failed -->\n";
                // Record failed attempt
                $attempts = $sessionManager->recordLoginAttempt($email);
                $remaining = 5 - $attempts;
                
                $error = "Invalid email or password. {$remaining} attempts remaining.";
                ob_end_clean();
                die($error);
            }
        } else {
            echo "<!-- User not found -->\n";
            // Record failed attempt
            $attempts = $sessionManager->recordLoginAttempt($email);
            $remaining = 5 - $attempts;
            
            $error = "Invalid email or password. {$remaining} attempts remaining.";
            ob_end_clean();
            die($error);
        }
    } catch (Exception $e) {
        echo "<!-- Exception occurred -->\n";
        $error = "Login failed: " . $e->getMessage();
        ob_end_clean();
        die($error);
    }
} else {
    echo "<!-- Not POST request, redirecting to login form -->\n";
    ob_end_clean();
    header("Location: ../login.html");
    exit();
}
?>