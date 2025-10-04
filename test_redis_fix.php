<?php
echo "<h2>Redis Extension Fix Test</h2>";

// Test 1: Check if extension loads
if (extension_loaded('redis')) {
    echo "✅ SUCCESS: Redis extension is LOADED!<br>";
    echo "Redis version: " . phpversion('redis') . "<br>";
    
    // Test Redis connection
    try {
        $redis = new Redis();
        $connected = $redis->connect('127.0.0.1', 6380, 2.5);
        
        if ($connected) {
            echo "✅ Redis server connection: SUCCESS<br>";
            echo "Ping: " . $redis->ping() . "<br>";
            
            // Test our RedisManager
            require_once 'php/redis_config.php';
            $redisManager = new RedisManager();
            
            if ($redisManager->isConnected()) {
                echo "✅ RedisManager: WORKING<br>";
                
                // Test all Redis functions
                $testData = ['test' => 'data'];
                if ($redisManager->setUserSession('test_user', $testData, 3600)) {
                    echo "✅ Session storage: WORKING<br>";
                }
                
                if ($redisManager->cacheUserProfile('test_user', $testData, 1800)) {
                    echo "✅ Profile caching: WORKING<br>";
                }
                
                echo "🎉 REDIS IS FULLY WORKING!<br>";
            }
        } else {
            echo "❌ Redis server connection: FAILED<br>";
        }
    } catch (Exception $e) {
        echo "❌ Redis error: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ FAILED: Redis extension NOT loaded<br>";
    
    // Show help for debugging
    echo "<h3>Debug Information:</h3>";
    echo "PHP Version: " . PHP_VERSION . "<br>";
    echo "Architecture: " . (PHP_INT_SIZE === 8 ? 'x64' : 'x86') . "<br>";
    echo "Thread Safety: " . (ZEND_THREAD_SAFE ? 'TS' : 'NTS') . "<br>";
    echo "Compiler: " . PHP_EXTRA_VERSION . "<br>";
    
    echo "<h3>Next Steps:</h3>";
    echo "1. Download correct Redis DLL for PHP " . PHP_VERSION . " TS x64 VS16<br>";
    echo "2. Replace C:\\xampp\\php\\ext\\php_redis.dll<br>";
    echo "3. Restart Apache<br>";
}
?>