<?php
echo "<h2>Redis Loading Debug</h2>";

// Check if we can load Redis manually
if (!extension_loaded('redis')) {
    echo "Redis not loaded. Trying to load manually...<br>";
    
    // Try different ways to load
    if (function_exists('dl')) {
        echo "dl() function is available<br>";
        $result = @dl('php_redis.dll');
        if ($result) {
            echo "✅ Manual load SUCCESSFUL!<br>";
        } else {
            echo "❌ Manual load FAILED<br>";
            $error = error_get_last();
            echo "Error: " . $error['message'] . "<br>";
        }
    } else {
        echo "dl() function is disabled<br>";
    }
}

// Check PHP error log for Redis loading errors
echo "<h3>Checking for Redis loading errors...</h3>";
echo "Error log: " . ini_get('error_log') . "<br>";

// Check if there are dependency issues
echo "<h3>Dependency Check:</h3>";
echo "igbinary loaded: " . (extension_loaded('igbinary') ? '✅ YES' : '❌ NO') . "<br>";
echo "msgpack loaded: " . (extension_loaded('msgpack') ? '✅ YES' : '❌ NO') . "<br>";

// Try to create Redis object
echo "<h3>Testing Redis Object Creation:</h3>";
try {
    $redis = new Redis();
    echo "✅ Redis object created successfully!<br>";
} catch (Error $e) {
    echo "❌ Redis object creation failed: " . $e->getMessage() . "<br>";
}
?>