<?php
require_role('patient'); 
require_once '../ai/UrgencyScorer.php';
require_once '../classes/Token.php';
require_once '../classes/Queue.php';

$message = '';
$tokenData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $symptoms = trim($_POST['symptoms']);

    if (!empty($symptoms)) {
        $scorer = new UrgencyScorer();
        $aiResult = $scorer->score($symptoms);

        $stmt = db()->prepare("SELECT id FROM services WHERE name LIKE ?");
        $stmt->execute(['%' . $aiResult['service'] . '%']);
        $service = $stmt->fetch();
        
        $serviceId = $service ? $service['id'] : 1; // না পেলে ডিফল্ট ১

        $patientStmt = db()->prepare("SELECT id FROM patients WHERE user_id = ?");
        $patientStmt->execute([$_SESSION['user_id']]);
        $patient = $patientStmt->fetch();

        if ($patient) {
            $tokenClass = new Token(db());
            $tokenNumber = $tokenClass->createToken($patient['id'], $serviceId, $symptoms, $aiResult['urgency']);
            
            $queue = new Queue(db());
            $waitTime = $queue->calculateWaitTime($tokenNumber); // সিম্পল রাখার জন্য
            
            $message = "AI Agent analyzed your symptoms and booked Token #$tokenNumber!";
            $tokenData = ['number' => $tokenNumber, 'urgency' => $aiResult['urgency'], 'reason' => $aiResult['reason']];
        } else {
            $message = "Patient profile not found. Please contact admin.";
        }
    }
}
include 'includes/header.php';
?>

<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="text-center mb-3">🤖 AI Intake Assistant</h3>
                <p class="text-muted text-center">Describe your symptoms, and our AI will give you a token.</p>

                <?php if ($message): ?>
                    <div class="alert alert-info text-center">
                        <h5><?= e($message) ?></h5>
                        <?php if($tokenData): ?>
                            <p class="mb-0">Token: <strong>#<?= $tokenData['number'] ?></strong> | Urgency: <strong><?= $tokenData['urgency'] ?>/5</strong></p>
                            <small><?= e($tokenData['reason']) ?></small>
                            <br><br>
                            <a href="token.php" class="btn btn-primary btn-sm">View Live Token Status</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">How are you feeling today?</label>
                        <textarea name="symptoms" class="form-control" rows="4" required placeholder="e.g., I have a severe headache and a high fever..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Get Token</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>