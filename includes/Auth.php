<?php
// ============================================
// PHASE 4: SECURITY & PERFORMANCE
// Authentication System with Secure Password Handling
// ============================================

// Require DB constants and mysqli helper
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Database.php';

// Auth class - Para sa authentication at session management
class Auth {
    
    // Method para simulan ang session
    public static function init() {
        // Kung wala pang session, simulan ang session
        if (session_status() === PHP_SESSION_NONE) {
            session_start(); // Simulan ang session para sa user data
        }
    }
    
    // Method para mag-login (PHASE 4: SECURITY - password_verify)
    public static function login($email, $password) {
        // Hanapin ang user sa database gamit ang email (mysqli prepared stmt)
        $user = Database::fetchOne(
            "SELECT * FROM users WHERE email = ?",
            [$email],
            's'
        );

        if (!$user) {
            $user = Database::fetchOne(
                "SELECT * FROM Users WHERE email = ?",
                [$email],
                's'
            );
        }

        if (!$user) {
            return false;
        }

        $passwordHash = $user['password'] ?? ($user['password_hash'] ?? null);
        if (!$passwordHash || !password_verify($password, $passwordHash)) {
            return false;
        }

        self::init(); // Simulan ang session

        $userId = $user['id'] ?? $user['user_id'] ?? null;
        $userEmail = $user['email'] ?? null;
        $userRole = $user['role'] ?? null;
        $userName = $user['name'] ?? null;

        if (!$userName && isset($user['first_name'], $user['last_name'])) {
            $userName = $user['first_name'] . ' ' . $user['last_name'];
        }

        $_SESSION['user_id'] = $userId;
        $_SESSION['id'] = $userId;
        $_SESSION['email'] = $userEmail;
        $_SESSION['role'] = $userRole;
        $_SESSION['name'] = $userName;

        if (strtolower($userRole) === 'patient') {
            $patient = Database::fetchOne(
                "SELECT * FROM patients WHERE user_id = ?",
                [$userId],
                'i'
            );
            if ($patient) {
                $_SESSION['patient_id'] = $patient['id'] ?? $patient['patient_id'];
            }
        } else {
            if (isset($user['staff_id'])) {
                $_SESSION['staff_id'] = $user['staff_id'];
            } else {
                $staff = Database::fetchOne(
                    "SELECT * FROM staff WHERE user_id = ?",
                    [$userId],
                    'i'
                );
                if ($staff) {
                    $_SESSION['staff_id'] = $staff['staff_id'];
                    if (!$userName && isset($staff['first_name'], $staff['last_name'])) {
                        $_SESSION['name'] = $staff['first_name'] . ' ' . $staff['last_name'];
                    }
                }
            }
        }

        return true; // Login successful
    }
    
    // Method para mag-register ng bagong patient (PHASE 4: SECURITY - password_hash)
    public static function registerPatient($email, $password, $firstName, $lastName, $dateOfBirth, $gender, $phone) {
        try {
            // I-hash ang password gamit ang password_hash() - SECURE!
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Gumamit ng stored procedure para gumawa ng patient account (positional params)
            $sql = "CALL sp_create_patient_account(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            // Parameters: email, password, name, patient_number, age, gender, blood_type, admission_date, ward, diagnosis
            // We map given fields into stored proc args - for demo use minimal required values
            Database::query($sql, [
                $email,
                $hashedPassword,
                $firstName . ' ' . $lastName,
                'PT' . rand(100,999),
                intval(30),
                $gender,
                'O+',
                $dateOfBirth,
                'Ward A',
                'New patient'
            ], 'ssssisssss');
            
            return true; // Registration successful
        } catch (Exception $e) {
            return false; // Registration failed
        }
    }
    
    // Method para mag-register ng bagong staff (PHASE 4: SECURITY - password_hash)
    public static function registerStaff($email, $password, $role, $firstName, $lastName, $specialization, $licenseNumber) {
        try {
            // I-hash ang password gamit ang password_hash() - SECURE!
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Gumamit ng stored procedure para gumawa ng staff account (positional params)
            $sql = "CALL sp_create_staff_account(?, ?, ?, ?, ?, ?, ?)";

            Database::query($sql, [
                $email,
                $hashedPassword,
                $role,
                $firstName,
                $lastName,
                $specialization,
                $licenseNumber
            ], 'sssssss');
            
            return true; // Registration successful
        } catch (Exception $e) {
            return false; // Registration failed
        }
    }
    
    // Method para mag-logout
    public static function logout() {
        self::init(); // Simulan ang session
        session_destroy(); // Sirain ang session (tanggalin ang lahat ng session data)
    }
    
    // Method para i-check kung naka-login ang user
    public static function isLoggedIn() {
        self::init(); // Simulan ang session
        return isset($_SESSION['user_id']); // Kung may user_id sa session, naka-login
    }
    
    // Method para i-check kung tama ang role ng user
    public static function requireRole($role) {
        self::init(); // Simulan ang session
        
        // Kung hindi naka-login o mali ang role, i-redirect sa login page
        if (!self::isLoggedIn() || strtolower($_SESSION['role']) !== strtolower($role)) {
            header('Location: ../index_hospital.php'); // I-redirect sa login page
            exit; // Ihinto ang script
        }
    }
    
    // Method para i-check kung isa sa mga allowed roles ang user
    public static function requireRoles($roles) {
        self::init(); // Simulan ang session
        
        // Kung hindi naka-login o wala sa allowed roles, i-redirect sa login page
        if (!self::isLoggedIn() || !in_array(strtolower($_SESSION['role']), array_map('strtolower', $roles))) {
            header('Location: ../index_hospital.php'); // I-redirect sa login page
            exit; // Ihinto ang script
        }
    }
    
    // Method para kumuha ng user data mula sa session
    public static function getUser() {
        self::init(); // Simulan ang session
        
        // Ibalik ang user data
        return [
            'id' => $_SESSION['user_id'] ?? $_SESSION['id'] ?? null,
            'user_id' => $_SESSION['user_id'] ?? $_SESSION['id'] ?? null, // ID ng user
            'email' => $_SESSION['email'] ?? null, // Email
            'role' => $_SESSION['role'] ?? null, // Role
            'name' => $_SESSION['name'] ?? $_SESSION['full_name'] ?? null, // Buong pangalan
            'patient_id' => $_SESSION['patient_id'] ?? null, // ID ng patient (kung patient)
            'staff_id' => $_SESSION['staff_id'] ?? null, // ID ng staff (kung staff)
            'specialization' => $_SESSION['specialization'] ?? null // Specialization (kung staff)
        ];
    }
}
