<?php
class Notification {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function send($userId, $tokenId, $message) {
        $stmt = $this->pdo->prepare("INSERT INTO notifications (user_id, token_id, message) VALUES (?, ?, ?)");
        return $stmt->execute([$userId, $tokenId, $message]);
    }

    public function getUnread($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
?>