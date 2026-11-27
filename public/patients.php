<?php
require_once 'includes/init.php';
require_role('staff'); // স্টাফ ও অ্যাডমিন দেখতে পারবে
include 'includes/header.php';

$pdo = db();
$search = $_GET['search'] ?? '';

// সার্চ এবং ফেচ
if ($search) {
    $stmt = $pdo->prepare("SELECT p.id, u.name, u.email, p.phone FROM patients p JOIN users u ON p.user_id = u.id WHERE u.name LIKE ? OR u.email LIKE ?");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT p.id, u.name, u.email, p.phone FROM patients p JOIN users u ON p.user_id = u.id");
}
$patients = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Patient Directory</h2>
    <form method="GET" class="d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by name/email..." value="<?= e($search) ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
</div>

<table class="table bg-white shadow-sm">
    <thead class="table-dark">
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th></tr>
    </thead>
    <tbody>
        <?php foreach($patients as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= e($p['name']) ?></td>
            <td><?= e($p['email']) ?></td>
            <td><?= e($p['phone'] ?? 'N/A') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>