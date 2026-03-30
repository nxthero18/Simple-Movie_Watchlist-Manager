<?php
require_once 'includes/auth.php';
require_once 'includes/user.php';
require_once 'includes/functions.php';

$auth = new Auth();
$auth->requireLogin();

$userClass = new User();
$user = $userClass->getUserById($_SESSION['user_id']);
$message = $error = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $updateData = [
        'full_name' => sanitizeInput($_POST['full_name']),
        'email' => sanitizeInput($_POST['email']),
        'phone_number' => sanitizeInput($_POST['phone_number']),
        'course' => sanitizeInput($_POST['course']),
        'profile_photo' => ''
    ];
    
    // Validate email format
    if (!empty($updateData['email']) && !filter_var($updateData['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === 0) {
            $uploadedFile = $userClass->uploadProfilePhoto($_FILES['profile_photo'], $_SESSION['user_id']);
            if ($uploadedFile) {
                $updateData['profile_photo'] = $uploadedFile;
            } else {
                $error = 'Failed to upload profile photo';
            }
        }
        
        if (empty($error)) {
            $result = $userClass->updateUserWithEmail($_SESSION['user_id'], $updateData);
            if ($result['success']) {
                $message = $result['message'];
                $user = $userClass->getUserById($_SESSION['user_id']);
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email']; // Update session email
            } else {
                $error = $result['message'];
            }
        }
    }
}

if (isset($_GET['error'])) $error = sanitizeInput($_GET['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Portal</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="main-content">
        <div class="dashboard-container">
            <div class="welcome-section">
                <h1>Welcome, <?= sanitizeInput($user['full_name']) ?>!</h1>
                <p>Manage your profile information below</p>
            </div>

            <?= $message ? showMessage($message) : '' ?>
            <?= $error ? showMessage($error, 'error') : '' ?>

            <div class="dashboard-content">
                <div class="profile-section">
                    <div class="profile-info">
                        <h2>Profile Information</h2>
                        <div class="profile-display">
                            <div class="profile-photo">
                                <img src="uploads/<?= sanitizeInput($user['profile_photo']) ?>" 
                                     alt="Profile Photo" 
                                     onerror="this.src='assets/default-avatar.png'">
                            </div>
                            <div class="profile-details">
                                <p><strong>Name:</strong> <?= sanitizeInput($user['full_name']) ?></p>
                                <p><strong>Email:</strong> <?= sanitizeInput($user['email']) ?></p>
                                <p><strong>Phone:</strong> <?= sanitizeInput($user['phone_number'] ?: 'Not provided') ?></p>
                                <p><strong>Course:</strong> <?= sanitizeInput($user['course'] ?: 'Not specified') ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="profile-update">
                        <h2>Update Profile</h2>
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="update">
                            
                            <div class="form-group">
                                <label for="full_name">Full Name</label>
                                <input type="text" id="full_name" name="full_name" required 
                                       value="<?= sanitizeInput($user['full_name']) ?>">
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" required 
                                       value="<?= sanitizeInput($user['email']) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="phone_number">Phone Number</label>
                                <input type="tel" id="phone_number" name="phone_number" 
                                       pattern="[0-9]{10}" maxlength="10" placeholder="1234567890"
                                       value="<?= sanitizeInput($user['phone_number']) ?>">
                                <small>Number must be at least 10 digits</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="course">Course/Program</label>
                                <select id="course" name="course">
                                    <?= renderCourseOptions($user['course']) ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="profile_photo">Profile Photo</label>
                                <input type="file" id="profile_photo" name="profile_photo" accept="image/*">
                                <small>Supported formats: JPG, JPEG, PNG, GIF</small>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                                <button type="button" class="btn btn-danger" onclick="showModal('deleteModal')">Delete Profile</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

    <!-- Modals -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>⚠️ Delete Profile</h3>
            </div>
            <div class="modal-body">
                <p><strong>Are you sure you want to delete your profile?</strong></p>
                <p>This action cannot be undone. All your data will be permanently removed.</p>
                <div class="delete-warning">
                    <p>✓ Your profile information will be deleted</p>
                    <p>✓ Your profile photo will be removed</p>
                    <p>✓ You will be logged out immediately</p>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="hideModal('deleteModal')">Cancel</button>
                <button class="btn btn-danger" onclick="deleteProfile()">Yes, Delete My Profile</button>
            </div>
        </div>
    </div>

    <script>
        // Consolidated JavaScript
        const utils = {
            showModal: (id) => document.getElementById(id).style.display = 'block',
            hideModal: (id) => document.getElementById(id).style.display = 'none',
            autoHideMessage: () => {
                // Handle both success and error messages
                const successMsg = document.querySelector('.success-message');
                const errorMsg = document.querySelector('.error-message');
                
                [successMsg, errorMsg].forEach(msg => {
                    if (msg) {
                        setTimeout(() => {
                            msg.classList.add('fade-out');
                            setTimeout(() => msg.remove(), 500);
                        }, 3000);
                    }
                });
            }
        };

        // Phone validation
        document.getElementById('phone_number').addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Auto-hide messages
        document.addEventListener('DOMContentLoaded', utils.autoHideMessage);

        // Modal functions
        function showModal(id) { utils.showModal(id); }
        function hideModal(id) { utils.hideModal(id); }

        function deleteProfile() {
            const btn = document.querySelector('#deleteModal .btn-danger');
            const originalText = btn.textContent;
            btn.textContent = 'Deleting...';
            btn.disabled = true;

            fetch('delete_profile.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'confirm_delete=yes'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Profile deleted successfully. Redirecting...');
                    window.location.href = 'index.php?deleted=1';
                } else {
                    alert('Error: ' + data.message);
                    btn.textContent = originalText;
                    btn.disabled = false;
                }
            })
            .catch(error => {
                alert('An error occurred. Please try again.');
                btn.textContent = originalText;
                btn.disabled = false;
            });
        }

        // Event listeners
        window.onclick = (e) => {
            if (e.target.classList.contains('modal')) {
                e.target.style.display = 'none';
            }
        };

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal').forEach(modal => {
                    modal.style.display = 'none';
                });
            }
        });
    </script>
</body>
</html>
