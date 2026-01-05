<?php include 'layouts/header.php'; ?>

<div class="container mt-5">
    <h1 class="mb-4">Admin Dashboard</h1>

    <!-- Statistics -->
    <div class="row mb-5">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase">Total Books</h6>
                            <h2 class="card-text"><?php echo $total_books ?? 0; ?></h2>
                        </div>
                        <i class="fas fa-book fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase">Available</h6>
                            <h2 class="card-text"><?php echo $available_books ?? 0; ?></h2>
                        </div>
                        <i class="fas fa-check-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase">Members</h6>
                            <h2 class="card-text"><?php echo $total_members ?? 0; ?></h2>
                        </div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase">Overdue</h6>
                            <h2 class="card-text"><?php echo $overdue_count ?? 0; ?></h2>
                        </div>
                        <i class="fas fa-exclamation-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-secondary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase">Active Members</h6>
                            <h2 class="card-text"><?php echo $active_members ?? 0; ?></h2>
                        </div>
                        <i class="fas fa-user-check fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase">Borrowing</h6>
                            <h2 class="card-text"><?php echo $total_borrowing ?? 0; ?></h2>
                        </div>
                        <i class="fas fa-hand-holding-book fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card text-white bg-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase">Total Fines</h6>
                            <h2 class="card-text"><?php echo number_format($total_fines ?? 0); ?> VND</h2>
                        </div>
                        <i class="fas fa-money-bill fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue Books Alert -->
    <?php if (isset($overdue_books) && count($overdue_books) > 0): ?>
        <div class="alert alert-danger mb-5">
            <h4 class="alert-heading">
                <i class="fas fa-exclamation-triangle"></i> <?php echo count($overdue_books); ?> Overdue Book(s)
            </h4>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Member</th>
                            <th>Due Date</th>
                            <th>Days Overdue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($overdue_books as $book): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($book['title']); ?></td>
                                <td><?php echo htmlspecialchars($book['full_name']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($book['due_date'])); ?></td>
                                <td>
                                    <?php 
                                    $days = (new DateTime())->diff(new DateTime($book['due_date']))->days;
                                    echo $days;
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- Recent Transactions -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Recent Transactions</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Member</th>
                        <th>Book</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($recent_transactions)): ?>
                        <?php foreach ($recent_transactions as $trans): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($trans['full_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($trans['title'] ?? 'N/A'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($trans['borrow_date'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($trans['due_date'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $trans['status'] === 'returned' ? 'success' : 'primary'; ?>">
                                        <?php echo ucfirst($trans['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>
