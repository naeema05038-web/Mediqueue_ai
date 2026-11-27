<?php
require_once 'includes/init.php';
require_role('admin');

$pdo = db();
$stmt = $pdo->query("
    SELECT t.token_number, u.name, s.name as service, t.urgency, t.status, t.created_at 
    FROM tokens t 
    JOIN patients p ON t.patient_id = p.id 
    JOIN users u ON p.user_id = u.id 
    JOIN services s ON t.service_id = s.id 
    WHERE DATE(t.created_at) = CURDATE()
");

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="mediqueue_queue_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Token Number', 'Patient Name', 'Service', 'Urgency', 'Status', 'Time']);

while ($row = $stmt->fetch()) {
    fputcsv($output, $row);
}
fclose($output);
exit;
?>