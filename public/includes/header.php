<?php require_once 'init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediQueue AI</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">🏥 MediQueue AI</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link text-warning fw-bold" href="serving.php" target="_blank">🔴 Now Serving</a>
        </li>

        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] === 'patient'): ?>
                <li class="nav-item"><a class="nav-link" href="join.php">Get Token</a></li>
                <li class="nav-item"><a class="nav-link" href="token.php">My Token</a></li>
            <?php elseif($_SESSION['role'] === 'staff'): ?>
                <li class="nav-item"><a class="nav-link" href="queue.php">Staff Queue</a></li>
                <li class="nav-item"><a class="nav-link" href="patients.php">Patients List</a></li>
            <?php elseif($_SESSION['role'] === 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="queue.php">Queue</a></li>
                <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="users.php">Users</a></li>
            <?php endif; ?>
            
            <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
            <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
            
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="signup.php">Signup</a></li>
        <?php endif; ?>
      </ul>
      
    </div>
  </div>
</nav>
<div class="container">