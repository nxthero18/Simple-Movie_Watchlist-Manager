<?php
require_once 'db.php';

$error = '';
$success = '';

// Create uploads directory if it doesn't exist
if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $genre = trim($_POST['genre']);
    $status = $_POST['status'];
    $rating = (int)$_POST['rating'];
    $image_name = null;

    if (empty($title)) {
        $error = 'Movie title is required.';
    } elseif ($rating < 0 || $rating > 10) {
        $error = 'Rating must be between 0 and 10.';
    } else {
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            
            
            $file_type = $_FILES['image']['type'];
            $file_size = $_FILES['image']['size'];
            $file_tmp = $_FILES['image']['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            
            if (!in_array($file_type, $allowed_types)) {
                $error = 'Invalid file type. Please upload JPG, PNG, or GIF images only.';
            
            } else {
                // Generate unique filename
                $image_name = uniqid() . '_' . time() . '.' . $file_ext;
                $upload_path = 'uploads/' . $image_name;
                
                if (!move_uploaded_file($file_tmp, $upload_path)) {
                    $error = 'Failed to upload image.';
                    $image_name = null;
                }
            }
        }
        
        if (empty($error)) {
            try {
                $sql = "INSERT INTO movies (title, genre, status, rating, image) VALUES (?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$title, $genre, $status, $rating, $image_name]);
                $success = 'Movie added successfully!';
                
                // Clear form data
                $title = $genre = '';
                $status = 'Planned';
                $rating = 0;
            } catch (PDOException $e) {
                $error = 'Error adding movie: ' . $e->getMessage();
                
                // Delete uploaded image if database insert failed
                if ($image_name && file_exists('uploads/' . $image_name)) {
                    unlink('uploads/' . $image_name);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movie - Watchlist Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">
                            <i class="fas fa-plus me-2"></i>Add New Movie
                        </h3>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                <?= htmlspecialchars($success) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">
                                            <i class="fas fa-film me-2"></i>Movie Title *
                                        </label>
                                        <input type="text" class="form-control" id="title" name="title" 
                                               value="<?= isset($title) ? htmlspecialchars($title) : '' ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="genre" class="form-label">
                                            <i class="fas fa-tags me-2"></i>Genre
                                        </label>
                                        <input type="text" class="form-control" id="genre" name="genre" 
                                               value="<?= isset($genre) ? htmlspecialchars($genre) : '' ?>"
                                               placeholder="e.g., Action, Drama, Comedy">
                                    </div>

                                    <div class="mb-3">
                                        <label for="status" class="form-label">
                                            <i class="fas fa-list me-2"></i>Watch Status
                                        </label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="Planned" <?= (!isset($status) || $status === 'Planned') ? 'selected' : '' ?>>
                                                📅 Planned
                                            </option>
                                            <option value="Watched" <?= (isset($status) && $status === 'Watched') ? 'selected' : '' ?>>
                                                ✅ Watched
                                            </option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="rating" class="form-label">
                                            <i class="fas fa-star me-2"></i>Rating (0-10)
                                        </label>
                                        <input type="number" class="form-control" id="rating" name="rating" 
                                               min="0" max="10" value="<?= isset($rating) ? $rating : 0 ?>">
                                        <div class="form-text">Leave as 0 if not watched yet</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="image" class="form-label">
                                            <i class="fas fa-image me-2"></i>Movie Poster
                                        </label>
                                        <input type="file" class="form-control" id="image" name="image" 
                                               accept="image/jpeg,image/jpg,image/png,image/gif">
                                        <div class="form-text">
                                            Upload JPG, PNG images <br>
                                            Leave empty if no poster available
                                        </div>
                                    </div>
                                    
                                    <div class="image-preview-container">
                                        <div id="imagePreview" class="image-preview d-none">
                                            <img id="previewImg" src="/placeholder.svg" alt="Preview" class="img-fluid rounded">
                                            <button type="button" class="btn btn-sm btn-danger mt-2" onclick="clearImagePreview()">
                                                <i class="fas fa-times me-1"></i>Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-plus me-2"></i>Add Movie
                                </button>
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Back to List
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- External JavaScript Files -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>