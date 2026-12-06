<?php
require_once 'includes/init.php';
require_role('admin');
include 'includes/header.php';

$pdo = db();
$message = '';

if (isset($_POST['add_staff'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (!empty($name) && !empty($email) && !empty($password)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'staff')");
            $stmt->execute([$name, $email, $hash]);
            $message = "Staff account created successfully!";
        } catch (Exception $e) {
            $message = "Error: Email might already exist.";
        }
    }
}

$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">Manage Users</h2>
</div>

<?php if($message): ?><div class="alert alert-info"><?= e($message) ?></div><?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm p-4 mb-4">
            <h5 class="fw-bold mb-3">Add New Staff</h5>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g., Nurse Joy">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required placeholder="staff@mediqueue.com">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="text" name="password" class="form-control" required placeholder="Enter password">
                </div>
                <button type="submit" name="add_staff" class="btn btn-primary w-100">Create Staff</button>
            </form>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm p-0">
            <table class="table mb-0">
                <thead class="table-dark">
                    <tr><th class="ps-3">Name</th><th>Email</th><th>Role</th></tr>
                </thead>
                <tbody>
                    <?php foreach($users as $u): ?>
                    <tr>
                        <td class="ps-3"><?= e($u['name']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td>
                            <span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : ($u['role'] === 'staff' ? 'bg-warning text-dark' : 'bg-primary') ?>">
                                <?= ucfirst($u['role']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>