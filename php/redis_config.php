<?php
// Redis configuration is temporarily disabled
// Using session-based storage instead

class RedisManager {
    public function __construct() {
        // Don't try to connect to Redis for now
    }
    
    public function connect() {
        return false;
    }
    
    public function isConnected() {
        return false;
    }
    
    // Mock methods that use session storage instead of Redis
    public function setUserSession($userId, $sessionData, $ttl = 3600) {
        $_SESSION['redis_session_' . $userId] = $sessionData;
        return true;
    }
    
    public function getUserSession($userId) {
        return $_SESSION['redis_session_' . $userId] ?? false;
    }
    
    public function deleteUserSession($userId) {
        unset($_SESSION['redis_session_' . $userId]);
        return true;
    }
    
    public function cacheUserProfile($userId, $userData, $ttl = 1800) {
        $_SESSION['redis_profile_' . $userId] = $userData;
        return true;
    }
    
    public function getCachedUserProfile($userId) {
        return $_SESSION['redis_profile_' . $userId] ?? false;
    }
    
    public function deleteCachedProfile($userId) {
        unset($_SESSION['redis_profile_' . $userId]);
        return true;
    }
    
    public function incrementLoginAttempts($email, $ttl = 900) {
        if (!isset($_SESSION['redis_login_attempts'])) {
            $_SESSION['redis_login_attempts'] = [];
        }
        $key = md5($email);
        $_SESSION['redis_login_attempts'][$key] = ($_SESSION['redis_login_attempts'][$key] ?? 0) + 1;
        return $_SESSION['redis_login_attempts'][$key];
    }
    
    public function getLoginAttempts($email) {
        $key = md5($email);
        return $_SESSION['redis_login_attempts'][$key] ?? 0;
    }
    
    public function resetLoginAttempts($email) {
        $key = md5($email);
        unset($_SESSION['redis_login_attempts'][$key]);
        return true;
    }
}

$redisManager = new RedisManager();
?>