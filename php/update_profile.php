<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get all form data
    $username = !empty($_POST['username']) ? trim($_POST['username']) : null;
    $age = !empty($_POST['age']) ? (int)$_POST['age'] : null;
    $gender = !empty($_POST['gender']) ? $_POST['gender'] : null;
    $qualification = !empty($_POST['qualification']) ? $_POST['qualification'] : null;
    $phone = !empty($_POST['phone']) ? $_POST['phone'] : null;
    $address = !empty($_POST['address']) ? trim($_POST['address']) : null;
    $dob = !empty($_POST['dob']) ? $_POST['dob'] : null;
    $comments = !empty($_POST['comments']) ? trim($_POST['comments']) : null;

    // Validation
    $errors = [];

    // Username validation
    if ($username && strlen($username) < 2) {
        $errors[] = "Username must be at least 2 characters long";
    }

    // Age validation
    if ($age !== null && ($age < 1 || $age > 120)) {
        $errors[] = "Invalid age (must be between 1-120)";
    }

    // Phone validation
    if ($phone && !preg_match('/^\d{10}$/', $phone)) {
        $errors[] = "Invalid phone number (must be 10 digits)";
    }

    // Date of birth validation
    if ($dob) {
        $dobDate = DateTime::createFromFormat('Y-m-d', $dob);
        $today = new DateTime();
        if (!$dobDate || $dobDate > $today) {
            $errors[] = "Invalid date of birth";
        }
    }

    // If there are errors, display them
    if (!empty($errors)) {
        die("Validation errors:<br>" . implode("<br>", $errors));
    }

    try {
        $usersCollection = getUsersCollection();
        $user_id = new MongoDB\BSON\ObjectId($_SESSION['user_id']);
        
        $updateData = [
            '$set' => [
                'username' => $username,
                'age' => $age,
                'gender' => $gender,
                'qualification' => $qualification,
                'phone' => $phone,
                'address' => $address,
                'dob' => $dob,
                'comments' => $comments,
                'updated_at' => new MongoDB\BSON\UTCDateTime()
            ]
        ];

        $result = $usersCollection->updateOne(['_id' => $user_id], $updateData);

        if ($result->getModifiedCount() > 0 || $result->getMatchedCount() > 0) {
            // Update cache with new data
            $user = $usersCollection->findOne(['_id' => $user_id]);
            $userArray = iterator_to_array($user);
            $sessionManager->cacheUser($_SESSION['user_id'], $userArray);
            
            header("Location: profile.php?update=success");
            exit();
        } else {
            header("Location: profile.php?update=nochanges");
            exit();
        }

    } catch (Exception $e) {
        die("Update failed: " . $e->getMessage());
    }
} else {
    header("Location: profile.php");
    exit();
}
?>