<?php
echo "<h2>PHP Extensions Check</h2>";

// Check Redis
if (extension_loaded('redis')) {
    echo "✅ Redis extension: LOADED<br>";
    echo "Redis version: " . phpversion('redis') . "<br>";
} else {
    echo "❌ Redis extension: NOT LOADED<br>";
}

// Check MongoDB
if (extension_loaded('mongodb')) {
    echo "✅ MongoDB extension: LOADED<br>";
} else {
    echo "❌ MongoDB extension: NOT LOADED<br>";
}

// List all loaded extensions
echo "<h3>All Loaded Extensions:</h3>";
$extensions = get_loaded_extensions();
sort($extensions);
echo implode(", ", $extensions);

// Check php.ini file
echo "<h3>PHP Configuration:</h3>";
echo "php.ini location: " . php_ini_loaded_file() . "<br>";
echo "Extensions directory: " . ini_get('extension_dir') . "<br>";

// Check if redis.dll exists
$ext_dir = ini_get('extension_dir');
$redis_dll = $ext_dir . DIRECTORY_SEPARATOR . 'php_redis.dll';
echo "Redis DLL Path: " . $redis_dll . "<br>";
echo "Redis DLL Exists: " . (file_exists($redis_dll) ? '✅ YES' : '❌ NO') . "<br>";
?>