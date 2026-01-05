<?php include 'layouts/header.php'; ?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Transactions</h1>
        </div>
        <div class="col-md-4">
            <a href="<?php echo APP_URL; ?>/transactions/borrow" class="btn btn-primary">
                <i class="fas fa-plus"></i> New Borrowing
            </a>
            <a href="<?php echo APP_URL; ?>/transactions/return" class="btn btn-success">
                <i class="fas fa-undo"></i> Return Book
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link <?php echo !$status ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>/transactions">
                        All (<?php echo count($transactions) ?? 0; ?>)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $status === 'borrowed' ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>/transactions?status=borrowed">
                        Borrowed
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $status === 'returned' ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>/transactions?status=returned">
                        Returned
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/transactions?status=overdue">
                        <span class="badge bg-danger"><?php echo $overdue_count ?? 0; ?></span> Overdue
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Member</th>
                    <th>Book</th>
                    <th>Borrow Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <th>Fine</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($transactions) && count($transactions) > 0): ?>
                    <?php foreach ($transactions as $trans): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($trans['full_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($trans['title'] ?? 'N/A'); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($trans['borrow_date'])); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($trans['due_date'])); ?></td>
                            <td><?php echo $trans['return_date'] ? date('d/m/Y', strtotime($trans['return_date'])) : '-'; ?></td>
                            <td>
                                <span class="badge bg-<?php echo $trans['status'] === 'returned' ? 'success' : ($trans['status'] === 'overdue' ? 'danger' : 'primary'); ?>">
                                    <?php echo ucfirst($trans['status']); ?>
                                </span>
                            </td>
                            <td><?php echo number_format($trans['fine'] ?? 0); ?> VND</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No transactions found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>
