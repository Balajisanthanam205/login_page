<?php
header('Content-Type: application/json');
require_once 'db.php';

$action = $_POST['action'] ?? 'login';

if ($action === 'logout') {
    $token = $_POST['session_token'] ?? '';
    if ($token) { $redis = getRedis(); $redis->del("session:" . $token); }
    echo json_encode(['success' => true]); exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required.']); exit;
}

$conn = getMysql();
$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($user_id, $username, $hashed_password);
$stmt->fetch();
$stmt->close(); $conn->close();

if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'No account found with this email.']); exit;
}
if (!password_verify($password, $hashed_password)) {
    echo json_encode(['success' => false, 'message' => 'Incorrect password.']); exit;
}

$session_token = bin2hex(random_bytes(32));
$redis = getRedis();
$redis->setex("session:" . $session_token, 7200, json_encode([
    'user_id'  => $user_id,
    'username' => $username,
    'email'    => $email
]));

echo json_encode([
    'success'       => true,
    'session_token' => $session_token,
    'user_id'       => $user_id,
    'username'      => $username
]);
?>
