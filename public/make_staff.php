<?php
require_once 'public/includes/init.php';
require_role('admin');
include 'public/includes/header.php';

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

<h2>Manage Users (Staff & Patients)</h2>
<?php if($message): ?><div class="alert alert-info"><?= e($message) ?></div><?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm p-4 mb-4">
            <h5 class="fw-bold">Add New Staff</h5>
            <form method="POST">
                <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Staff Name" required></div>
                <div class="mb-2"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                <div class="mb-2"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
                <button type="submit" name="add_staff" class="btn btn-primary w-100">Create Staff</button>
            </form>
        </div>
    </div>
    
    <div class="col-md-8">
        <table class="table bg-white shadow-sm">
            <thead class="table-dark">
                <tr><th>Name</th><th>Email</th><th>Role</th></tr>
            </thead>
            <tbody>
                <?php foreach($users as $u): ?>
                <tr>
                    <td><?= e($u['name']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="badge bg-secondary"><?= ucfirst($u['role']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>