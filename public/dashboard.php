<?php
require_once 'includes/init.php';
require_role('admin');

$pdo = db();
$totalPatients = $pdo->query("SELECT COUNT(*) FROM tokens WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$totalOverrides = $pdo->query("SELECT COUNT(*) FROM overrides WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$avgWait = round($pdo->query("SELECT AVG(TIMESTAMPDIFF(MINUTE, created_at, called_at)) FROM tokens WHERE status = 'called' AND DATE(created_at) = CURDATE()")->fetchColumn() ?? 0);

$chartData = $pdo->query("SELECT urgency, COUNT(*) as count FROM tokens WHERE DATE(created_at) = CURDATE() GROUP BY urgency")->fetchAll();
$labels = []; 
$data = [];
foreach($chartData as $row) { 
    $labels[] = "Urgency " . $row['urgency']; 
    $data[] = $row['count']; 
}

include 'includes/header.php';
?>

<h2 class="mb-4">Dashboard</h2>
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card p-3">
            <h5 class="text-muted">Patients today</h5>
            <h1 class="display-4 fw-bold"><?= $totalPatients ?></h1>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <h5 class="text-muted">Average wait</h5>
            <h1 class="display-4 fw-bold"><?= $avgWait ?> min</h1>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <h5 class="text-muted">Total overrides</h5>
            <h1 class="display-4 fw-bold"><?= $totalOverrides ?></h1>
        </div>
    </div>
</div>

<div class="card p-4 mb-4">
    <h5 class="fw-bold">Visits by urgency</h5>
    <canvas id="urgencyChart"></canvas>
</div>

<div class="d-flex gap-2">
    <a href="export_queue.php" class="btn btn-outline-dark">Export queue CSV</a>
    <a href="export_audit.php" class="btn btn-outline-dark">Export audit log CSV</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    window.chartLabels = <?php echo json_encode($labels); ?>;
    window.chartData = <?php echo json_encode($data); ?>;
</script>
<script src="js/dashboard.js"></script>

<?php include 'includes/footer.php'; ?>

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