<?php
require_once 'db.php';

$error = '';
$success = '';
$movie = null;

// Get movie ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Fetch movie data
try {
    $stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
    $stmt->execute([$id]);
    $movie = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$movie) {
        header('Location: index.php');
        exit;
    }
} catch (PDOException $e) {
    $error = 'Error fetching movie: ' . $e->getMessage();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $genre = trim($_POST['genre']);
    $status = $_POST['status'];
    $rating = (int)$_POST['rating'];

    if (empty($title)) {
        $error = 'Movie title is required.';
    } elseif ($rating < 0 || $rating > 10) {
        $error = 'Rating must be between 0 and 10.';
    } else {
        try {
            $sql = "UPDATE movies SET title = ?, genre = ?, status = ?, rating = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$title, $genre, $status, $rating, $id]);
            $success = 'Movie updated successfully!';
            
            // Refresh movie data
            $movie['title'] = $title;
            $movie['genre'] = $genre;
            $movie['status'] = $status;
            $movie['rating'] = $rating;
        } catch (PDOException $e) {
            $error = 'Error updating movie: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Movie - Watchlist Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Edit Movie</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                        <?php endif; ?>

                        <?php if ($movie): ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label for="title" class="form-label">Movie Title *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?= htmlspecialchars($movie['title']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="genre" class="form-label">Genre</label>
                                <input type="text" class="form-control" id="genre" name="genre" 
                                       value="<?= htmlspecialchars($movie['genre']) ?>"
                                       placeholder="e.g., Action, Drama, Comedy">
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Watch Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="Planned" <?= $movie['status'] === 'Planned' ? 'selected' : '' ?>>Planned</option>
                                    <option value="Watched" <?= $movie['status'] === 'Watched' ? 'selected' : '' ?>>Watched</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="rating" class="form-label">Rating (0-10)</label>
                                <input type="number" class="form-control" id="rating" name="rating" 
                                       min="0" max="10" value="<?= $movie['rating'] ?>">
                                <div class="form-text">Leave as 0 if not watched yet</div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Update Movie</button>
                                <a href="index.php" class="btn btn-secondary">Back to List</a>
                            </div>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>