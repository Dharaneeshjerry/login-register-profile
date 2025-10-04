<?php
require_once __DIR__ . '/../vendor/autoload.php';

// MongoDB configuration
$mongoClient = new MongoDB\Client("mongodb://localhost:27017");
$database = $mongoClient->user_management;
$usersCollection = $database->users;

// Function to get users collection
function getUsersCollection() {
    global $database;
    return $database->users;
}

// Simple session management without Redis
class SimpleSessionManager {
    public function createUserSession($userId, $userData) {
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_email'] = $userData['email'];
        $_SESSION['login_time'] = time();
        $_SESSION['user_data'] = $userData;
        return true;
    }

    public function validateUserSession($userId) {
        return isset($_SESSION['user_id']) && $_SESSION['user_id'] === $userId;
    }

    public function destroyUserSession($userId) {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_data']);
        session_destroy();
        return true;
    }

    public function getUserFromCache($userId) {
        return $_SESSION['user_data'] ?? false;
    }

    public function cacheUser($userId, $userData) {
        $_SESSION['user_data'] = $userData;
        return true;
    }

    public function checkLoginAttempts($email, $maxAttempts = 5) {
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = [];
        }
        $attempts = $_SESSION['login_attempts'][$email] ?? 0;
        return $attempts < $maxAttempts;
    }

    public function recordLoginAttempt($email) {
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = [];
        }
        $_SESSION['login_attempts'][$email] = ($_SESSION['login_attempts'][$email] ?? 0) + 1;
        return $_SESSION['login_attempts'][$email];
    }

    public function clearLoginAttempts($email) {
        if (isset($_SESSION['login_attempts'][$email])) {
            unset($_SESSION['login_attempts'][$email]);
        }
        return true;
    }
}

$sessionManager = new SimpleSessionManager();

// Mock Redis manager
class MockRedis {
    public function isConnected() { return false; }
    public function setUserSession($a, $b, $c) { return true; }
    public function getUserSession($a) { return false; }
    public function deleteUserSession($a) { return true; }
    public function cacheUserProfile($a, $b, $c) { return true; }
    public function getCachedUserProfile($a) { return false; }
    public function deleteCachedProfile($a) { return true; }
    public function incrementLoginAttempts($a) { return 1; }
    public function getLoginAttempts($a) { return 0; }
    public function resetLoginAttempts($a) { return true; }
}

$redisManager = new MockRedis();
function getRedisManager() {
    global $redisManager;
    return $redisManager;
}
?>