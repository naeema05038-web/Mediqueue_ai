<?php
require_once '../includes/init.php'; 
require_once '../classes/Queue.php';

header('Content-Type: application/json');
$action = $_GET['action'] ?? '';
$pdo = db();

if ($action === 'my_status' && isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT id, token_number FROM tokens WHERE patient_id = (SELECT id FROM patients WHERE user_id = ?) AND status = 'waiting' LIMIT 1");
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
        echo json_encode(['status' => 'success', 'data' => ['status' => 'called']]); // Called or done
    }
    exit;
}

if ($action === 'call_next' && $_SESSION['role'] === 'staff') {
    $tokenId = $_POST['token_id'];
    $stmt = $pdo->prepare("UPDATE tokens SET status = 'called', called_at = NOW() WHERE id = ?");
    $stmt->execute([$tokenId]);
    echo json_encode(['status' => 'success']);
    exit;
}

if ($action === 'override' && $_SESSION['role'] === 'staff') {
    $tokenId = $_POST['token_id'];
    $newUrg = $_POST['new_urgency'];
    $reason = $_POST['reason'];
    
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

echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
?>