// Simple login logic
document.getElementById('loginForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    
    // Simple validation (demo only - in real app, check with backend)
    if (username === 'admin' && password === 'admin123') {
        // Store in session storage
        sessionStorage.setItem('username', username);
        sessionStorage.setItem('role', 'admin');
        
        // Redirect to dashboard
        window.location.href = 'dashboard.html';
    } else {
        alert('Invalid username or password!');
        document.getElementById('password').value = '';
    }
});

// Logout function
function logout() {
    sessionStorage.clear();
    window.location.href = 'index.html';
}
