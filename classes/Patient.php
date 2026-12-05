<?php

class Patient {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getProfileByUserId($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM patients WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function updateProfile($patientId, $phone, $dob) {
        $stmt = $this->pdo->prepare("UPDATE patients SET phone = ?, date_of_birth = ? WHERE id = ?");
        return $stmt->execute([$phone, $dob, $patientId]);
    }
}
?>