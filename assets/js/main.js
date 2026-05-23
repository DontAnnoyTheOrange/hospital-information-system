// ============================================
// JAVASCRIPT FUNCTIONS
// ============================================

// Function para ipakita ang login form
function showLogin(role) {
    // Itago ang role selection cards
    document.getElementById('roleSelection').style.display = 'none';
    
    // Ipakita ang login form
    document.getElementById('loginForm').classList.add('active');
    
    // I-update ang title depende sa role
    if (role === 'staff') {
        document.getElementById('loginTitle').textContent = 'Staff Login';
        document.getElementById('registerLink').style.display = 'none'; // Itago ang register link para sa staff
    } else {
        document.getElementById('loginTitle').textContent = 'Patient Login';
        document.getElementById('registerLink').style.display = 'block'; // Ipakita ang register link para sa patient
    }
}

// Function para itago ang login form at bumalik sa role selection
function hideLogin() {
    // Ipakita ang role selection cards
    document.getElementById('roleSelection').style.display = 'grid';
    
    // Itago ang login form
    document.getElementById('loginForm').classList.remove('active');
}

// Function para ipakita ang registration form
function showRegister() {
    // Itago ang login form
    document.getElementById('loginForm').classList.remove('active');
    
    // Ipakita ang registration form
    document.getElementById('registerForm').classList.add('active');
}

// Function para itago ang registration form at bumalik sa login
function hideRegister() {
    // Itago ang registration form
    document.getElementById('registerForm').classList.remove('active');
    
    // Ipakita ang login form
    document.getElementById('loginForm').classList.add('active');
}
