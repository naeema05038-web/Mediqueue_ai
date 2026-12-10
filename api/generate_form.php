<?php
require_once __DIR__ . '/../public/includes/init.php';
header('Content-Type: application/json');

$symptoms = trim($_POST['symptoms'] ?? '');
if (empty($symptoms)) {
    echo json_encode(['status' => 'error', 'message' => 'No symptoms provided']);
    exit;
}

$envPath = __DIR__ . '/../.env';
$apiKey = '';
if (file_exists($envPath)) {
    $env = parse_ini_file($envPath);
    $apiKey = $env['GEMINI_API_KEY'] ?? '';
}

if (empty($apiKey) || $apiKey === 'your_gemini_api_key_here') {
    echo json_encode(['status' => 'error', 'message' => 'API Key is missing in .env file.']);
    exit;
}

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key=" . $apiKey;

$prompt = "You are a medical AI triage assistant. The patient reports: '$symptoms'.\n"
        . "1. Generate exactly 3 short follow-up questions.\n"
        . "2. Determine Urgency (1-5, where 5 is Emergency) and Service (Emergency, General Medicine, Pediatrics).\n"
        . "Return ONLY a valid JSON object exactly like this: {\"questions\": [\"Q1?\", \"Q2?\", \"Q3?\"], \"urgency\": 5, \"service\": \"Emergency\"}. No other text.";

$data = ["contents" => [["parts" => [["text" => $prompt]]]]];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$googleData = json_decode($response, true);

if ($httpCode !== 200) {
    $errorMessage = $googleData['error']['message'] ?? 'Unknown Error';
    echo json_encode(['status' => 'error', 'message' => "API Error ($httpCode): $errorMessage"]);
    exit;
}

$text = $googleData['candidates'][0]['content']['parts'][0]['text'] ?? '';
    
// 🚨 Smart JSON Extractor: টেক্সটের ভেতর থেকে শুধু { } অংশটুকু আলাদা করবে
$start = strpos($text, '{');
$end = strrpos($text, '}');

if ($start !== false && $end !== false) {
    $jsonString = substr($text, $start, $end - $start + 1);
    $aiData = json_decode($jsonString, true);
    
    if (isset($aiData['questions']) && isset($aiData['urgency']) && isset($aiData['service'])) {
        echo json_encode([
            'status' => 'success', 
            'source' => 'gemini', 
            'questions' => $aiData['questions'],
            'urgency' => $aiData['urgency'],
            'service' => $aiData['service']
        ]);
        exit;
    }
}

// যদি এখনো ফেইল করে, তবে কী রেসপন্স এসেছে তা দেখাবে
echo json_encode([
    'status' => 'error', 
    'message' => 'Could not parse AI response. Raw text: ' . $text
]);
?>