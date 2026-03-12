<?php
define('MYSQL_HOST', 'localhost');
define('MYSQL_USER', 'intern_user');
define('MYSQL_PASS', 'StrongPass@123');
define('MYSQL_DB',   'internship_db');
define('MONGO_URI',  'mongodb://localhost:27017');
define('MONGO_DB',   'internship_profiles');
define('REDIS_HOST', '127.0.0.1');
define('REDIS_PORT', 6379);

function getMysql() {
    $conn = new mysqli(MYSQL_HOST, MYSQL_USER, MYSQL_PASS, MYSQL_DB);
    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'message' => 'MySQL failed: ' . $conn->connect_error]));
    }
    return $conn;
}

function getMongo() {
    require_once __DIR__ . '/../vendor/autoload.php';
    $client = new MongoDB\Client(MONGO_URI);
    return $client->{MONGO_DB};
}

function getRedis() {
    $redis = new Redis();
    $redis->connect(REDIS_HOST, REDIS_PORT);
    return $redis;
}
?>
