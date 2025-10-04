<?php
echo "<h2>Detailed Redis Debug</h2>";

// Check extension directory
$ext_dir = ini_get('extension_dir');
echo "Extension directory: " . $ext_dir . "<br>";

// Check Redis DLL
$redis_dll = $ext_dir . '\\php_redis.dll';
echo "Redis DLL: " . $redis_dll . "<br>";
echo "DLL exists: " . (file_exists($redis_dll) ? '✅ YES' : '❌ NO') . "<br>";

if (file_exists($redis_dll)) {
    echo "File size: " . filesize($redis_dll) . " bytes<br>";
    echo "Last modified: " . date('Y-m-d H:i:s', filemtime($redis_dll)) . "<br>";
    
    // Check if DLL is loadable
    if (function_exists('dl')) {
        echo "Attempting to load DLL manually...<br>";
        $loaded = @dl('php_redis.dll');
        echo "Manual load: " . ($loaded ? '✅ SUCCESS' : '❌ FAILED') . "<br>";
        if (!$loaded) {
            $error = error_get_last();
            echo "Error: " . $error['message'] . "<br>";
        }
    }
}

// Check php.ini
echo "<h3>php.ini Check:</h3>";
$php_ini = php_ini_loaded_file();
echo "php.ini: " . $php_ini . "<br>";

if (file_exists($php_ini)) {
    $content = file_get_contents($php_ini);
    if (preg_match('/extension\s*=\s*redis/m', $content)) {
        echo "extension=redis: ✅ FOUND<br>";
    } else {
        echo "extension=redis: ❌ NOT FOUND<br>";
    }
}

// Check PHP requirements
echo "<h3>PHP Configuration:</h3>";
echo "Version: " . PHP_VERSION . "<br>";
echo "Architecture: " . (PHP_INT_SIZE === 8 ? 'x64' : 'x86') . "<br>";
echo "Thread Safety: " . (ZEND_THREAD_SAFE ? 'Enabled' : 'Disabled') . "<br>";
echo "Compiler: " . PHP_EXTRA_VERSION . "<br>";

// Check for dependency issues
echo "<h3>Dependencies:</h3>";
echo "igbinary: " . (extension_loaded('igbinary') ? '✅ LOADED' : '❌ NOT LOADED') . "<br>";
echo "msgpack: " . (extension_loaded('msgpack') ? '✅ LOADED' : '❌ NOT LOADED') . "<br>";

echo "<h3>Required DLL Name:</h3>";
echo "You need: <strong>php_redis-5.3.8-8.2-ts-vs16-x64.zip</strong><br>";
?>