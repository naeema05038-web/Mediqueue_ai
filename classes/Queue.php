<?php

class Queue {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getOrderedQueue() {
        $stmt = $this->pdo->query("
            SELECT t.*, p.user_id, u.name, s.name as service_name, s.room, s.avg_minutes 
            FROM tokens t
            JOIN patients p ON t.patient_id = p.id
            JOIN users u ON p.user_id = u.id
            JOIN services s ON t.service_id = s.id
            WHERE t.status = 'waiting'
            ORDER BY t.urgency DESC, t.created_at ASC
        ");
        return $stmt->fetchAll();
    }

    public function calculateWaitTime($tokenId) {
        $queue = $this->getOrderedQueue();
        $waitTime = 0;

        foreach ($queue as $token) {
            if ($token['id'] == $tokenId) break; // এই টোকেনে পৌঁছে গেলে থামবে
            $waitTime += $token['avg_minutes'];
        }
        return $waitTime;
    }
}
?>