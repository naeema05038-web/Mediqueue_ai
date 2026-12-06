<?php
require_once 'includes/init.php';
require_role('patient');

$pdo = db();
$stmt = $pdo->prepare("
    SELECT t.*, s.name as service_name, s.room 
    FROM tokens t 
    JOIN services s ON t.service_id = s.id 
    WHERE t.patient_id = (SELECT id FROM patients WHERE user_id = ?) 
    AND t.status IN ('waiting', 'called') 
    ORDER BY t.id DESC LIMIT 1
");
$stmt->execute([$_SESSION['user_id']]);
$token = $stmt->fetch();

include 'includes/header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6 text-center">
        <div class="card shadow-sm border-primary">
            <div class="card-body p-5">
                
                <?php if ($token): ?>
                    <h4 class="text-muted mb-3">Your Token Number</h4>
                    <h1 class="display-1 fw-bold text-primary mb-4">#<?= $token['token_number'] ?></h1>
                    <h4 class="mb-4 text-secondary"><?= e($token['service_name']) ?> - <?= e($token['room']) ?></h4>
                    
                    <?php if ($token['status'] === 'called'): ?>
                        <div class="alert alert-warning fw-bold fs-4 pulse-animation" role="alert">
                            🚨 It's your turn! Please proceed to <?= e($token['room']) ?>.
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info" id="status-box">
                            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                            Checking live queue status...
                        </div>
                        <p class="text-muted">Urgency Level: <strong><?= $token['urgency'] ?>/5</strong></p>
                    <?php endif; ?>

                <?php else: ?>
                    <h4 class="text-success mb-3">You have no active tokens.</h4>
                    <a href="join.php" class="btn btn-primary mt-2">Get a New Token</a>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php if($token && $token['status'] === 'waiting'): ?>
<script>
    async function checkQueueStatus() {
        try {
            let res = await fetch('../api/queue.php?action=my_status');
            let data = await res.json();
            
            if(data.status === 'success') {
                if(data.data.status === 'called') {
                    window.location.reload(); 
                } else {
                    let box = document.getElementById('status-box');
                    box.innerHTML = `<strong>Patients ahead of you:</strong> ${data.data.ahead} <br> <strong>Estimated Wait:</strong> ~${data.data.wait_time} mins`;
                }
            }
        } catch (e) {
            console.log("Waiting for server...");
        }
    }

    setInterval(checkQueueStatus, 5000); 
    checkQueueStatus(); // পেজ লোড হওয়ার সাথে সাথেই একবার চেক করবে
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>