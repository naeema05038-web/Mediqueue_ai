<?php
// classes/Token.php

class Token {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function createToken($patientId, $serviceId, $symptoms, $urgency) {
        $stmt = $this->pdo->query("SELECT MAX(token_number) as max_token FROM tokens WHERE DATE(created_at) = CURDATE()");
        $row = $stmt->fetch();
        $newTokenNumber = $row['max_token'] ? $row['max_token'] + 1 : 1;

        $stmt = $this->pdo->prepare("INSERT INTO tokens (patient_id, service_id, token_number, symptoms, urgency, status) VALUES (?, ?, ?, ?, ?, 'waiting')");
        $stmt->execute([$patientId, $serviceId, $newTokenNumber, $symptoms, $urgency]);
        
        $tokenId = $this->pdo->lastInsertId();

        $stmtLog = $this->pdo->prepare("INSERT INTO ai_actions (token_id, action, input_text, output_value) VALUES (?, 'score_urgency', ?, ?)");
        $stmtLog->execute([$tokenId, $symptoms, "Urgency: $urgency"]);

        return $newTokenNumber;
    }
}
?>