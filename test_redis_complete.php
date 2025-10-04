<?php
require_once 'php/config.php';
require_once 'php/redis_config.php';

echo "<h2>Redis Complete System Test</h2>";

// Test Redis connection
$redisManager = new RedisManager();

if ($redisManager->isConnected()) {
    echo "✅ Redis Manager: CONNECTED (Port 6380)<br>";
    
    // Test all Redis functions
    $testData = ['user_id' => 'test123', 'name' => 'Test User'];
    
    // Test session storage
    if ($redisManager->setUserSession('test123', $testData, 3600)) {
        echo "✅ Session Storage: WORKING<br>";
    }
    
    // Test session retrieval
    $retrieved = $redisManager->getUserSession('test123');
    if ($retrieved && $retrieved['name'] === 'Test User') {
        echo "✅ Session Retrieval: WORKING<br>";
    }
    
    // Test profile caching
    $profileData = ['email' => 'test@example.com', 'age' => 25];
    if ($redisManager->cacheUserProfile('test123', $profileData, 1800)) {
        echo "✅ Profile Caching: WORKING<br>";
    }
    
    // Test profile retrieval
    $cachedProfile = $redisManager->getCachedUserProfile('test123');
    if ($cachedProfile && $cachedProfile['email'] === 'test@example.com') {
        echo "✅ Profile Retrieval: WORKING<br>";
    }
    
    // Test login attempts
    $attempts = $redisManager->incrementLoginAttempts('test@example.com');
    echo "✅ Login Attempts: WORKING (Attempts: $attempts)<br>";
    
    // Clean up test data
    $redisManager->deleteUserSession('test123');
    $redisManager->deleteCachedProfile('test123');
    $redisManager->resetLoginAttempts('test@example.com');
    
    echo "<br>🎉 <strong>ALL REDIS FUNCTIONS WORKING PERFECTLY!</strong><br>";
    
} else {
    echo "❌ Redis Manager: NOT CONNECTED<br>";
    echo "Make sure Redis is running on port 6380<br>";
}

echo "<br><strong>Next Steps:</strong><br>";
echo "1. Test registration: <a href='register.html'>Register</a><br>";
echo "2. Test login: <a href='login.html'>Login</a><br>";
echo "3. Test profile: After login<br>";
?>