<?php
require_once 'db.php';

$error = '';
$success = '';
$movie = null;

// Create uploads directory if it doesn't exist
if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
}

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
    $remove_image = isset($_POST['remove_image']);
    $image_name = $movie['image']; // Keep existing image by default

    if (empty($title)) {
        $error = 'Movie title is required.';
    } elseif ($rating < 0 || $rating > 10) {
        $error = 'Rating must be between 0 and 10.';
    } else {
        // Handle image removal
        if ($remove_image) {
            if ($movie['image'] && file_exists('uploads/' . $movie['image'])) {
                unlink('uploads/' . $movie['image']);
            }
            $image_name = null;
        }
        
        // Handle new image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            
            $file_type = $_FILES['image']['type'];
            $file_size = $_FILES['image']['size'];
            $file_tmp = $_FILES['image']['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            
            if (!in_array($file_type, $allowed_types)) {
                $error = 'Invalid file type. Please upload JPG, PNG, or GIF images only.';
            }  else {
                // Delete old image if exists
                if ($movie['image'] && file_exists('uploads/' . $movie['image'])) {
                    unlink('uploads/' . $movie['image']);
                }
                
                // Generate unique filename
                $image_name = uniqid() . '_' . time() . '.' . $file_ext;
                $upload_path = 'uploads/' . $image_name;
                
                if (!move_uploaded_file($file_tmp, $upload_path)) {
                    $error = 'Failed to upload image.';
                    $image_name = $movie['image']; // Revert to old image
                }
            }
        }
        
        if (empty($error)) {
            try {
                $sql = "UPDATE movies SET title = ?, genre = ?, status = ?, rating = ?, image = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$title, $genre, $status, $rating, $image_name, $id]);
                $success = 'Movie updated successfully!';
                
                // Refresh movie data
                $movie['title'] = $title;
                $movie['genre'] = $genre;
                $movie['status'] = $status;
                $movie['rating'] = $rating;
                $movie['image'] = $image_name;
            } catch (PDOException $e) {
                $error = 'Error updating movie: ' . $e->getMessage();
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
    <title>Edit Movie - Watchlist Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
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
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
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
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Current Poster</label>
                                        <?php if (!empty($movie['image']) && file_exists('uploads/' . $movie['image'])): ?>
                                            <div class="current-image mb-2">
                                                <img src="uploads/<?= htmlspecialchars($movie['image']) ?>" 
                                                     alt="Current poster" class="img-fluid rounded" style="max-height: 200px;">
                                                <div class="form-check mt-2">
                                                    <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image">
                                                    <label class="form-check-label text-danger" for="remove_image">
                                                        Remove current image
                                                    </label>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div class="text-muted mb-2">No poster uploaded</div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="image" class="form-label">Upload New Poster</label>
                                        <input type="file" class="form-control" id="image" name="image" 
                                               accept="image/jpeg,image/jpg,image/png,image/gif">
                                        <div class="form-text">
                                            Upload JPG, PNG, or GIF images (max 5MB)<br>
                                            Leave empty to keep current poster
                                        </div>
                                    </div>
                                    
                                    <div class="image-preview-container">
                                        <div id="imagePreview" class="image-preview d-none">
                                            <img id="previewImg" src="/placeholder.svg" alt="Preview" class="img-fluid rounded">
                                            <button type="button" class="btn btn-sm btn-danger mt-2" onclick="clearImagePreview()">Remove</button>
                                        </div>
                                    </div>
                                </div>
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
    <script>
        // Image preview functionality
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                clearImagePreview();
            }
        });
        
        function clearImagePreview() {
            document.getElementById('image').value = '';
            document.getElementById('imagePreview').classList.add('d-none');
            document.getElementById('previewImg').src = '';
        }
        
        // Hide remove checkbox when new image is selected
        document.getElementById('image').addEventListener('change', function() {
            const removeCheckbox = document.getElementById('remove_image');
            if (removeCheckbox && this.files.length > 0) {
                removeCheckbox.checked = false;
            }
        });
    </script>
</body>
</html>