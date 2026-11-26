<?php
require_once 'includes/init.php';
require_role('patient');
require_once '../classes/Queue.php';

$pdo = db();
$stmt = $pdo->prepare("SELECT t.*, s.name as service_name, s.room FROM tokens t JOIN services s ON t.service_id = s.id WHERE t.patient_id = (SELECT id FROM patients WHERE user_id = ?) AND t.status IN ('waiting', 'called') ORDER BY t.id DESC LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$token = $stmt->fetch();

include 'includes/header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6 text-center">
        <div class="card shadow-sm border-primary">
            <div class="card-body">
                <h3 class="text-muted">Your Token</h3>
                <?php if ($token): ?>
                    <h1 class="display-1 fw-bold text-primary">#<?= $token['token_number'] ?></h1>
                    <h4 class="mb-4"><?= e($token['service_name']) ?> - <?= e($token['room']) ?></h4>
                    
                    <?php if ($token['status'] === 'called'): ?>
                        <div class="alert alert-warning fw-bold fs-4">⚠️ It's your turn! Please proceed to the room.</div>
                    <?php else: ?>
                        <p class="lead">Status: <strong>Waiting</strong></p>
                        <p>Urgency Level: <strong class="text-danger"><?= $token['urgency'] ?>/5</strong></p>
                        <!-- এখানে ডাইনামিকালি পজিশন আপডেট হবে -->
                        <div class="spinner-border text-primary d-none" id="loading"></div>
                        <div class="alert alert-info" id="status-box">
                            Checking live queue status...
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <h4 class="text-success">You have no active tokens.</h4>
                    <a href="join.php" class="btn btn-primary mt-3">Get a New Token</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- লাইভ আপডেটের জন্য JavaScript -->
<script>
async function updateQueueStatus() {
    try {
        let res = await fetch('../api/queue.php?action=my_status');
        let data = await res.json();
        
        let box = document.getElementById('status-box');
        if(data.status === 'success') {
            if(data.data.status === 'called') {
                window.location.reload();
            } else {
                box.innerHTML = `Patients ahead of you: <strong>${data.data.ahead}</strong><br>Estimated Wait: <strong>${data.data.wait_time} mins</strong>`;
            }
        }
    } catch (e) {
        console.log("Error fetching queue");
    }
}

<?php if($token && $token['status'] === 'waiting'): ?>
setInterval(updateQueueStatus, 5000); // প্রতি ৫ সেকেন্ডে আপডেট হবে
updateQueueStatus();
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>