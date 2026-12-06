<?php
require_once 'includes/init.php';
include 'includes/header.php';
?>

<div class="card p-4 mb-4" style="border-left: 5px solid #0f766e;">
    <div class="card-body">
        <h1 class="fw-bold mb-3 text-dark" style="font-size: 2.5rem;">Skip the waiting room</h1>
        <p class="text-muted mb-4" style="font-size: 1.1rem; max-width: 600px;">
            Join the Medicu queue from your phone. The most urgent cases are seen first, and you can see your place in line.
        </p>
        <a href="join.php" class="btn btn-primary">Join the queue</a>
    </div>
</div>

<div class="row g-3 mt-4">
    <div class="col-md-4">
        <div class="card h-100 p-4">
            <div class="mb-3">
                <span class="badge rounded-circle p-3 fs-5" style="background-color: #0f766e;">1</span>
            </div>
            <h5 class="fw-bold">Describe your symptoms</h5>
            <p class="text-muted mb-0">Type what you feel on your phone.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 p-4">
            <div class="mb-3">
                <span class="badge rounded-circle p-3 fs-5" style="background-color: #0f766e;">2</span>
            </div>
            <h5 class="fw-bold">Answer a few questions</h5>
            <p class="text-muted mb-0">The AI asks follow-up questions chosen for you.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 p-4">
            <div class="mb-3">
                <span class="badge rounded-circle p-3 fs-5" style="background-color: #0f766e;">3</span>
            </div>
            <h5 class="fw-bold">Watch your place</h5>
            <p class="text-muted mb-0">See your position and estimated wait live.</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>