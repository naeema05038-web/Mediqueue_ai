<?php
require_once 'includes/init.php';
require_login();

$pdo = db();
$message = '';
$msgType = 'info';

if (isset($_POST['update_info'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone'] ?? '');
    
    $stmt = $pdo->prepare("UPDATE users SET name = ? WHERE id = ?");
    $stmt->execute([$name, $_SESSION['user_id']]);
    
    if ($_SESSION['role'] === 'patient') {
        $stmt2 = $pdo->prepare("UPDATE patients SET phone = ? WHERE user_id = ?");
        $stmt2->execute([$phone, $_SESSION['user_id']]);
    }
    $_SESSION['name'] = $name;
    $message = "Profile updated successfully!";
    $msgType = 'success';
}

if (isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    
    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (password_verify($current, $user['password_hash'])) {
        if(strlen($new) >= 6) {
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $stmt->execute([$newHash, $_SESSION['user_id']]);
            $message = "Password changed successfully!";
            $msgType = 'success';
        } else {
            $message = "New password must be at least 6 characters.";
            $msgType = 'danger';
        }
    } else {
        $message = "Current password is incorrect.";
        $msgType = 'danger';
    }
}

$stmt = $pdo->prepare("SELECT u.name, u.email, p.phone FROM users u LEFT JOIN patients p ON u.id = p.user_id WHERE u.id = ?");
$stmt->execute([$_SESSION['user_id']]);
$userData = $stmt->fetch();

include 'includes/header.php';
?>

<div class="row mt-4">
    <div class="col-md-6 offset-md-3">
        <?php if($message): ?>
            <div class="alert alert-<?= $msgType ?>"><?= e($message) ?></div>
        <?php endif; ?>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">Edit Profile</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Email (Cannot be changed)</label>
                        <input type="email" class="form-control" value="<?= e($userData['email']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="<?= e($userData['name']) ?>" required>
                    </div>
                    <?php if ($_SESSION['role'] === 'patient'): ?>
                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?= e($userData['phone'] ?? '') ?>" required>
                    </div>
                    <?php endif; ?>
                    <button type="submit" name="update_info" class="btn btn-primary">Update Info</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-danger text-white">Change Password</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>New Password (min 6 chars)</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-danger">Change Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>