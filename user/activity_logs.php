<?php
$pageTitle = "My Activity Logs";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');
require_once('../includes/functions.php');

redirect_if_not_logged_in();

// Pagination Logic
$items_per_page = 7;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $items_per_page;

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM activity_logs WHERE user_id = ?");
$countStmt->execute([$user_id]);
$total_records = $countStmt->fetchColumn();
$total_pages = ceil($total_records / $items_per_page);

// Fetch paginated logs
$stmt = $pdo->prepare("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $user_id, PDO::PARAM_INT);
$stmt->bindValue(2, $items_per_page, PDO::PARAM_INT);
$stmt->bindValue(3, $offset, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-sm-8">
                    <h3 class="fw-bold mb-0 text-dark fs-24" style="font-weight: 800;">My Activity Logs</h3>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col">Action</th>
                                            <th scope="col">Details</th>
                                            <th scope="col">Date & Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($logs)): ?>
                                            <tr>
                                                <td colspan="3" class="text-center">No activity found.</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($logs as $log): ?>
                                                <tr>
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
                            <?php render_pagination($total_pages, $current_page); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('../includes/footer.php'); ?>
