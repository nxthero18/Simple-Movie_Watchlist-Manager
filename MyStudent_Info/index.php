<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$auth = new Auth();
$deleteMessage = '';

// Check if user was redirected after profile deletion
if (isset($_GET['deleted']) && $_GET['deleted'] == '1') {
    $deleteMessage = 'Your profile has been successfully deleted. Thank you for using MyStudent_Info.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - Home</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="main-content">
        <?php if ($deleteMessage): ?>
            <div class="container">
                <div class="success-message" style="margin-bottom: 2rem;">
                    <?php echo htmlspecialchars($deleteMessage); ?>
                </div>
            </div>
        <?php endif; ?>

        <section class="hero">
            <div class="hero-content">
                <h1>Welcome to MyStudent_Info</h1>
                <p>Your gateway to academic excellence and personal growth</p>
                <div class="hero-buttons">
                    <?php if (!$auth->isLoggedIn()): ?>
                        <a href="register.php" class="btn btn-primary">Sign Up</a>
                        <a href="login.php" class="btn btn-secondary">Login</a>
                    <?php else: ?>
                        <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="features">
            <div class="container">
                <h2>Portal Features</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <h3>Profile Management</h3>
                        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore quis eligendi, libero pariatur delectus quia, repellendus excepturi est voluptates ipsa numquam quos, fugiat inventore. Maiores enim et magni reiciendis vero.</p>
                    </div>
                    <div class="feature-card">
                        <h3>Course Information</h3>
                        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore quis eligendi, libero pariatur delectus quia, repellendus excepturi est voluptates ipsa numquam quos, fugiat inventore. Maiores enim et magni reiciendis vero.</p>
                    </div>
                    <div class="feature-card">
                        <h3>Secure Access</h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem neque voluptate quas, est nemo a facilis. Voluptatum ipsa id voluptatem amet sed possimus corrupti, minus magni a beatae quam blanditiis.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteMessage = document.querySelector('.success-message');
            if (deleteMessage && window.location.search.includes('deleted=1')) {
                setTimeout(function() {
                    deleteMessage.classList.add('fade-out');
                    setTimeout(function() {
                        deleteMessage.remove();
                        window.history.replaceState({}, document.title, window.location.pathname);
                    }, 500);
                }, 5000);
            }
        });
    </script>
</body>
</html>
