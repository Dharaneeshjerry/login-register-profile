<?php
session_start();
require_once 'config.php';
require_once 'redis_config.php';

if (isset($_SESSION['user_id'])) {
    $redis = getRedisManager();
    $redis->deleteUserSession($_SESSION['user_id']);
}

session_destroy();
header("Location: ../login.html?logout=success");
exit();
?>