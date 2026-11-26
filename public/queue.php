<?php
require_once 'includes/init.php';
require_role('staff');
require_once '../classes/Queue.php';

$queueClass = new Queue(db());
$queue = $queueClass->getOrderedQueue();

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Staff Queue Panel</h2>
    <span class="badge bg-primary fs-6">Live Updates Active</span>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Token</th>
                    <th>Patient Name</th>
                    <th>Symptoms</th>
                    <th>Urgency (AI)</th>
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
                        <td><?= e($row['name']) ?></td>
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

<script>
async function callNext(tokenId) {
    if(!confirm("Call this patient to the room?")) return;
    let res = await fetch('../api/queue.php?action=call_next', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `token_id=${tokenId}`
    });
    let data = await res.json();
    if(data.status === 'success') {
        window.location.reload();
    } else {
        alert("Error: " + data.message);
    }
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