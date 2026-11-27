<?php
require_once 'includes/init.php';
require_role('admin');
include 'includes/header.php';

$pdo = db();
$message = '';


if (isset($_POST['add_service'])) {
    $name = trim($_POST['name']);
    $room = trim($_POST['room']);
    $avg = (int)$_POST['avg_minutes'];
    
    if (!empty($name) && !empty($room)) {
        $stmt = $pdo->prepare("INSERT INTO services (name, room, avg_minutes) VALUES (?, ?, ?)");
        $stmt->execute([$name, $room, $avg]);
        $message = "Service added successfully!";
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: services.php");
    exit;
}

$services = $pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();
?>

<h2>Manage Services</h2>
<?php if($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header">Add New Service</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Service Name" required></div>
                    <div class="mb-2"><input type="text" name="room" class="form-control" placeholder="Room (e.g. 101)" required></div>
                    <div class="mb-2"><input type="number" name="avg_minutes" class="form-control" placeholder="Avg Minutes" value="15" required></div>
                    <button type="submit" name="add_service" class="btn btn-primary w-100">Add Service</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <table class="table bg-white shadow-sm">
            <thead class="table-dark">
                <tr><th>ID</th><th>Name</th><th>Room</th><th>Avg Min</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach($services as $s): ?>
                <tr>
                    <td><?= $s['id'] ?></td>
                    <td><?= e($s['name']) ?></td>
                    <td><?= e($s['room']) ?></td>
                    <td><?= $s['avg_minutes'] ?></td>
                    <td>
                        <a href="?delete=<?= $s['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this service?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>