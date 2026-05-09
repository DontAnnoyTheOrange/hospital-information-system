function showLogin(role) {
    document.getElementById('roleSelection').style.display = 'none';
    document.getElementById('loginForm').classList.add('active');
    document.getElementById('roleInput').value = role;
    document.getElementById('loginTitle').textContent = role.charAt(0).toUpperCase() + role.slice(1) + ' Login';
}

function hideLogin() {
    document.getElementById('roleSelection').style.display = 'grid';
    document.getElementById('loginForm').classList.remove('active');
}
