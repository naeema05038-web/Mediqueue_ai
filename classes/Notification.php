<?php
require_once '../includes/init.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error']);
    exit;
}

$pdo = db();
$stmt = $pdo->prepare("SELECT message FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY id DESC LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$notif = $stmt->fetch();

if ($notif) {
    $update = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $update->execute([$_SESSION['user_id']]);

    echo json_encode(['status' => 'success', 'has_unread' => true, 'message' => $notif['message']]);
} else {
    echo json_encode(['status' => 'success', 'has_unread' => false]);
}
?>