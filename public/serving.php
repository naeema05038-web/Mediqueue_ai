<?php
require_once '../config/database.php';
$pdo = db();

$stmtCalling = $pdo->query("
    SELECT t.token_number, s.room 
    FROM tokens t JOIN services s ON t.service_id = s.id 
    WHERE t.status = 'called' 
    ORDER BY t.called_at DESC LIMIT 1
");
$calling = $stmtCalling->fetch();

$stmtWaiting = $pdo->query("
    SELECT t.token_number, s.room 
    FROM tokens t JOIN services s ON t.service_id = s.id 
    WHERE t.status = 'waiting' 
    ORDER BY t.urgency DESC, t.created_at ASC LIMIT 4
");
$waitingList = $stmtWaiting->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Now Serving</title>
    <meta http-equiv="refresh" content="5">
    <style>
        body { background-color: #0f172a; color: white; font-family: 'Inter', sans-serif; text-align: center; padding-top: 40px; margin: 0; }
        h1 { font-size: 3.5rem; font-weight: 800; margin-bottom: 10px; color: #ffffff; letter-spacing: 2px; }
        .subtitle { font-size: 1.2rem; color: #94a3b8; margin-bottom: 40px; }
        
        .calling-card {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border: 2px solid #ef4444;
            border-radius: 15px;
            padding: 30px 50px;
            width: 700px;
            margin: 0 auto 40px auto;
            box-shadow: 0 0 30px rgba(239, 68, 68, 0.2);
            animation: pulse 2s infinite;
        }
        .calling-label { color: #ef4444; font-weight: bold; letter-spacing: 2px; font-size: 1.2rem; }
        .calling-number { font-size: 7rem; font-weight: 900; margin: 0; color: #ffffff; line-height: 1; }
        .calling-room { font-size: 2.5rem; color: #2dd4bf; font-weight: 600; margin-top: 10px; }

        .waiting-container { display: flex; justify-content: center; gap: 15px; }
        .waiting-card {
            background: #1e293b;
            border-radius: 10px;
            padding: 15px 25px;
            width: 200px;
            border-left: 5px solid #0f766e;
        }
        .waiting-label { color: #94a3b8; font-size: 0.8rem; text-transform: uppercase; }
        .waiting-number { font-size: 2rem; font-weight: bold; margin: 5px 0; }
        .waiting-room { color: #2dd4bf; font-size: 1.2rem; }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <h1>NOW SERVING</h1>
    <p class="subtitle">Please go to your room when your number appears.</p>

    <?php if ($calling): ?>
        <div class="calling-card">
            <div class="calling-label">NOW CALLING</div>
            <h2 class="calling-number">#<?= htmlspecialchars($calling['token_number']) ?></h2>
            <div class="calling-room"><?= htmlspecialchars($calling['room']) ?></div>
        </div>
    <?php else: ?>
        <h2 style="color: #64748b; margin-bottom: 40px;">Waiting for doctor...</h2>
    <?php endif; ?>

    <?php if (!empty($waitingList)): ?>
        <h4 class="text-start" style="max-width: 900px; margin: 0 auto 15px auto; color: #94a3b8;">UP NEXT</h4>
        <div class="waiting-container">
            <?php foreach($waitingList as $row): ?>
                <div class="waiting-card">
                    <div class="waiting-label">Token</div>
                    <div class="waiting-number">#<?= htmlspecialchars($row['token_number']) ?></div>
                    <div class="waiting-room"><?= htmlspecialchars($row['room']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>
</html>