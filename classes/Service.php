<?php

class Service {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        return $this->pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM services WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($name, $room, $avgMinutes) {
        $stmt = $this->pdo->prepare("INSERT INTO services (name, room, avg_minutes) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $room, $avgMinutes]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM services WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>