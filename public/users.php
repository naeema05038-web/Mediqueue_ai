<?php
require_once 'includes/init.php';
require_role('admin');
include 'includes/header.php';

$pdo = db();
$message = '';

if (isset($_POST['change_role'])) {
    $userId = (int)$_POST['user_id'];
    $newRole = $_POST['role'];
    if (in_array($newRole, ['patient', 'staff', 'admin'])) {
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$newRole, $userId]);
        $message = "User role updated!";
    }
}

$users = $pdo->query("SELECT * FROM users ORDER BY id ASC")->fetchAll();
?>

<h2>Manage Users</h2>
<?php if($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>

<table class="table bg-white shadow-sm mt-3">
    <thead class="table-dark">
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Current Role</th><th>Change Role</th></tr>
    </thead>
    <tbody>
        <?php foreach($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= e($u['name']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><span class="badge bg-secondary"><?= ucfirst($u['role']) ?></span></td>
            <td>
                <form method="POST" class="d-flex">
                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                    <select name="role" class="form-select form-select-sm me-2">
                        <option value="patient" <?= $u['role']=='patient'?'selected':'' ?>>Patient</option>
                        <option value="staff" <?= $u['role']=='staff'?'selected':'' ?>>Staff</option>
                        <option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Admin</option>
                    </select>
                    <button type="submit" name="change_role" class="btn btn-sm btn-primary">Update</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>