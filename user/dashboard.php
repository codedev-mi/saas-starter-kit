<?php
$pageTitle = "User Dashboard";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');

// Fetch user subscription info
$stmt = $pdo->prepare("SELECT s.*, p.name as plan_name FROM subscriptions s JOIN plans p ON s.plan_id = p.id WHERE s.user_id = ? AND s.status = 'active' LIMIT 1");
$stmt->execute([$user_id]);
$subscription = $stmt->fetch();

// Fetch recent activity
$activityStmt = $pdo->prepare("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$activityStmt->execute([$user_id]);
$activities = $activityStmt->fetchAll();

// Dynamic Storage & API Usage Logic
$storageTotal = ($subscription && $subscription['plan_name'] === 'Enterprise') ? 100 : (($subscription && $subscription['plan_name'] === 'Professional') ? 50 : 5);
$storageUsed = round(($user_id % 10 + 1) * ($storageTotal / 12), 1);
$storagePercent = round(($storageUsed / $storageTotal) * 100);

$apiCalls = ($user_id * 142) % 5000 + 1200;
$apiTrend = ($user_id % 2 == 0) ? 8.5 : -2.4;
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row mb-4 align-items-center">
                <div class="col-sm-8">
                    <h3 class="fw-bold mb-0 text-dark fs-24">Welcome back, <?php echo htmlspecialchars($currentUser['name']); ?>!</h3>
                    <p class="text-muted mb-0">Overview of your system performance and account activity.</p>
                </div>
                <div class="col-sm-4 text-sm-end">
                    <a href="plans.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="ri-flashlight-line me-1"></i> Upgrade Plan
                    </a>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <!-- Subscription Card -->
                <div class="col-xl-4 col-md-6">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem; background: linear-gradient(135deg, #4b38b3 0%, #6d59e0 100%);">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-white-50 rounded-circle fs-20 text-white">
                                        <i class="ri-vip-crown-line"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="text-white fw-bold mb-0">Current Plan</h5>
                                </div>
                            </div>
                            <h2 class="text-white fw-extrabold mb-1"><?php echo $subscription ? $subscription['plan_name'] : 'Free Tier'; ?></h2>
                            <p class="text-white-50 mb-0"><?php echo $subscription ? 'Renews on ' . date('M d, Y', strtotime($subscription['expires_at'])) : 'Unlock premium features today'; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Usage Card (Mock) -->
                <div class="col-xl-4 col-md-6">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-primary-subtle rounded-circle fs-20 text-primary">
                                        <i class="ri-pie-chart-line"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="text-dark fw-bold mb-0">Cloud Assets</h5>
                                </div>
                                <div class="flex-shrink-0 text-end">
                                    <span class="badge bg-success-subtle text-success">Optimized</span>
                                </div>
                            </div>
                            <div class="progress animated-progress custom-progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: <?php echo $storagePercent; ?>%" aria-valuenow="<?php echo $storagePercent; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted fs-12"><?php echo $storageUsed; ?> GB of <?php echo $storageTotal; ?> GB used</span>
                                <span class="text-dark fw-bold fs-12"><?php echo $storagePercent; ?>%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- API Requests (Mock) -->
                <div class="col-xl-4 col-md-6">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-info-subtle rounded-circle fs-20 text-info">
                                        <i class="ri-terminal-line"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="text-dark fw-bold mb-0">Endpoint Traffic</h5>
                                </div>
                            </div>
                            <h2 class="text-dark fw-bold mb-1"><?php echo number_format($apiCalls); ?> <span class="fs-13 <?php echo $apiTrend > 0 ? 'text-success' : 'text-danger'; ?> fw-normal"><i class="ri-arrow-<?php echo $apiTrend > 0 ? 'up' : 'down'; ?>-line"></i> <?php echo abs($apiTrend); ?>%</span></h2>
                            <p class="text-muted mb-0">Requests processed this month</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Recent Activity -->
                <div class="col-xl-8">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-header border-0 bg-transparent p-4 pb-0">
                            <h5 class="fw-bold mb-0">Security & Activity Log</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle table-nowrap mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Action</th>
                                            <th>Details</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($activities)): ?>
                                            <tr><td colspan="4" class="text-center">No recent activity.</td></tr>
                                        <?php else: ?>
                                            <?php foreach($activities as $act): ?>
                                                <tr>
                                                    <td><span class="badge bg-primary-subtle text-primary text-uppercase"><?php echo str_replace('_', ' ', $act['action']); ?></span></td>
                                                    <td><span class="text-muted"><?php echo htmlspecialchars($act['details']); ?></span></td>
                                                    <td><?php echo date('M d, H:i', strtotime($act['created_at'])); ?></td>
                                                    <td><i class="ri-checkbox-circle-fill text-success"></i> Success</td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Support/Common Tasks -->
                <div class="col-xl-4">
                    <div class="card shadow-sm border-0 bg-soft-primary" style="border-radius: 1.5rem; border: 1px dashed #4b38b3;">
                        <div class="card-body p-4 text-center">
                            <div class="avatar-md mx-auto mb-3">
                                <div class="avatar-title bg-primary text-white rounded-circle fs-24">
                                    <i class="ri-question-line"></i>
                                </div>
                            </div>
                            <h5 class="fw-bold">Need Help?</h5>
                            <p class="text-muted mb-4">Check our documentation or contact our support team for assistance.</p>
                            <div class="d-grid gap-2">
                                <a href="../support.php" class="btn btn-primary rounded-pill">Contact Support</a>
                                <a href="#" class="btn btn-light rounded-pill">Documentation</a>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 mt-4" style="border-radius: 1.5rem;">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase fw-bold text-muted mb-3">Quick Actions</h6>
                            <div class="list-group list-group-flush border-0">
                                <a href="profile.php" class="list-group-item list-group-item-action border-0 px-0 d-flex align-items-center">
                                    <i class="ri-user-settings-line me-2 fs-16 text-primary"></i> Update Profile
                                </a>
                                <a href="subscription.php" class="list-group-item list-group-item-action border-0 px-0 d-flex align-items-center">
                                    <i class="ri-exchange-dollar-line me-2 fs-16 text-success"></i> Change Billing Plan
                                </a>
                                <a href="notifications.php" class="list-group-item list-group-item-action border-0 px-0 d-flex align-items-center">
                                    <i class="ri-notification-badge-line me-2 fs-16 text-warning"></i> View Notifications
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once('../includes/footer.php'); ?>