<?php
require_once 'includes/init.php';
include 'includes/header.php';
?>

<div class="text-center mt-5">
    <h1 class="display-4 fw-bold text-primary">Welcome to MediQueue AI</h1>
    <p class="lead mt-3">Skip the crowded waiting room. Join the queue from your phone, and our AI will ensure urgent cases are seen first.</p>
    
    <?php if(!isset($_SESSION['user_id'])): ?>
        <div class="mt-4">
            <a href="signup.php" class="btn btn-primary btn-lg me-2">Get Started</a>
            <a href="login.php" class="btn btn-outline-primary btn-lg">Login</a>
        </div>
    <?php else: ?>
        <div class="mt-4">
            <?php if($_SESSION['role'] === 'patient'): ?>
                <a href="join.php" class="btn btn-success btn-lg">Get a Token Now</a>
            <?php elseif($_SESSION['role'] === 'staff'): ?>
                <a href="queue.php" class="btn btn-warning btn-lg">Go to Staff Queue</a>
            <?php elseif($_SESSION['role'] === 'admin'): ?>
                <a href="dashboard.php" class="btn btn-danger btn-lg">Go to Admin Dashboard</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<div class="row mt-5 text-center">
    <div class="col-md-4">
        <h4>🤖 AI Triage</h4>
        <p>Tell our AI your symptoms, and it will score your urgency from 1 to 5.</p>
    </div>
    <div class="col-md-4">
        <h4>⏱️ Live Wait Times</h4>
        <p>Know exactly how many people are ahead of you and when it's your turn.</p>
    </div>
    <div class="col-md-4">
        <h4>🏥 Public Screen</h4>
        <p>Watch the Now Serving screen from anywhere in the clinic.</p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>