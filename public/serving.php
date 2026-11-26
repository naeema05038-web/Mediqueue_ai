<?php
require_once '../config/database.php';
$pdo = db();

$stmt = $pdo->query("SELECT t.token_number, s.room FROM tokens t JOIN services s ON t.service_id = s.id WHERE t.status = 'called' ORDER BY t.called_at DESC LIMIT 5");
$calledTokens = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Now Serving</title>
    <style>
        body { background-color: #1a1a2e; color: white; font-family: sans-serif; text-align: center; padding-top: 50px; }
        h1 { font-size: 5rem; margin-bottom: 20px; color: #0f3460; text-shadow: 2px 2px 4px rgba(255,255,255,0.2); }
        .token-box { background: #16213e; border-radius: 15px; padding: 20px; margin: 10px auto; max-width: 800px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px rgba(0,0,0,0.3); }
        .token-number { font-size: 4rem; font-weight: bold; color: #e94560; margin: 0; }
        .room-number { font-size: 2.5rem; color: #48c9b0; }
        .pulse { animation: pulse 2s infinite; }
        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }
    </style>
    <meta http-equiv="refresh" content="10"> 
</head>
<body>
    <h1>NOW SERVING</h1>
    
    <?php if(empty($calledTokens)): ?>
        <h2 class="text-muted">Waiting for patients...</h2>
    <?php endif; ?>

    <?php foreach($calledTokens as $index => $token): ?>
        <div class="token-box <?= $index === 0 ? 'pulse' : '' ?>">
            <h2 class="token-number"><?= htmlspecialchars($token['token_number']) ?></h2>
            <h2 class="room-number"><?= htmlspecialchars($token['room']) ?></h2>
        </div>
    <?php endforeach; ?>

</body>
</html>