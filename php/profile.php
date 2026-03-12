<?php
header('Content-Type: application/json');
require_once 'db.php';

$action        = $_POST['action'] ?? '';
$session_token = $_POST['session_token'] ?? '';
$user_id       = $_POST['user_id'] ?? '';

if (!$session_token || !$user_id) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']); exit;
}

$redis        = getRedis();
$session_data = $redis->get("session:" . $session_token);

if (!$session_data) {
    echo json_encode(['success' => false, 'message' => 'Invalid session']); exit;
}

$session = json_decode($session_data, true);
if ((int)$session['user_id'] !== (int)$user_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid session']); exit;
}

$db         = getMongo();
$collection = $db->profiles;

if ($action === 'get') {
    $profile = $collection->findOne(['user_id' => (int)$user_id]);
    if ($profile) {
        echo json_encode(['success' => true, 'profile' => [
            'full_name' => $profile['full_name'] ?? '',
            'age'       => $profile['age'] ?? '',
            'dob'       => $profile['dob'] ?? '',
            'contact'   => $profile['contact'] ?? '',
            'address'   => $profile['address'] ?? '',
            'bio'       => $profile['bio'] ?? ''
        ]]);
    } else {
        echo json_encode(['success' => true, 'profile' => null]);
    }
} elseif ($action === 'update') {
    $profileData = [
        'user_id'    => (int)$user_id,
        'full_name'  => trim($_POST['full_name'] ?? ''),
        'age'        => (int)($_POST['age'] ?? 0),
        'dob'        => trim($_POST['dob'] ?? ''),
        'contact'    => trim($_POST['contact'] ?? ''),
        'address'    => trim($_POST['address'] ?? ''),
        'bio'        => trim($_POST['bio'] ?? ''),
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ];
    $collection->updateOne(
        ['user_id' => (int)$user_id],
        ['$set' => $profileData],
        ['upsert' => true]
    );
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action.']);
}
?>
