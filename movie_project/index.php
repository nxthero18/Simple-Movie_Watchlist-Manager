<?php
require_once 'db.php';

// Handle search and filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';

$sql = "SELECT * FROM movies WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND title LIKE ?";
    $params[] = "%$search%";
}

if (!empty($filter)) {
    $sql .= " AND status = ?";
    $params[] = $filter;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle delete success message
$deleted = isset($_GET['deleted']) ? true : false;
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Watchlist Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4">🎬 Movie Watchlist Manager</h1>
                
                <?php if ($deleted): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        Movie deleted successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Search and Filter -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <form method="GET" class="d-flex">
                            <input type="text" name="search" class="form-control me-2" 
                                   placeholder="Search movies..." value="<?= htmlspecialchars($search) ?>">
                            <button type="submit" class="btn btn-outline-primary">Search</button>
                        </form>
                    </div>
                    <div class="col-md-3">
                        <form method="GET">
                            <select name="filter" class="form-select" onchange="this.form.submit()">
                                <option value="">All Movies</option>
                                <option value="Planned" <?= $filter === 'Planned' ? 'selected' : '' ?>>Planned</option>
                                <option value="Watched" <?= $filter === 'Watched' ? 'selected' : '' ?>>Watched</option>
                            </select>
                            <?php if (!empty($search)): ?>
                                <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                            <?php endif; ?>
                        </form>
                    </div>
                    <div class="col-md-3">
                        <a href="add.php" class="btn btn-success w-100">+ Add New Movie</a>
                    </div>
                </div>

                <!-- Movies Grid -->
                <div class="row">
                    <?php if (empty($movies)): ?>
                        <div class="col-12 text-center">
                            <p class="text-muted">No movies found. <a href="add.php">Add your first movie!</a></p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($movies as $movie): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card movie-card h-100">
                                    <?php if (!empty($movie['image']) && file_exists('uploads/' . $movie['image'])): ?>
                                        <img src="uploads/<?= htmlspecialchars($movie['image']) ?>" 
                                             class="card-img-top movie-poster" 
                                             alt="<?= htmlspecialchars($movie['title']) ?> poster">
                                    <?php else: ?>
                                        <div class="card-img-top movie-poster-placeholder d-flex align-items-center justify-content-center">
                                            <span class="text-muted">🎬</span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title"><?= htmlspecialchars($movie['title']) ?></h5>
                                        <p class="card-text flex-grow-1">
                                            <strong>Genre:</strong> <?= htmlspecialchars($movie['genre']) ?><br>
                                            <strong>Status:</strong> 
                                            <span class="badge <?= $movie['status'] === 'Watched' ? 'bg-success' : 'bg-warning' ?>">
                                                <?= $movie['status'] ?>
                                            </span><br>
                                            <strong>Rating:</strong> 
                                            <?php if ($movie['status'] === 'Watched' && $movie['rating'] > 0): ?>
                                                <span class="rating"><?= $movie['rating'] ?>/10 ⭐</span>
                                            <?php else: ?>
                                                <span class="text-muted">Not rated</span>
                                            <?php endif; ?>
                                        </p>
                                        <div class="btn-group w-100 mt-auto">
                                            <a href="edit.php?id=<?= $movie['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                            <a href="delete.php?id=<?= $movie['id'] ?>" class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Are you sure you want to delete this movie?')">Delete</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>