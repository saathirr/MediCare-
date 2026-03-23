<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    requireRole($_SESSION['user_role']);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['full_name'];
            
            setFlashMessage('success', "Welcome back, " . $user['full_name'] . "!");
            requireRole($user['role']); // Redirects based on role
        } else {
            $error = "Invalid email or password.";
        }
    }
}

include 'includes/header.php';
?>

<div class="container" style="max-width: 500px; margin-top: 5rem; margin-bottom: 5rem;">
    <div class="glass-card">
        <div class="text-center mb-4">
            <h2 class="mb-1">Welcome Back</h2>
            <p class="text-muted">Sign in to your MediCare Plus account</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php displayFlashMessages(); ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <div style="position: relative;">
                    <i class="fa-regular fa-envelope" style="position: absolute; left: 15px; top: 15px; color: var(--text-muted);"></i>
                    <input type="email" id="email" name="email" class="form-control" style="padding-left: 45px;" required placeholder="name@domain.lk">
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-lock" style="position: absolute; left: 15px; top: 15px; color: var(--text-muted);"></i>
                    <input type="password" id="password" name="password" class="form-control" style="padding-left: 45px;" required placeholder="••••••••">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block mt-2">
                Sign In <i class="fa-solid fa-arrow-right ml-1"></i>
            </button>
        </form>
        
        <div class="text-center mt-4 pt-3" style="border-top: 1px solid var(--border);">
            <p class="text-muted">Don't have an account? <a href="register.php">Register Here</a></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
