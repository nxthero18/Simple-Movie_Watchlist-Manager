<?php
require_once 'includes/auth.php';
require_once 'includes/user.php';

$auth = new Auth();
$auth->requireLogin();

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify the user wants to delete their profile
    if (isset($_POST['confirm_delete']) && $_POST['confirm_delete'] === 'yes') {
        $userClass = new User();
        
        if ($userClass->deleteUser($_SESSION['user_id'])) {
            session_destroy();
            $response['success'] = true;
            $response['message'] = 'Profile deleted successfully';
        } else {
            $response['message'] = 'Failed to delete profile. Please try again.';
        }
    } else {
        $response['message'] = 'Profile deletion not confirmed.';
    }
}

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

if ($response['success']) {
    header('Location: index.php?deleted=1');
} else {
    header('Location: dashboard.php?error=' . urlencode($response['message']));
}
exit();
?>
