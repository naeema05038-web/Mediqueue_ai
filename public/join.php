<?php
require_once 'includes/init.php';
require_role('patient');

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../ai/UrgencyScorer.php';
require_once '../ai/MCP_Server.php'; 
require_once '../ai/PromptEngine.php'; 

$message = '';
$tokenData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $symptoms = trim($_POST['symptoms']);

    if (!empty($symptoms)) {
        try {
            $scorer = new UrgencyScorer();
            $aiResult = $scorer->score($symptoms);

            $pdo = db();
            $stmt = $pdo->prepare("SELECT id FROM services WHERE name LIKE ?");
            $stmt->execute(['%' . $aiResult['service'] . '%']);
            $service = $stmt->fetch();

            if ($service) {
                $serviceId = $service['id'];
            } else {
                $fallbackService = $pdo->query("SELECT id FROM services LIMIT 1")->fetch();
                $serviceId = $fallbackService ? $fallbackService['id'] : null; 
            }

            $patientStmt = $pdo->prepare("SELECT id FROM patients WHERE user_id = ?");
            $patientStmt->execute([$_SESSION['user_id']]);
            $patient = $patientStmt->fetch();

            if ($patient && $serviceId) {
                $mcpServer = new MCP_Server($pdo);
                
                $toolParams = [
                    'patient_id' => $patient['id'],
                    'service_id' => $serviceId,
                    'urgency' => $aiResult['urgency'],
                    'symptoms' => $symptoms
                ];

                $toolResult = $mcpServer->executeTool('create_token', $toolParams);

                if ($toolResult['status'] === 'success') {
                    $message = "AI Agent successfully booked your token via MCP!";
                    $tokenData = [
                        'number' => $toolResult['token_number'], 
                        'urgency' => $aiResult['urgency'], 
                        'reason' => $aiResult['reason']
                    ];
                } else {
                    $message = "MCP Error: " . $toolResult['error'];
                }
            } else {
                $message = "Error: Missing Patient Profile or Services in database.";
            }
        } catch (Exception $e) {
            $message = "System Error: " . $e->getMessage();
        }
    } else {
        $message = "Please describe your symptoms.";
    }
}
include 'includes/header.php';
?>

<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-primary">
            <div class="card-body p-4">
                <h3 class="text-center mb-3 text-primary">🤖 AI Intake Assistant</h3>
                <p class="text-muted text-center">Describe your symptoms. Our Agentic AI will score the urgency and generate a token.</p>

                <?php if ($message): ?>
                    <div class="alert <?= $tokenData ? 'alert-success' : 'alert-danger' ?> text-center">
                        <h5 class="mb-0"><?= e($message) ?></h5>
                    </div>
                <?php endif; ?>

                <?php if ($tokenData): ?>
                    <div class="text-center my-4 border p-4 rounded bg-light shadow-sm">
                        <h5 class="text-muted">Your Token Number</h5>
                        <h1 class="display-1 fw-bold text-success">#<?= $tokenData['number'] ?></h1>
                        <h4 class="text-danger">Urgency Level: <?= $tokenData['urgency'] ?>/5</h4>
                        <p class="text-muted"><i><?= e($tokenData['reason']) ?></i></p>
                        <a href="token.php" class="btn btn-primary mt-2 fw-bold">View Live Token Status</a>
                    </div>
                <?php endif; ?>

                <form method="POST" id="joinForm">
                    <div class="mb-3">
                        <label class="form-label fw-bold">How are you feeling today?</label>
                        <textarea name="symptoms" class="form-control" rows="4" required placeholder="e.g., I have a severe headache and a high fever..."></textarea>
                    </div>
                    <button type="submit" id="submitBtn" class="btn btn-primary w-100 fw-bold py-2">Get Token</button>
                </form>

                <div class="text-center mt-5 mb-2">
                    <hr>
                    <p class="text-muted small mb-2">Quick Demo Links (For Presentation)</p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="serving.php" target="_blank" class="btn btn-outline-danger btn-sm">🔴 Public Now Serving</a>
                        <a href="login.php" class="btn btn-outline-warning btn-sm text-dark">👨‍⚕️ Staff Panel</a>
                        <a href="dashboard.php" class="btn btn-outline-success btn-sm">📊 Admin Dashboard</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('joinForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> AI Analyzing...';
        btn.disabled = true;
    });
</script>

<?php include 'includes/footer.php'; ?>