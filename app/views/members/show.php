<?php include 'layouts/header.php'; ?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Member Details</h1>
        </div>
    </div>

    <?php if (isset($member)): ?>
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title">Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Member Code:</strong> <?php echo htmlspecialchars($member['member_code']); ?></p>
                        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($member['full_name']); ?></p>
                        <p><strong>Username:</strong> <?php echo htmlspecialchars($member['username']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($member['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($member['phone'] ?? 'N/A'); ?></p>
                        <p><strong>Address:</strong> <?php echo htmlspecialchars($member['address'] ?? 'N/A'); ?></p>
                        <p><strong>Join Date:</strong> <?php echo date('d/m/Y', strtotime($member['join_date'])); ?></p>
                        <p>
                            <strong>Status:</strong>
                            <span class="badge bg-<?php echo $member['status'] === 'active' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($member['status']); ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <a href="<?php echo APP_URL; ?>/members/<?php echo $member['id']; ?>/edit" class="btn btn-warning mb-3">
                    <i class="fas fa-edit"></i> Edit Member
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Borrowing History</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Book Title</th>
                                    <th>Author</th>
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
                                            <td><?php echo htmlspecialchars($trans['title']); ?></td>
                                            <td><?php echo htmlspecialchars($trans['author']); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($trans['borrow_date'])); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($trans['due_date'])); ?></td>
                                            <td><?php echo $trans['return_date'] ? date('d/m/Y', strtotime($trans['return_date'])) : 'Not returned'; ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $trans['status'] === 'returned' ? 'success' : 'primary'; ?>">
                                                    <?php echo ucfirst($trans['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo number_format($trans['fine'] ?? 0); ?> VND</td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No borrowing history.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <a href="<?php echo APP_URL; ?>/members" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Back to Members
        </a>
    <?php else: ?>
        <div class="alert alert-danger">Member not found.</div>
    <?php endif; ?>
</div>

<?php include 'layouts/footer.php'; ?>
