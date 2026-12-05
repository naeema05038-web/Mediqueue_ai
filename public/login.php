<?php
// public/login.php
require_once 'includes/init.php';
require_once '../classes/Auth.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if (isset($_GET['registered'])) {
    $success = "Registration successful! Please login.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF টোকেন চেক (সিকিউরিটি)
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Email and Password are required.";
    } else {
        $auth = new Auth(db());
        $result = $auth->login($email, $password);
        
        if ($result === true) {
            if ($_SESSION['role'] === 'admin') {
                header("Location: dashboard.php");
            } elseif ($_SESSION['role'] === 'staff') {
                header("Location: queue.php");
            } else {
                header("Location: join.php");
            }
            exit;
        } else {
            $error = $result;
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="text-center mb-4 text-primary">Welcome Back</h3>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= e($success) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" required placeholder="patient@mediqueue.com">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="password123">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Login</button>
                </form>
                
                <div class="text-center mt-3">
                    <small>Don't have an account? <a href="signup.php">Sign up here</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>