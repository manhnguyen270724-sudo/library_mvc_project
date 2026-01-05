<?php include 'layouts/header.php'; ?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Return Book</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="transaction_id" class="form-label">Select Borrowed Book *</label>
                            <select class="form-select" id="transaction_id" name="transaction_id" required>
                                <option value="">Select Transaction</option>
                                <?php if (isset($borrowed_transactions)): ?>
                                    <?php foreach ($borrowed_transactions as $trans): ?>
                                        <option value="<?php echo $trans['id']; ?>">
                                            <?php echo htmlspecialchars($trans['title']); ?> (Borrowed: <?php echo date('d/m/Y', strtotime($trans['borrow_date'])); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Return Book</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">
                        <span class="badge bg-danger"><?php echo count($overdue_transactions ?? []) ?? 0; ?></span>
                        Overdue Books
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (isset($overdue_transactions) && count($overdue_transactions) > 0): ?>
                        <div class="list-group">
                            <?php foreach ($overdue_transactions as $trans): ?>
                                <div class="list-group-item">
                                    <h6 class="mb-1"><?php echo htmlspecialchars($trans['title']); ?></h6>
                                    <p class="mb-1 text-muted">
                                        <small>Member: <?php echo htmlspecialchars($trans['full_name']); ?></small>
                                    </p>
                                    <p class="mb-0 text-danger">
                                        <small>Due: <?php echo date('d/m/Y', strtotime($trans['due_date'])); ?></small>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No overdue books.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <a href="<?php echo APP_URL; ?>/transactions" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Transactions
    </a>
</div>

<?php include 'layouts/footer.php'; ?>
