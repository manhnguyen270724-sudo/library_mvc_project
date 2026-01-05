<?php include 'layouts/header.php'; ?>

<div class="container mt-5">
    <?php if (isset($book)): ?>
        <div class="row">
            <div class="col-md-4">
                <?php if (!empty($book['image_url'])): ?>
                    <img src="<?php echo htmlspecialchars($book['image_url']); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($book['title']); ?>">
                <?php else: ?>
                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 400px;">
                        <i class="fas fa-book fa-10x text-muted"></i>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-md-8">
                <h1><?php echo htmlspecialchars($book['title']); ?></h1>
                <p class="lead text-muted">by <?php echo htmlspecialchars($book['author']); ?></p>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Publisher:</strong> <?php echo htmlspecialchars($book['publisher'] ?? 'N/A'); ?></p>
                        <p><strong>Year:</strong> <?php echo htmlspecialchars($book['publication_year'] ?? 'N/A'); ?></p>
                        <p><strong>Category:</strong> <?php echo htmlspecialchars($book['category_name'] ?? 'Unknown'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>ISBN:</strong> <?php echo htmlspecialchars($book['isbn'] ?? 'N/A'); ?></p>
                        <p><strong>Total Quantity:</strong> <?php echo $book['quantity']; ?></p>
                        <p><strong>Available:</strong> <span class="badge bg-success"><?php echo $book['available']; ?></span></p>
                    </div>
                </div>

                <div class="mb-4">
                    <h3>Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($book['description'] ?? 'No description available')); ?></p>
                </div>

                <div>
                    <?php if ($book['available'] > 0): ?>
                        <form method="POST" action="<?php echo APP_URL; ?>/transactions/borrow" class="d-inline">
                            <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-hand-holding-book"></i> Borrow This Book
                                </button>
                            <?php else: ?>
                                <a href="<?php echo APP_URL; ?>/login" class="btn btn-primary btn-lg">
                                    Login to Borrow
                                </a>
                            <?php endif; ?>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <strong>Out of Stock</strong> - This book is currently not available.
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="<?php echo APP_URL; ?>/books/<?php echo $book['id']; ?>/edit" class="btn btn-warning btn-lg">
                            <i class="fas fa-edit"></i> Edit Book
                        </a>
                        <a href="<?php echo APP_URL; ?>/books/<?php echo $book['id']; ?>/delete" class="btn btn-danger btn-lg" onclick="return confirm('Are you sure?');">
                            <i class="fas fa-trash"></i> Delete Book
                        </a>
                    <?php endif; ?>
                </div>

                <a href="<?php echo APP_URL; ?>/books" class="btn btn-secondary mt-3">
                    <i class="fas fa-arrow-left"></i> Back to Books
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-danger">Book not found.</div>
    <?php endif; ?>
</div>

<?php include 'layouts/footer.php'; ?>
