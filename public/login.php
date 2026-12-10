<?php
require_once 'includes/init.php';
require_once '../classes/Auth.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
        <div class="card shadow-sm p-4">
            <h3 class="text-center mb-4 text-primary">Welcome Back</h3>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <!-- CSRF Token (সিকিউরিটির জন্য) -->
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                
                <div class="mb-3">
                    <label class="form-label">Email address</label>
                    <!-- এখানে value="" ফাঁকা রাখা হয়েছে -->
                    <input type="email" name="email" class="form-control" required placeholder="Enter your email" value="">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <!-- এখানে value="" ফাঁকা রাখা হয়েছে -->
                    <input type="password" name="password" class="form-control" required placeholder="Enter your password" value="">
                </div>
                
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Login</button>
            </form>
            
            <div class="text-center mt-3">
                <span class="text-muted">Don't have an account?</span> 
                <a href="signup.php" class="text-decoration-none">Sign up here</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>