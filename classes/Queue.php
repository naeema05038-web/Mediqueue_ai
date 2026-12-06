<?php
// classes/Queue.php

class Queue {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    
    public function getOrderedQueue() {
        $stmt = $this->pdo->query("
            SELECT t.*, p.user_id, u.name as patient_name, u.phone, 
                   s.name as service_name, s.room, s.avg_minutes 
            FROM tokens t
            JOIN patients p ON t.patient_id = p.id
            JOIN users u ON p.user_id = u.id
            JOIN services s ON t.service_id = s.id
            WHERE t.status = 'waiting'
            ORDER BY t.urgency DESC, t.created_at ASC
        ");
        return $stmt->fetchAll();
    }

    public function getPatientStatus($patientId) {
        $stmt = $this->pdo->prepare("SELECT id, token_number, service_id FROM tokens WHERE patient_id = ? AND status = 'waiting' LIMIT 1");
        $stmt->execute([$patientId]);
        $myToken = $stmt->fetch();

        if (!$myToken) {
            return null;
        }

        $fullQueue = $this->getOrderedQueue();
        $ahead = 0;
        $waitTime = 0;

        foreach ($fullQueue as $token) {
            if ($token['id'] == $myToken['id']) {
                break; 
            }
            $ahead++;
            $waitTime += $token['avg_minutes']; 
        }

        return [
            'token_number' => $myToken['token_number'],
            'ahead' => $ahead,
            'wait_time' => $waitTime
        ];
    }

    public function getFilteredQueue($search = '', $serviceId = '') {
        $query = "
            SELECT t.*, u.name as patient_name, s.name as service_name, s.room 
            FROM tokens t
            JOIN patients p ON t.patient_id = p.id
            JOIN users u ON p.user_id = u.id
            JOIN services s ON t.service_id = s.id
            WHERE t.status = 'waiting'
        ";
        
        $params = [];

        if (!empty($search)) {
            $query .= " AND (u.name LIKE ? OR t.token_number LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        if (!empty($serviceId)) {
            $query .= " AND t.service_id = ?";
            $params[] = $serviceId;
        }

        $query .= " ORDER BY t.urgency DESC, t.created_at ASC";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
?>