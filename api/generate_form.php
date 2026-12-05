<?php
// api/generate_form.php
header('Content-Type: application/json');

$symptom = strtolower($_GET['symptom'] ?? '');
$questions = [];

if (strpos($symptom, 'chest pain') !== false) {
    $questions = [
        "Does the pain spread to your arm or jaw?",
        "Are you experiencing shortness of breath?",
        "Did the pain start suddenly or gradually?"
    ];
} elseif (strpos($symptom, 'fever') !== false) {
    $questions = [
        "How many days have you had the fever?",
        "What is your highest recorded temperature?",
        "Do you have a cough or sore throat?"
    ];
} else {
    $questions = [
        "How long have you been feeling this way?",
        "Is the pain mild, moderate, or severe?"
    ];
}

echo json_encode([
    'status' => 'success',
    'symptom_analyzed' => $symptom,
    'questions' => $questions
]);
exit;
?>