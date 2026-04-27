<?php
$pageTitle = "Activity Logs";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');
require_once('../includes/functions.php');

redirect_if_not_admin();

// Handle Clear All Logs
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_logs'])) {
    $pdo->query("DELETE FROM activity_logs");
    log_activity($pdo, $_SESSION['user_id'], 'clear_logs', "Administrator cleared all system activity logs");
    header("Location: activity_logs.php?success=logs_cleared");
    exit;
}

// Pagination
$limit = 7;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch total records for pagination
$countStmt = $pdo->query("SELECT COUNT(*) FROM activity_logs");
$total_records = $countStmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

// Fetch logs with user details
$stmt = $pdo->prepare("
    SELECT al.*, u.name, u.email, u.avatar 
    FROM activity_logs al 
    JOIN users u ON al.user_id = u.id 
    ORDER BY al.created_at DESC 
    LIMIT ? OFFSET ?
");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll();

// Stats for headers
$totalLogs = $pdo->query("SELECT COUNT(*) FROM activity_logs")->fetchColumn();
$loginsToday = $pdo->query("SELECT COUNT(*) FROM activity_logs WHERE action = 'login' AND created_at >= NOW() - INTERVAL 1 DAY")->fetchColumn();
$deletesDetected = $pdo->query("SELECT COUNT(*) FROM activity_logs WHERE (action LIKE '%delete%' OR action LIKE '%remove%') AND created_at >= NOW() - INTERVAL 7 DAY")->fetchColumn();
?>



<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Security Logs</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="dashboard.php">Analysis</a></li>
                                <li class="breadcrumb-item active">Activity Logs</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <!-- Total Logs -->
                <div class="col-xl-4 col-md-6">
                    <div class="card p-3 shadow-sm" style="border-radius: 2rem; border: none;">
                        <div class="card-body p-1">
                            <p class="text-muted fw-semibold fs-13 mb-1">Total Logs</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="fs-22 fw-bold text-dark mb-0"><?php echo $totalLogs; ?></h4>
                                <div class="bg-success-subtle p-2 rounded-circle">
                                    <i class="ri-list-check-2 text-success fs-20"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logins Today -->
                <div class="col-xl-4 col-md-6">
                    <div class="card p-3 shadow-sm" style="border-radius: 2rem; border: none;">
                        <div class="card-body p-1">
                            <p class="text-muted fw-semibold fs-13 mb-1">Logins Today</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="fs-22 fw-bold text-dark mb-0"><?php echo $loginsToday; ?></h4>
                                <div class="bg-primary-subtle p-2 rounded-circle">
                                    <i class="ri-login-box-line text-primary fs-20"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Security Alerts (7d) -->
                <div class="col-xl-4 col-md-6">
                    <div class="card p-3 shadow-sm" style="border-radius: 2rem; border: none;">
                        <div class="card-body p-1">
                            <p class="text-muted fw-semibold fs-13 mb-1">Security Deletes (7d)</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="fs-22 fw-bold text-dark mb-0"><?php echo $deletesDetected; ?></h4>
                                <div class="bg-danger-subtle p-2 rounded-circle">
                                    <i class="ri-error-warning-line text-danger fs-20"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm" style="border-radius: 2rem; border: none;">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-4">
                                <h5 class="card-title mb-0 flex-grow-1 fw-bold">System Activity Stream</h5>
                                <div class="flex-shrink-0">
                                    <form action="activity_logs.php" method="POST" onsubmit="return confirm('CRITICAL: This will permanently delete ALL system logs. Continue?');">
                                        <button type="submit" name="clear_logs" class="btn btn-soft-danger btn-sm rounded-pill px-3">
                                            <i class="ri-delete-bin-line align-bottom me-1"></i> Clear All Logs
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col">User</th>
                                            <th scope="col">Action</th>
                                            <th scope="col">Details</th>
                                            <th scope="col">Date & Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($logs)): ?>
                                            <tr>
                                                <td colspan="5" class="text-center">No activity found yet.</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($logs as $log): ?>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="flex-shrink-0 me-2">
                                                                <img src="../assets/images/users/<?php echo $log['avatar'] ?: 'avatar-1.jpg'; ?>" alt="" class="avatar-xs rounded-circle">
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-0 fs-13"><?php echo htmlspecialchars($log['name']); ?></h6>
                                                                <p class="text-muted mb-0 fs-11"><?php echo htmlspecialchars($log['email']); ?></p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                        $badgeClass = 'bg-info-subtle text-info';
                                                        if (strpos($log['action'], 'delete') !== false) $badgeClass = 'bg-danger-subtle text-danger';
                                                        if (strpos($log['action'], 'login') !== false) $badgeClass = 'bg-success-subtle text-success';
                                                        if (strpos($log['action'], 'password') !== false) $badgeClass = 'bg-warning-subtle text-warning';
                                                        ?>
                                                        <span class="badge <?php echo $badgeClass; ?> text-uppercase"><?php echo str_replace('_', ' ', $log['action']); ?></span>
                                                    </td>
                                                    <td><span class="text-muted"><?php echo htmlspecialchars($log['details']); ?></span></td>

                                                    <td><?php echo date('d M, Y h:i A', strtotime($log['created_at'])); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <?php render_pagination($total_pages, $page); ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once('../includes/footer.php'); ?>
