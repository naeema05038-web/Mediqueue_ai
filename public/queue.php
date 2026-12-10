<?php
require_once 'includes/init.php';
require_role('staff'); 

$pdo = db();
$search = $_GET['search'] ?? '';

// waiting এবং called দুটোই আনা হচ্ছে
$query = "SELECT t.*, u.name as patient_name, s.name as service_name 
          FROM tokens t 
          JOIN patients p ON t.patient_id = p.id 
          JOIN users u ON p.user_id = u.id 
          JOIN services s ON t.service_id = s.id 
          WHERE t.status IN ('waiting', 'called')";

$params = [];
if (!empty($search)) {
    $query .= " AND (u.name LIKE ? OR t.token_number LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$query .= " ORDER BY t.urgency DESC, t.created_at ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$queue = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">Queue</h2>
    <button class="btn btn-success" onclick="callNextFirst()">Call Next</button>
</div>
<p class="text-muted small">Highest urgency first, then arrival time. Live: refreshes every few seconds.</p>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Search name or token" value="<?= e($search) ?>">
    </div>
    <div class="col-md-3">
        <select class="form-select"><option>All statuses</option></select>
    </div>
    <div class="col-md-3">
        <select class="form-select"><option>All services</option></select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">Search</button>
    </div>
</form>

<div class="card p-0 shadow-sm border-0">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-light">
            <tr>
                <th class="ps-4">Token</th>
                <th>Patient</th>
                <th>Symptoms</th>
                <th>Service</th>
                <th>Urgency</th>
                <th>Wait</th>
                <th>Status</th>
                <th class="text-end pe-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($queue)): ?>
                <tr><td colspan="8" class="text-center py-4 text-muted">No patients in queue.</td></tr>
            <?php endif; ?>
            
            <?php foreach ($queue as $row): ?>
                <?php 
                    $urg = $row['urgency'];
                    $badge = 'bg-success';
                    if($urg == 5) $badge = 'bg-danger';
                    elseif($urg == 4) $badge = 'bg-warning text-dark';
                    elseif($urg == 3) $badge = 'bg-warning text-dark';
                    elseif($urg == 2) $badge = 'bg-primary';
                ?>
                <tr>
                    <td class="ps-4 fw-bold"><?= e($row['token_number']) ?></td>
                    <td><?= e($row['patient_name']) ?></td>
                    <td class="text-muted small"><?= e($row['symptoms']) ?></td>
                    <td><?= e($row['service_name']) ?></td>
                    <td><span class="badge <?= $badge ?> rounded-pill px-3"><?= $urg ?></span></td>
                    <td>Next</td>
                    <td>
                        <span class="badge <?= $row['status'] == 'called' ? 'bg-danger' : 'bg-secondary' ?>">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-outline-dark" onclick="override(<?= $row['id'] ?>)">Override</button>
                        
                        <?php if($row['status'] == 'waiting'): ?>
                            <button class="btn btn-sm btn-primary" onclick="callNext(<?= $row['id'] ?>)">Call</button>
                        <?php else: ?>
                            <button class="btn btn-sm btn-success" onclick="markDone(<?= $row['id'] ?>)">Done</button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function callNextFirst() {
    let firstRow = document.querySelector('tbody tr');
    if(firstRow) {
        let btn = firstRow.querySelector('button.btn-primary');
        if(btn) btn.click();
        else alert("No waiting patients to call.");
    } else {
        alert("No patients in queue.");
    }
}

async function callNext(tokenId) {
    if(!confirm("Call this patient to the room?")) return;
    let url = `../api/queue.php?action=call_next&token_id=${tokenId}`;
    try {
        let res = await fetch(url, { method: 'POST' });
        let data = await res.json();
        if(data.status === 'success') window.location.reload();
        else alert("Error: " + data.message);
    } catch (e) {
        alert("Fetch Error: " + e.message);
    }
}

// 🚨 নতুন আপডেট: token_id সরাসরি URL-এ পাঠানো হচ্ছে
async function markDone(tokenId) {
    if(!confirm("Is the consultation finished for this patient?")) return;
    
    let url = `../api/queue.php?action=mark_done&token_id=${tokenId}`;

    try {
        let res = await fetch(url, { method: 'POST' });
        let data = await res.json();
        
        if(data.status === 'success') {
            window.location.reload();
        } else {
            alert("API Error: " + data.message);
        }
    } catch (error) {
        alert("Server Error: " + error.message);
    }
}

function override(tokenId) {
    let newUrg = prompt("Enter new Urgency (1-5):");
    if(!newUrg) return;
    let reason = prompt("Enter reason for override:");
    if(!reason) return;

    let url = `../api/queue.php?action=override&token_id=${tokenId}&new_urgency=${newUrg}&reason=${encodeURIComponent(reason)}`;

    fetch(url, { method: 'POST' })
    .then(res => res.json()).then(data => {
        if(data.status === 'success') window.location.reload();
        else alert(data.message);
    });
}
</script>

<?php include 'includes/footer.php'; ?>