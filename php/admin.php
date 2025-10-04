<?php
session_start();
require_once 'config.php';

// Simple admin check (you can improve this)
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit();
}

try {
    $usersCollection = getUsersCollection();
    $users = $usersCollection->find()->toArray();
} catch (Exception $e) {
    die("Error fetching users: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - View Users</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>User Data from MongoDB</h2>
    <table>
        <tr>
            <th>Email</th>
            <th>Username</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Address</th>
        </tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><?php echo isset($user['username']) ? htmlspecialchars($user['username']) : 'N/A'; ?></td>
            <td><?php echo isset($user['age']) ? htmlspecialchars($user['age']) : 'N/A'; ?></td>
            <td><?php echo isset($user['gender']) ? htmlspecialchars($user['gender']) : 'N/A'; ?></td>
            <td><?php echo isset($user['phone']) ? htmlspecialchars($user['phone']) : 'N/A'; ?></td>
            <td><?php echo isset($user['address']) ? htmlspecialchars($user['address']) : 'N/A'; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="profile.php">Back to Profile</a>
</body>
</html>