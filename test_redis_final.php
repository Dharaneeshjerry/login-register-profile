<?php
echo "<h2>Redis Installation Test</h2>";

// Check Redis
if (extension_loaded('redis')) {
    echo "✅ Redis extension: LOADED<br>";
    echo "Redis version: " . phpversion('redis') . "<br>";
} else {
    echo "❌ Redis extension: NOT LOADED<br>";
}

// Check MongoDB (should be loaded)
if (extension_loaded('mongodb')) {
    echo "✅ MongoDB extension: LOADED<br>";
} else {
    echo "❌ MongoDB extension: NOT LOADED<br>";
}

// Test Redis connection
try {
    $redis = new Redis();
    $connected = $redis->connect('127.0.0.1', 6379, 2.5);
    
    if ($connected) {
        echo "✅ Redis server: CONNECTED<br>";
        echo "Ping response: " . $redis->ping() . "<br>";
        
        // Test a simple operation
        $redis->set('test', 'Hello Redis!');
        echo "Test value: " . $redis->get('test') . "<br>";
    } else {
        echo "⚠️ Redis server: NOT CONNECTED (but extension works)<br>";
        echo "Make sure Redis server is running on localhost:6379<br>";
    }
} catch (Exception $e) {
    echo "❌ Redis error: " . $e->getMessage() . "<br>";
}

echo "<br><strong>All loaded extensions:</strong><br>";
echo implode(", ", get_loaded_extensions());
?>