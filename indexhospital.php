<?php
require_once 'includes/Auth.php';

if (Auth::isLoggedIn()) {
    $role = Auth::getUser()['role'];
    header("Location: $role/dashboard.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if (Auth::login($email, $password)) {
        $userRole = Auth::getUser()['role'];
        if ($userRole === $role) {
            header("Location: $role/dashboard.php");
            exit;
        } else {
            $error = 'Invalid credentials for selected role';
            Auth::logout();
        }
    } else {
        $error = 'Invalid email or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maharlika General Hospital - Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="landing-container">
        <div>
            <h1 style="color: white; text-align: center; margin-bottom: 2rem;">Maharlika General Hospital</h1>
            
            <div class="role-selection" id="roleSelection">
                <div class="role-card" onclick="showLogin('staff')">
                    <h2> Staff Login</h2>
                    <p>Access patient records, medication administration, and ward management</p>
                </div>
                <div class="role-card" onclick="showLogin('patient')">
                    <h2> Patient Login</h2>
                    <p>View your health profile, billing, and daily reminders</p>
                </div>
            </div>

            <div class="login-form" id="loginForm">
                <h2 style="text-align: center; margin-bottom: 1.5rem;" id="loginTitle">Login</h2>
                <?php if ($error): ?>
                    <div style="background: #ffebee; color: #c62828; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem;">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="role" id="roleInput">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" class="btn">Login</button>
                    <button type="button" class="btn" onclick="hideLogin()" style="background: #666; margin-top: 0.5rem;">Back</button>
                </form>
                <p style="margin-top: 1rem; text-align: center; font-size: 0.9rem; color: #666;">
                    Demo: staff@hospital.com / patient@hospital.com | Password: password
                </p>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
