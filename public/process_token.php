<?php
require_once 'includes/init.php';
require_role('patient');
require_once '../ai/MCP_Server.php';

$symptoms = $_POST['symptoms'] ?? '';
$answers = $_POST['answers'] ?? [];
$urgency = (int)($_POST['urgency'] ?? 2); // AI থেকে আসা Urgency
$service = $_POST['service'] ?? 'General Medicine'; // AI থেকে আসা Service

// সিম্পটম এবং উত্তর একসাথে করা
$fullText = $symptoms . " | Answers: " . implode(", ", $answers);

$pdo = db();
$stmt = $pdo->prepare("SELECT id FROM services WHERE name LIKE ?");
$stmt->execute(['%' . $service . '%']);
$serviceData = $stmt->fetch();
$serviceId = $serviceData ? $serviceData['id'] : 1;

$patientStmt = $pdo->prepare("SELECT id FROM patients WHERE user_id = ?");
$patientStmt->execute([$_SESSION['user_id']]);
$patient = $patientStmt->fetch();

if ($patient) {
    $mcpServer = new MCP_Server($pdo);
    $toolResult = $mcpServer->executeTool('create_token', [
        'patient_id' => $patient['id'],
        'service_id' => $serviceId,
        'urgency' => $urgency,
        'symptoms' => $fullText
    ]);

    if ($toolResult['status'] === 'success') {
        header("Location: token.php");
        exit;
    }
}
header("Location: join.php?error=1");
?>