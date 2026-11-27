<?php
require_once 'includes/init.php';
require_role('admin');

$pdo = db();
$stmt = $pdo->query("
    SELECT o.id, u.name as staff_name, t.token_number, o.old_value, o.new_value, o.reason, o.created_at 
    FROM overrides o 
    JOIN users u ON o.staff_id = u.id 
    JOIN tokens t ON o.token_id = t.id
");

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="mediqueue_audit_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Staff Name', 'Token Number', 'Old Urgency', 'New Urgency', 'Reason', 'Time']);

while ($row = $stmt->fetch()) {
    fputcsv($output, $row);
}
fclose($output);
exit;
?>