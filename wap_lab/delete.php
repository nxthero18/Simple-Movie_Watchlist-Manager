<?php
require_once 'db.php';

// Get movie ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

try {
    // Check if movie exists and get image filename
    $stmt = $pdo->prepare("SELECT title, image FROM movies WHERE id = ?");
    $stmt->execute([$id]);
    $movie = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$movie) {
        header('Location: index.php');
        exit;
    }
    
    // Delete the movie from database
    $stmt = $pdo->prepare("DELETE FROM movies WHERE id = ?");
    $stmt->execute([$id]);
    
    // Delete associated image file if exists
    if (!empty($movie['image']) && file_exists('uploads/' . $movie['image'])) {
        unlink('uploads/' . $movie['image']);
    }
    
    // Redirect with success message
    header('Location: index.php?deleted=1');
    exit;
    
} catch (PDOException $e) {
    // Redirect with error
    header('Location: index.php?error=' . urlencode('Error deleting movie: ' . $e->getMessage()));
    exit;
}
?>