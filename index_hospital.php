<?php
// ============================================
// MAIN INDEX PAGE - Login & Registration
// ============================================

// I-require ang Auth class
require_once 'includes/Auth.php';

// Kung naka-login na, i-redirect sa dashboard
if (Auth::isLoggedIn()) {
    $role = Auth::getUser()['role']; // Kunin ang role ng user
    
    // I-redirect depende sa role
    if ($role === 'Patient') {
        header('Location: patient/dashboard.php'); // Patient dashboard
    } else {
        header('Location: staff/dashboard.php'); // Staff dashboard (Doctor, Nurse, Admin)
    }
    exit;
}

// Variables para sa error at success messages
$error = '';
$success = '';

// Kung may form submission (POST request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? ''; // Kunin ang action (login o register)
    
    // LOGIN ACTION
    if ($action === 'login') {
        $email = $_POST['email'] ?? ''; // Kunin ang email
        $password = $_POST['password'] ?? ''; // Kunin ang password
        
        // I-try mag-login
        if (Auth::login($email, $password)) {
            // Kung successful ang login, i-redirect sa dashboard
            $role = Auth::getUser()['role'];
            
            if (strtolower($role) === 'patient') {
                header('Location: patient/dashboard.php');
            } else {
                header('Location: staff/dashboard.php');
            }
            exit;
        } else {
            // Kung failed ang login, ipakita ang error
            $error = 'Wrong email and password. Please Try again';
        }
    }
    
    // REGISTER PATIENT ACTION
    elseif ($action === 'register_patient') {
        // Kunin ang lahat ng input fields
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $firstName = $_POST['first_name'] ?? '';
        $lastName = $_POST['last_name'] ?? '';
        $dateOfBirth = $_POST['date_of_birth'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $phone = $_POST['phone'] ?? '';
        
        // Validation - I-check kung tama ang input
        if ($password !== $confirmPassword) {
            $error = 'Passwords do not match. Please try again.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } else {
            // I-try mag-register
            if (Auth::registerPatient($email, $password, $firstName, $lastName, $dateOfBirth, $gender, $phone)) {
                $success = 'Successfully registered! You can now login.';
            } else {
                $error = 'Registration failed. The email might already be in use.';
            }
        }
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
    <!-- Landing Container - Main page -->
    <div class="landing-container">
        <div>
            <!-- Hospital Name -->
            <h1 style="color: white; text-align: center; margin-bottom: 2rem;">Maharlika General Hospital</h1>
            
            <!-- Role Selection Cards -->
            <div class="role-selection" id="roleSelection">
                <!-- Staff Login Card -->
                <div class="role-card" onclick="showLogin('staff')">
                    <h2>🏥 Staff Login</h2>
                    <p>Para sa Doctor, Nurse, at Admin</p>
                </div>
                
                <!-- Patient Login/Register Card -->
                <div class="role-card" onclick="showLogin('patient')">
                    <h2>👤 Patient Login</h2>
                    <p>Para sa mga pasyente</p>
                </div>
            </div>

            <!-- Login Form (Hidden by default) -->
            <div class="login-form" id="loginForm">
                <h2 style="text-align: center; margin-bottom: 1.5rem;" id="loginTitle">Login</h2>
                
                <!-- Error Message -->
                <?php if ($error): ?>
                    <div style="background: #ffebee; color: #c62828; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem;">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                
                <!-- Success Message -->
                <?php if ($success): ?>
                    <div style="background: #e8f5e9; color: #2e7d32; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem;">
                        <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>
                
                <!-- Login Form -->
                <form method="POST">
                    <input type="hidden" name="action" value="login">
                    
                    <!-- Email Field -->
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    
                    <!-- Password Field -->
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    
                    <!-- Login Button -->
                    <button type="submit" class="btn">Login</button>
                    
                    <!-- Back Button -->
                    <button type="button" class="btn" onclick="hideLogin()" style="background: #666; margin-top: 0.5rem;">Bumalik</button>
                    
                    <!-- Register Link (for patients only) -->
                    <p id="registerLink" style="margin-top: 1rem; text-align: center; display: none;">
                        Wala pang account? <a href="#" onclick="showRegister(); return false;" style="color: #4a1a5c; font-weight: bold;">Mag-register dito</a>
                    </p>
                </form>
                
                <!-- Demo Credentials -->
                <p style="margin-top: 1rem; text-align: center; font-size: 0.9rem; color: #666;">
                    Demo: staff@hospital.com / patient@hospital.com | Password: password
                </p>
            </div>

            <!-- Registration Form (Hidden by default) -->
            <div class="login-form" id="registerForm">
                <h2 style="text-align: center; margin-bottom: 1.5rem;">Patient Registration</h2>
                
                <!-- Registration Form -->
                <form method="POST">
                    <input type="hidden" name="action" value="register_patient">
                    
                    <!-- Personal Information -->
                    <div class="form-group">
                        <label>Pangalan</label>
                        <input type="text" name="first_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Apelyido</label>
                        <input type="text" name="last_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Kapanganakan</label>
                        <input type="date" name="date_of_birth" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Kasarian</label>
                        <select name="gender" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 6px;">
                            <option value="">Pumili...</option>
                            <option value="Male">Lalaki</option>
                            <option value="Female">Babae</option>
                            <option value="Other">Iba pa</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Numero ng Telepono</label>
                        <input type="tel" name="phone" required placeholder="09171234567">
                    </div>
                    
                    <!-- Account Information -->
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required minlength="6">
                    </div>
                    
                    <div class="form-group">
                        <label>Ulitin ang Password</label>
                        <input type="password" name="confirm_password" required minlength="6">
                    </div>
                    
                    <!-- Register Button -->
                    <button type="submit" class="btn">Mag-register</button>
                    
                    <!-- Back to Login Button -->
                    <button type="button" class="btn" onclick="hideRegister()" style="background: #666; margin-top: 0.5rem;">Bumalik sa Login</button>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
</body>
</html>
