<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../public/includes/init.php';
require_once __DIR__ . '/../classes/Queue.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$pdo = db();

// ১. পেশেন্টের স্ট্যাটাস
if ($action === 'my_status' && isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT id FROM tokens WHERE patient_id = (SELECT id FROM patients WHERE user_id = ?) AND status = 'waiting' LIMIT 1");
    $stmt->execute([$_SESSION['user_id']]);
    $token = $stmt->fetch();

    if ($token) {
        $queueClass = new Queue($pdo);
        $fullQueue = $queueClass->getOrderedQueue();
        $ahead = 0;
        $wait = 0;
        
        foreach ($fullQueue as $t) {
            if ($t['id'] == $token['id']) break;
            $ahead++;
            $wait += $t['avg_minutes'];
        }
        echo json_encode(['status' => 'success', 'data' => ['ahead' => $ahead, 'wait_time' => $wait, 'status' => 'waiting']]);
    } else {
        echo json_encode(['status' => 'success', 'data' => ['status' => 'called']]); 
    }
    exit;
}

// ২. Call Next
if ($action === 'call_next' && $_SESSION['role'] === 'staff') {
    $tokenId = (int)$_GET['token_id']; // 🚨 এখানে $_GET ব্যবহার করা হলো
    $stmt = $pdo->prepare("UPDATE tokens SET status = 'called', called_at = NOW() WHERE id = ?");
    $stmt->execute([$tokenId]);
    
    $stmtUser = $pdo->prepare("SELECT p.user_id FROM tokens t JOIN patients p ON t.patient_id = p.id WHERE t.id = ?");
    $stmtUser->execute([$tokenId]);
    $userId = $stmtUser->fetchColumn();

    if ($userId) {
        $stmtNotif = $pdo->prepare("INSERT INTO notifications (user_id, token_id, message) VALUES (?, ?, 'Your turn! Please go to the room.')");
        $stmtNotif->execute([$userId, $tokenId]);
    }
    echo json_encode(['status' => 'success']);
    exit;
}

// 🚨 ৩. Mark Done (এখানেও $_GET ব্যবহার করা হলো)
if ($action === 'mark_done' && $_SESSION['role'] === 'staff') {
    $tokenId = (int)$_GET['token_id']; // 🚨 এখানে $_GET ব্যবহার করা হলো
    $stmt = $pdo->prepare("UPDATE tokens SET status = 'done', done_at = NOW() WHERE id = ?");
    $stmt->execute([$tokenId]);
    echo json_encode(['status' => 'success']);
    exit;
}

// ৪. Override
if ($action === 'override' && $_SESSION['role'] === 'staff') {
    $tokenId = (int)$_GET['token_id'];
    $newUrg = (int)$_GET['new_urgency'];
    $reason = $_GET['reason'];
    
    $stmt = $pdo->prepare("SELECT urgency FROM tokens WHERE id = ?");
    $stmt->execute([$tokenId]);
    $oldUrg = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("UPDATE tokens SET urgency = ? WHERE id = ?");
    $stmt->execute([$newUrg, $tokenId]);
    
    $stmtLog = $pdo->prepare("INSERT INTO overrides (token_id, staff_id, old_value, new_value, reason) VALUES (?, ?, ?, ?, ?)");
    $stmtLog->execute([$tokenId, $_SESSION['user_id'], $oldUrg, $newUrg, $reason]);
    
    echo json_encode(['status' => 'success']);
    exit;
}

// ৫. Cancel Token
if ($action === 'cancel_token' && isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT id FROM tokens WHERE patient_id = (SELECT id FROM patients WHERE user_id = ?) AND status = 'waiting' LIMIT 1");
    $stmt->execute([$_SESSION['user_id']]);
    $token = $stmt->fetch();

    if ($token) {
        $stmtUpdate = $pdo->prepare("UPDATE tokens SET status = 'cancelled' WHERE id = ?");
        $stmtUpdate->execute([$token['id']]);
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No active token found.']);
    }
    exit;
}

// কোনো অ্যাকশন না মিললে
echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
?>