<?php
// Make sure session is started and auth is available
if (!isset($auth)) {
    require_once 'includes/auth.php';
    $auth = new Auth();
}

// Get current page for active navigation
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo-btn">
                <h1 class="nav-logo">MyStudent_Info</h1>
            </a>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a></li>
                
                <?php if ($auth->isLoggedIn()): ?>
                    
                    <li><a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">Dashboard</a></li>
                    <li><a href="#" class="nav-link" onclick="confirmLogout(event)">Logout</a></li>
                    
                <?php else: ?>
                    
                    <li><a href="login.php" class="nav-link <?php echo ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a></li>
                    <li><a href="register.php" class="nav-link <?php echo ($current_page == 'register.php') ? 'active' : ''; ?>">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
</header>


<div id="logoutModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirm Logout</h3>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to log out?</p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeLogoutModal()">Cancel</button>
            <button class="btn btn-primary" onclick="proceedLogout()">Yes, Logout</button>
        </div>
    </div>
</div>

<script>
function confirmLogout(event) {
    event.preventDefault();
    document.getElementById('logoutModal').style.display = 'block';
}

function closeLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
}

function proceedLogout() {
    window.location.href = 'logout.php';
}

// Close modal when clicking outside of it
window.onclick = function(event) {
    const modal = document.getElementById('logoutModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeLogoutModal();
    }
});
</script>
