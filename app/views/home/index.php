<?php include 'layouts/header.php'; ?>

<div class="container mt-5">
    <div class="row mb-5">
        <div class="col-lg-6">
            <h1><?php echo APP_NAME; ?></h1>
            <p class="lead">Welcome to our library management system. Browse our collection of books and manage your borrowing history.</p>
            <a href="<?php echo APP_URL; ?>/books" class="btn btn-primary btn-lg">
                <i class="fas fa-book"></i> Browse Books
            </a>
        </div>
        <div class="col-lg-6">
            <div class="card bg-light">
                <div class="card-body text-center">
                    <h3><i class="fas fa-book-open text-primary"></i> <?php echo $total_books ?? 0; ?> Books</h3>
                    <p class="text-muted"><?php echo $available_books ?? 0; ?> Available</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title"><i class="fas fa-book text-info"></i> Total Books</h5>
                    <p class="card-text display-4"><?php echo $total_books ?? 0; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title"><i class="fas fa-check-circle text-success"></i> Available</h5>
                    <p class="card-text display-4"><?php echo $available_books ?? 0; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title"><i class="fas fa-list text-warning"></i> Categories</h5>
                    <p class="card-text display-4"><?php echo $categories ?? 0; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <h2 class="mb-4">Featured Books</h2>
            <div class="row">
                <?php if (isset($featured_books) && count($featured_books) > 0): ?>
                    <?php foreach (array_slice($featured_books, 0, 6) as $book): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($book['title']); ?></h5>
                                    <p class="card-text text-muted">by <?php echo htmlspecialchars($book['author']); ?></p>
                                    <p class="card-text small"><?php echo htmlspecialchars(substr($book['description'] ?? '', 0, 100)); ?>...</p>
                                    <a href="<?php echo APP_URL; ?>/books/<?php echo $book['id']; ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>
