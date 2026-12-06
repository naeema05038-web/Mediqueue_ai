<?php
require_once 'includes/init.php';
require_role('staff');
require_once '../classes/Queue.php';

$pdo = db();

$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$query = "SELECT t.*, u.name as patient_name, s.name as service_name, s.room 
          FROM tokens t 
          JOIN patients p ON t.patient_id = p.id 
          JOIN users u ON p.user_id = u.id 
          JOIN services s ON t.service_id = s.id 
          WHERE t.status = 'waiting'";

$params = [];
if (!empty($search)) {
    $query .= " AND (u.name LIKE ? OR t.token_number LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$countQuery = str_replace("SELECT t.*, u.name as patient_name, s.name as service_name, s.room", "SELECT COUNT(*)", $query);
$stmtCount = $pdo->prepare($countQuery);
$stmtCount->execute($params);
$totalRecords = $stmtCount->fetchColumn();
$totalPages = ceil($totalRecords / $limit);

$query .= " ORDER BY t.urgency DESC, t.created_at ASC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$queue = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Staff Queue Panel</h2>
    <span class="badge bg-primary fs-6">Live Updates</span>
</div>

<!-- Search Bar -->
<form method="GET" class="mb-3 d-flex">
    <input type="text" name="search" class="form-control me-2" placeholder="Search by patient name or token..." value="<?= e($search) ?>">
    <button type="submit" class="btn btn-primary">Search</button>
</form>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Token</th>
                    <th>Patient Name</th>
                    <th>Symptoms</th>
                    <th>Urgency</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($queue)): ?>
                    <tr><td colspan="5" class="text-center py-4">No patients in queue.</td></tr>
                <?php endif; ?>
                
                <?php foreach ($queue as $row): ?>
                    <tr>
                        <td><h4 class="fw-bold">#<?= $row['token_number'] ?></h4></td>
                        <td><?= e($row['patient_name']) ?></td>
                        <td><small><?= e($row['symptoms']) ?></small></td>
                        <td>
                            <?php 
                            $urg = $row['urgency'];
                            $badge = 'bg-success'; // 1-2
                            if($urg >= 4) $badge = 'bg-danger';
                            elseif($urg == 3) $badge = 'bg-warning text-dark';
                            ?>
                            <span class="badge <?= $badge ?> fs-6"><?= $urg ?>/5</span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-success" onclick="callNext(<?= $row['id'] ?>)">Call Next</button>
                            <button class="btn btn-sm btn-outline-danger" onclick="override(<?= $row['id'] ?>)">Override</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<nav class="mt-3">
    <ul class="pagination justify-content-center">
        <?php for($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>

<script>
async function callNext(tokenId) {
    if(!confirm("Call this patient to the room?")) return;
    let res = await fetch('../api/queue.php?action=call_next', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `token_id=${tokenId}`
    });
    let data = await res.json();
    if(data.status === 'success') window.location.reload();
}

function override(tokenId) {
    let newUrg = prompt("Enter new Urgency (1-5):");
    let reason = prompt("Enter reason for override:");
    if(newUrg && reason) {
        fetch('../api/queue.php?action=override', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `token_id=${tokenId}&new_urgency=${newUrg}&reason=${reason}`
        }).then(res => res.json()).then(data => {
            if(data.status === 'success') window.location.reload();
            else alert(data.message);
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>