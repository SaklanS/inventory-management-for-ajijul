// Check if user is logged in
function checkAuth() {
    const username = sessionStorage.getItem('username');
    const currentPath = window.location.pathname;
    
    // If on login page and already logged in, redirect to dashboard
    if (currentPath.includes('index.html') && username) {
        window.location.href = 'dashboard.html';
        return true;
    }
    
    // If not on login page and not logged in, redirect to login
    if (!currentPath.includes('index.html') && !username) {
        window.location.href = 'index.html';
        return false;
    }
    
    return true;
}

// Logout function
function logout() {
    // Clear session storage
    sessionStorage.clear();
    
    // Make API call to logout (destroy server session)
    fetch('http://localhost/ajijul/api/v1/auth.php?action=logout')
        .then(response => response.json())
        .then(data => {
            // Redirect to login
            window.location.href = 'index.html';
        })
        .catch(error => {
            console.error('Logout error:', error);
            // Still redirect even if API call fails
            window.location.href = 'index.html';
        });
}

// Display username in sidebar
document.addEventListener('DOMContentLoaded', function() {
    // Check authentication
    checkAuth();
    
    const username = sessionStorage.getItem('username');
    if (username) {
        const initialEl = document.getElementById('userInitial');
        const usernameEl = document.getElementById('usernameSidebar');
        
        if (initialEl) initialEl.textContent = username.charAt(0).toUpperCase();
        if (usernameEl) usernameEl.textContent = username.charAt(0).toUpperCase() + username.slice(1);
    }
    
    // Set active menu item
    const currentPath = window.location.pathname;
    const menuItems = document.querySelectorAll('.sidebar-menu a');
    menuItems.forEach(item => {
        item.classList.remove('active');
        if (item.href.includes(currentPath.split('/').pop())) {
            item.classList.add('active');
        }
    });
});
