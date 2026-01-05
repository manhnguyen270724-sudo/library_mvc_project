<?php include 'layouts/header.php'; ?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Books</h1>
        </div>
        <div class="col-md-4">
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="<?php echo APP_URL; ?>/books/create" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add New Book
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Search Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo APP_URL; ?>/books" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search by title, author, ISBN..." value="<?php echo htmlspecialchars($keyword ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php if (isset($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($categoryId ?? 0) == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Books List -->
    <div class="row">
        <?php if (isset($books) && count($books) > 0): ?>
            <?php foreach ($books as $book): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        <?php if (!empty($book['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($book['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($book['title']); ?>" style="height: 300px; object-fit: cover;">
                        <?php else: ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                                <i class="fas fa-book fa-5x text-muted"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($book['title']); ?></h5>
                            <p class="card-text text-muted">
                                <small>by <?php echo htmlspecialchars($book['author']); ?></small>
                            </p>
                            <p class="card-text small">
                                <strong>Category:</strong> <?php echo htmlspecialchars($book['category_name'] ?? 'Unknown'); ?>
                            </p>
                            <p class="card-text small">
                                <strong>Available:</strong> <?php echo $book['available']; ?>/<?php echo $book['quantity']; ?>
                            </p>
                            <a href="<?php echo APP_URL; ?>/books/<?php echo $book['id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <a href="<?php echo APP_URL; ?>/books/<?php echo $book['id']; ?>/edit" class="btn btn-warning btn-sm">Edit</a>
                                <a href="<?php echo APP_URL; ?>/books/<?php echo $book['id']; ?>/delete" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">No books found.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>
