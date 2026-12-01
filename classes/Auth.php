<?php
class Auth {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function register($name, $email, $password, $phone) {
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) return "Email already exists.";

        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'patient')");
            $stmt->execute([$name, $email, $hash]);
            $userId = $this->pdo->lastInsertId();
            $this->pdo->prepare("INSERT INTO patients (user_id, phone) VALUES (?, ?)")->execute([$userId, $phone]);
            $this->pdo->commit();
            return true;
        } catch (Exception $e) { $this->pdo->rollBack(); return "Error: " . $e->getMessage(); }
    }

    public function login($email, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) return "Invalid email or password.";
        if ($user['locked_until'] && strtotime($user['locked_until']) > time()) return "Account locked. Try later.";

        if (password_verify($password, $user['password_hash'])) {
            $this->pdo->prepare("UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?")->execute([$user['id']]);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            return true;
        } else {
            $attempts = $user['failed_attempts'] + 1;
            if ($attempts >= 5) {
                $lockTime = date('Y-m-d H:i:s', strtotime('+15 minutes'));
                $this->pdo->prepare("UPDATE users SET failed_attempts = ?, locked_until = ? WHERE id = ?")->execute([$attempts, $lockTime, $user['id']]);
                return "Too many failed attempts. Locked for 15 minutes.";
            }
            $this->pdo->prepare("UPDATE users SET failed_attempts = ? WHERE id = ?")->execute([$attempts, $user['id']]);
            return "Invalid email or password.";
        }
    }
}

?>