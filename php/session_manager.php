<?php
require_once 'config.php';

class SessionManager {
    private $redis;

    public function __construct() {
        $this->redis = getRedisManager();
    }

    public function createUserSession($userId, $userData) {
        $sessionData = [
            'user_id' => $userId,
            'email' => $userData['email'],
            'login_time' => time(),
            'last_activity' => time(),
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT']
        ];

        // Store in Redis
        $this->redis->setUserSession($userId, $sessionData, 3600);
        
        // Cache user profile
        $this->redis->cacheUserProfile($userId, $userData, 1800);
        
        // Set PHP session
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_email'] = $userData['email'];
        
        return true;
    }

    public function validateUserSession($userId) {
        $sessionData = $this->redis->getUserSession($userId);
        
        if (!$sessionData) {
            return false;
        }

        // Check session hijacking
        if ($sessionData['ip_address'] !== $_SERVER['REMOTE_ADDR'] || 
            $sessionData['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
            $this->destroyUserSession($userId);
            return false;
        }

        // Update last activity
        $sessionData['last_activity'] = time();
        $this->redis->setUserSession($userId, $sessionData, 3600);
        
        return $sessionData;
    }

    public function destroyUserSession($userId) {
        // Remove from Redis
        $this->redis->deleteUserSession($userId);
        $this->redis->deleteCachedProfile($userId);
        
        // Clear PHP session
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        session_destroy();
        
        return true;
    }

    public function getUserFromCache($userId) {
        return $this->redis->getCachedUserProfile($userId);
    }

    public function cacheUser($userId, $userData) {
        return $this->redis->cacheUserProfile($userId, $userData, 1800);
    }

    public function checkLoginAttempts($email, $maxAttempts = 5) {
        $attempts = $this->redis->getLoginAttempts($email);
        return $attempts < $maxAttempts;
    }

    public function recordLoginAttempt($email) {
        return $this->redis->incrementLoginAttempts($email);
    }

    public function clearLoginAttempts($email) {
        return $this->redis->resetLoginAttempts($email);
    }
}

// Initialize session manager
$sessionManager = new SessionManager();
?>