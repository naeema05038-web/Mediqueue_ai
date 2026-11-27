<?php
require_once 'includes/init.php';
require_role('admin');
include 'includes/header.php';

$pdo = db();

// ১. আজকের মোট পেশেন্ট
$stmt = $pdo->query("SELECT COUNT(*) FROM tokens WHERE DATE(created_at) = CURDATE()");
$totalPatients = $stmt->fetchColumn();

// ২. আজকের মোট ওভাররাইড
$stmt = $pdo->query("SELECT COUNT(*) FROM overrides WHERE DATE(created_at) = CURDATE()");
$totalOverrides = $stmt->fetchColumn();

// ৩. এভারেজ ওয়েট টাইম (সিম্পল হিসাব)
$stmt = $pdo->query("SELECT AVG(TIMESTAMPDIFF(MINUTE, created_at, called_at)) FROM tokens WHERE status = 'called' AND DATE(created_at) = CURDATE()");
$avgWait = round($stmt->fetchColumn() ?? 0);

// ৪. Urgency ভিত্তিক ডাটা (চার্টের জন্য)
$stmt = $pdo->query("SELECT urgency, COUNT(*) as count FROM tokens WHERE DATE(created_at) = CURDATE() GROUP BY urgency");
$chartData = $stmt->fetchAll();

$labels = [];
$data = [];
foreach($chartData as $row) {
    $labels[] = "Urgency " . $row['urgency'];
    $data[] = $row['count'];
}
?>

<h2 class="mb-4">Admin Dashboard</h2>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white text-center p-3">
            <h5>Total Patients Today</h5>
            <h1 class="display-4 fw-bold"><?= $totalPatients ?></h1>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-dark text-center p-3">
            <h5>Average Wait Time</h5>
            <h1 class="display-4 fw-bold"><?= $avgWait ?> mins</h1>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white text-center p-3">
            <h5>AI Overrides by Staff</h5>
            <h1 class="display-4 fw-bold"><?= $totalOverrides ?></h1>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-center">Visits by Urgency Today</h5>
                <canvas id="urgencyChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- CSV Downloads -->
<div class="text-center mt-4">
    <a href="export_queue.php" class="btn btn-success">Download Queue CSV</a>
    <a href="export_audit.php" class="btn btn-info">Download Audit Log CSV</a>
</div>

<?php include 'includes/footer.php'; ?>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('urgencyChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Number of Patients',
                data: <?= json_encode($data) ?>,
                backgroundColor: ['#198754', '#ffc107', '#fd7e14', '#dc3545', '#8b0000'],
                borderWidth: 1
            }]
        },
        options: {
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>