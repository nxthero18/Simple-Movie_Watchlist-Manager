<?php
require_once 'includes/auth.php';

$auth = new Auth();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userData = [
        'full_name' => trim($_POST['full_name']),
        'email' => trim($_POST['email']),
        'password' => $_POST['password'],
        'phone_number' => trim($_POST['phone_number']),
        'course' => trim($_POST['course'])
    ];
    
    $confirmPassword = $_POST['confirm_password'];
    
    // Validation
    if (empty($userData['full_name']) || empty($userData['email']) || empty($userData['password'])) {
        $error = 'Please fill in all required fields';
    } elseif (!filter_var($userData['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif (strlen($userData['password']) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif ($userData['password'] !== $confirmPassword) {
        $error = 'Passwords do not match';
    } else {
        $result = $auth->register($userData);
        if ($result['success']) {
            $message = $result['message'] . ' You can now <a href="login.php">login</a>.';
            // Clear form data
            $userData = ['full_name' => '', 'email' => '', 'phone_number' => '', 'course' => ''];
        } else {
            $error = $result['message'];
        }
    }
}

// Redirect if already logged in
if ($auth->isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Student Portal</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="main-content">
        <div class="register-container">
            <div class="register-form">
                <h2>Create Student Account</h2>
                
                <?php if ($message): ?>
                    <div class="success-message"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="register.php">
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input 
                            type="text" 
                            id="full_name" 
                            name="full_name" 
                            required 
                            value="<?php echo isset($userData['full_name']) ? htmlspecialchars($userData['full_name']) : ''; ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required 
                            value="<?php echo isset($userData['email']) ? htmlspecialchars($userData['email']) : ''; ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="phone_number">Phone Number (10 digits)</label>
                        <input 
                            type="tel" 
                            id="phone_number" 
                            name="phone_number" 
                            pattern="[0-9]{10}"
                            maxlength="10"
                            placeholder="1234567890"
                            value="<?php echo isset($userData['phone_number']) ? htmlspecialchars($userData['phone_number']) : ''; ?>"
                        >
                        <small>Enter exactly 10 digits</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="course">Course/Program</label>
                        <select id="course" name="course">
                            <option value="">Select a course</option>
                            <option value="Computer Science" <?php echo (isset($userData['course']) && $userData['course'] === 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                            <option value="Information Technology" <?php echo (isset($userData['course']) && $userData['course'] === 'Information Technology') ? 'selected' : ''; ?>>Information Technology</option>
                            <option value="Software Engineering" <?php echo (isset($userData['course']) && $userData['course'] === 'Software Engineering') ? 'selected' : ''; ?>>Software Engineering</option>
                            <option value="Data Science" <?php echo (isset($userData['course']) && $userData['course'] === 'Data Science') ? 'selected' : ''; ?>>Data Science</option>
                            <option value="Cybersecurity" <?php echo (isset($userData['course']) && $userData['course'] === 'Cybersecurity') ? 'selected' : ''; ?>>Cybersecurity</option>
                            <option value="Business Administration" <?php echo (isset($userData['course']) && $userData['course'] === 'Business Administration') ? 'selected' : ''; ?>>Business Administration</option>
                            <option value="Engineering" <?php echo (isset($userData['course']) && $userData['course'] === 'Engineering') ? 'selected' : ''; ?>>Engineering</option>
                            <option value="Mathematics" <?php echo (isset($userData['course']) && $userData['course'] === 'Mathematics') ? 'selected' : ''; ?>>Mathematics</option>
                            <option value="Other" <?php echo (isset($userData['course']) && $userData['course'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" required minlength="6">
                        <small>Password must be at least 6 characters long</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password *</label>
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-full">Create Account</button>
                </form>
                
                <div class="form-footer">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Client-side password confirmation validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (password !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });

        // Phone number validation
        document.getElementById('phone_number').addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>
