<?php
require_once 'db.php';

// Handle search and filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';

$sql = "SELECT * FROM movies WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (title LIKE ? OR genre LIKE ?)";
    $params[] = "%$search%";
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container fade-in">
        <div class="row">
            <div class="col-12">
                <h1><i class="fas fa-film me-3"></i>Movie Watchlist Manager</h1>
                
                <?php if ($deleted): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>
                        Movie deleted successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Enhanced Search and Filter Section -->
                <div class="search-filter-section">
                    <div class="row align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">
                                <i class="fas fa-search me-2"></i>Search Movies
                                
                            </label>
                            <form method="GET" class="d-flex" id="searchForm">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="Search by title or genre..." 
                                           value="<?= htmlspecialchars($search) ?>"
                                           id="searchInput">
                                    <?php if (!empty($filter)): ?>
                                        <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
                                    <?php endif; ?>
                                    <button type="submit" class="btn btn-outline-primary" id="searchBtn">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <?php if (!empty($search)): ?>
                                        <a href="<?= !empty($filter) ? '?filter=' . urlencode($filter) : 'index.php' ?>" 
                                           class="btn btn-outline-secondary" title="Clear search">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">
                                <i class="fas fa-filter me-2"></i>Filter by Status
                            </label>
                            <form method="GET" id="filterForm">
                                <select name="filter" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Movies</option>
                                    <option value="Planned" <?= $filter === 'Planned' ? 'selected' : '' ?>>
                                        📅 Planned
                                    </option>
                                    <option value="Watched" <?= $filter === 'Watched' ? 'selected' : '' ?>>
                                        ✅ Watched
                                    </option>
                                </select>
                                <?php if (!empty($search)): ?>
                                    <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                                <?php endif; ?>
                            </form>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex gap-2">
                                <a href="add.php" class="btn btn-success flex-fill">
                                    <i class="fas fa-plus me-2"></i>Add New Movie
                                </a>
                                
                            </div>
                        </div>
                    </div>
                    
                    <!-- Search Results Info -->
                    <?php if (!empty($search) || !empty($filter)): ?>
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Showing <?= count($movies) ?> result(s)
                                    <?php if (!empty($search)): ?>
                                        for "<strong><?= htmlspecialchars($search) ?></strong>"
                                    <?php endif; ?>
                                    <?php if (!empty($filter)): ?>
                                        <?= !empty($search) ? ' in ' : 'for ' ?>
                                        <strong><?= $filter ?></strong> movies
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Movies Grid -->
                <div class="row" id="moviesGrid">
                    <?php if (empty($movies)): ?>
                        <div class="col-12">
                            <div class="no-movies-state scale-in">
                                <div class="display-1">
                                    <?php if (!empty($search) || !empty($filter)): ?>
                                        🔍
                                    <?php else: ?>
                                        🎬
                                    <?php endif; ?>
                                </div>
                                <h3 class="mb-3">
                                    <?php if (!empty($search) || !empty($filter)): ?>
                                        No movies found
                                    <?php else: ?>
                                        No movies in your watchlist
                                    <?php endif; ?>
                                </h3>
                                <p class="text-muted mb-4">
                                    <?php if (!empty($search) || !empty($filter)): ?>
                                        Try adjusting your search criteria or 
                                        <a href="index.php" class="text-decoration-none">view all movies</a>.
                                    <?php else: ?>
                                        Start building your movie collection!
                                    <?php endif; ?>
                                </p>
                                <?php if (empty($search) && empty($filter)): ?>
                                    <a href="add.php" class="btn btn-success btn-lg">
                                        <i class="fas fa-plus me-2"></i>Add Your First Movie
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($movies as $index => $movie): ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="movie-card h-100 scale-in" style="animation-delay: <?= $index * 0.1 ?>s">
                                    <?php if (!empty($movie['image']) && file_exists('uploads/' . $movie['image'])): ?>
                                        <div class="position-relative">
                                            <img src="uploads/<?= htmlspecialchars($movie['image']) ?>" 
                                                 class="card-img-top movie-poster" 
                                                 alt="<?= htmlspecialchars($movie['title']) ?> poster"
                                                 loading="lazy">
                                            <div class="position-absolute top-0 end-0 m-3">
                                                <span class="badge <?= $movie['status'] === 'Watched' ? 'bg-success' : 'bg-warning' ?>">
                                                    <i class="fas <?= $movie['status'] === 'Watched' ? 'fa-check' : 'fa-clock' ?> me-1"></i>
                                                    <?= $movie['status'] ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="card-img-top movie-poster-placeholder">
                                            <div class="text-center">
                                                <i class="fas fa-film"></i>
                                                <div class="position-absolute top-0 end-0 m-3">
                                                    <span class="badge <?= $movie['status'] === 'Watched' ? 'bg-success' : 'bg-warning' ?>">
                                                        <i class="fas <?= $movie['status'] === 'Watched' ? 'fa-check' : 'fa-clock' ?> me-1"></i>
                                                        <?= $movie['status'] ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title">
                                            <i class="fas fa-video me-2 text-primary"></i>
                                            <?php
                                            // Highlight search terms in title
                                            $title = htmlspecialchars($movie['title']);
                                            if (!empty($search)) {
                                                $title = preg_replace('/(' . preg_quote($search, '/') . ')/i', '<mark>$1</mark>', $title);
                                            }
                                            echo $title;
                                            ?>
                                        </h5>
                                        <div class="card-text flex-grow-1">
                                            <?php if (!empty($movie['genre'])): ?>
                                                <p class="mb-2">
                                                    <i class="fas fa-tags me-2 text-muted"></i>
                                                    <strong>Genre:</strong> 
                                                    <span class="text-primary">
                                                        <?php
                                                        // Highlight search terms in genre
                                                        $genre = htmlspecialchars($movie['genre']);
                                                        if (!empty($search)) {
                                                            $genre = preg_replace('/(' . preg_quote($search, '/') . ')/i', '<mark>$1</mark>', $genre);
                                                        }
                                                        echo $genre;
                                                        ?>
                                                    </span>
                                                </p>
                                            <?php endif; ?>
                                            
                                            <p class="mb-2">
                                                <i class="fas fa-star me-2 text-warning"></i>
                                                <strong>Rating:</strong> 
                                                <?php if ($movie['status'] === 'Watched' && $movie['rating'] > 0): ?>
                                                    <span class="rating">
                                                        <?= $movie['rating'] ?>/10
                                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                                            <i class="fas fa-star <?= $i <= ($movie['rating']/2) ? 'text-warning' : 'text-muted' ?>"></i>
                                                        <?php endfor; ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">Not rated yet</span>
                                                <?php endif; ?>
                                            </p>
                                            
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                Added <?= date('M j, Y', strtotime($movie['created_at'])) ?>
                                            </small>
                                        </div>
                                        
                                        <div class="btn-group w-100 mt-3">
                                            <a href="edit.php?id=<?= $movie['id'] ?>" class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit me-1"></i>Edit
                                            </a>
                                            <a href="delete.php?id=<?= $movie['id'] ?>" class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Are you sure you want to delete \'<?= htmlspecialchars($movie['title']) ?>\'?')">
                                                <i class="fas fa-trash me-1"></i>Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <?php require 'footer.php'; ?>
            </div>
        </div>
    </div>

    <!-- External JavaScript Files -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>