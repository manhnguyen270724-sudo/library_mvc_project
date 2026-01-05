<?php include 'layouts/header.php'; ?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Members</h1>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link <?php echo !$status ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>/members">
                        All Members (<?php echo count($members) ?? 0; ?>)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $status === 'active' ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>/members?status=active">
                        Active (<?php echo $active_count ?? 0; ?>)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $status === 'suspended' ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>/members?status=suspended">
                        Suspended (<?php echo $suspended_count ?? 0; ?>)
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Member Code</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Join Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($members) && count($members) > 0): ?>
                    <?php foreach ($members as $member): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($member['member_code']); ?></td>
                            <td><?php echo htmlspecialchars($member['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($member['username']); ?></td>
                            <td><?php echo htmlspecialchars($member['email']); ?></td>
                            <td><?php echo htmlspecialchars($member['phone'] ?? 'N/A'); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($member['join_date'])); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $member['status'] === 'active' ? 'success' : 'warning'; ?>">
                                    <?php echo ucfirst($member['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo APP_URL; ?>/members/<?php echo $member['id']; ?>" class="btn btn-info btn-sm">View</a>
                                <a href="<?php echo APP_URL; ?>/members/<?php echo $member['id']; ?>/edit" class="btn btn-warning btn-sm">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">No members found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>
