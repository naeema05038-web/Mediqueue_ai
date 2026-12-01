<?php
require_once 'includes/init.php';
require_role('patient');

require_once '../ai/UrgencyScorer.php';
require_once '../ai/MCP_Server.php'; 
require_once '../ai/PromptEngine.php'; 
require_once '../classes/Token.php';
require_once '../classes/Queue.php';

$message = '';
$tokenData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $symptoms = trim($_POST['symptoms']);

    if (!empty($symptoms)) {
        $systemPrompt = PromptEngine::getSystemPrompt();
        
        $scorer = new UrgencyScorer();
        $aiResult = $scorer->score($symptoms);

        $stmt = db()->prepare("SELECT id FROM services WHERE name LIKE ?");
        $stmt->execute(['%' . $aiResult['service'] . '%']);
        $service = $stmt->fetch();
        $serviceId = $service ? $service['id'] : 1;

        $patientStmt = db()->prepare("SELECT id FROM patients WHERE user_id = ?");
        $patientStmt->execute([$_SESSION['user_id']]);
        $patient = $patientStmt->fetch();

        if ($patient) {
            $mcpServer = new MCP_Server(db());
            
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
        }
    }
}
include 'includes/header.php';
?>
