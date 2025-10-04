<?php
require_once 'config.php';

header('Content-Type: application/json');

$redis = getRedisManager();
echo json_encode([
    'connected' => $redis->isConnected(),
    'timestamp' => time()
]);
?>
