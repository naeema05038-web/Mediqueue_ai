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

<?php if ($token): ?>
    <?php if ($token['status'] === 'called'): ?>
        <div class="alert alert-warning text-center mb-4">
            <h4 class="fw-bold"><i class="bi bi-bell-fill me-2"></i>It's your turn!</h4>
            <p class="mb-0 fs-5">Please proceed to <strong><?= e($token['room']) ?></strong>.</p>
        </div>
    <?php else: ?>
        <div class="alert alert-success fw-bold mb-4" id="top-alert">
            Almost there: <span id="patients-ahead">Loading...</span> patients ahead of you.
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-5 mb-3">
            <div class="card text-center p-5 h-100 shadow-sm">
                <p class="text-muted fw-bold text-uppercase mb-2">Your Token</p>
                <h1 class="display-1 fw-bold text-dark mb-3"><?= e($token['token_number']) ?></h1>
                <div>
                    <span class="badge <?= $token['status'] === 'called' ? 'bg-danger' : 'bg-warning text-dark' ?> px-3 py-2 fs-6 rounded-pill">
                        <?= ucfirst($token['status']) ?>
                    </span>
                </div>
            </div>
        </div>
        
        <div class="col-md-7 mb-3">
            <div class="card p-4 h-100 shadow-sm">
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span class="text-muted">Position in queue</span>
                    <span class="fw-bold fs-4" id="pos-queue">-</span>
                </div>
                <div class="d-flex justify-content-between border-bottom py-2 mt-2">
                    <span class="text-muted">Estimated wait</span>
                    <span class="fw-bold fs-5" id="est-wait">Calculating...</span>
                </div>
                <div class="d-flex justify-content-between border-bottom py-2 mt-2">
                    <span class="text-muted">Service</span>
                    <span class="fw-bold text-end"><?= e($token['service_name']) ?><br><small class="text-muted"><?= e($token['room']) ?></small></span>
                </div>
                
                <div class="d-flex justify-content-between border-bottom py-2 mt-2">
                    <span class="text-muted">Urgency Level</span>
                    <span class="fw-bold text-danger fs-5"><?= e($token['urgency']) ?>/5</span>
                </div>

                <div class="d-flex justify-content-between py-2 mt-2">
                    <span class="text-muted">Your Symptoms</span>
                    <span class="text-end small text-muted" style="max-width: 60%;"><?= e($token['symptoms']) ?></span>
                </div>
                
                <?php if ($token['status'] === 'waiting'): ?>
                    <p class="text-muted small mt-3 mb-4">
                        <span class="spinner-grow spinner-grow-sm text-success me-1"></span> 
                        Live: updating automatically
                    </p>
                <?php endif; ?>

                <div class="mt-auto">
                    <button onclick="cancelToken(this)" class="btn btn-outline-danger">Cancel my token</button>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="text-center mt-5">
        <h4 class="text-success mb-3">You have no active tokens.</h4>
        <a href="join.php" class="btn btn-primary">Get a New Token</a>
    </div>
<?php endif; ?>

<script>
<?php if($token && $token['status'] === 'waiting'): ?>
    async function updateQueueStatus() {
        try {
            let res = await fetch('../api/queue.php?action=my_status');
            if (!res.ok) throw new Error("Server error");
            let data = await res.json();
            
            if(data.status === 'success') {
                if(data.data.status === 'called') {
                    window.location.reload(); 
                } else {
                    document.getElementById('patients-ahead').innerText = data.data.ahead;
                    document.getElementById('pos-queue').innerText = data.data.ahead + 1;
                    document.getElementById('est-wait').innerText = `about ${data.data.wait_time} min`;
                }
            }
        } catch (e) {
            console.error("Fetch Error:", e);
            // এরর খুঁজে বের করার জন্য আপাতত স্ক্রিনে দেখানো হচ্ছে
            document.getElementById('est-wait').innerText = "API Error";
        }
    }

    setInterval(updateQueueStatus, 5000); 
    updateQueueStatus();
<?php endif; ?>

function cancelToken(btn) {
    if(!confirm("Are you sure you want to cancel your token?")) return;
    
    let originalText = btn.innerText;
    btn.innerText = "Cancelling...";
    btn.disabled = true;

    fetch('../api/queue.php?action=cancel_token', { method: 'POST' })
    .then(res => {
        if (!res.ok) throw new Error("Server error");
        return res.json();
    })
    .then(data => {
        if(data.status === 'success') {
            alert("Your token has been successfully cancelled.");
            window.location.href = 'join.php'; 
        } else {
            alert(data.message);
            btn.innerText = originalText;
            btn.disabled = false;
        }
    })
    .catch(err => {
        console.error(err);
        alert("API connection failed. Open F12 Console.");
        btn.innerText = originalText;
        btn.disabled = false;
    });
}
</script>

<?php include 'includes/footer.php'; ?>