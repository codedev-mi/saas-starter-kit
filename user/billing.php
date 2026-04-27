<?php
$pageTitle = "Billing & Payments";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');
require_once('../includes/functions.php');

$user_id = $_SESSION['user_id'];

// Fetch current subscription
$subStmt = $pdo->prepare("
    SELECT s.*, p.name as plan_name, p.price as plan_price, p.billing_cycle 
    FROM subscriptions s 
    JOIN plans p ON s.plan_id = p.id 
    WHERE s.user_id = ? AND s.status = 'active'
    LIMIT 1
");
$subStmt->execute([$user_id]);
$subscription = $subStmt->fetch();

// Pagination Logic for Payments
$items_per_page = 7;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $items_per_page;

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM payments WHERE user_id = ?");
$countStmt->execute([$user_id]);
$total_payments = $countStmt->fetchColumn();
$total_pages = ceil($total_payments / $items_per_page);

// Fetch paginated payment history
$payStmt = $pdo->prepare("
    SELECT * FROM payments 
    WHERE user_id = ? 
    ORDER BY payment_date DESC
    LIMIT ? OFFSET ?
");
$payStmt->bindValue(1, $user_id, PDO::PARAM_INT);
$payStmt->bindValue(2, $items_per_page, PDO::PARAM_INT);
$payStmt->bindValue(3, $offset, PDO::PARAM_INT);
$payStmt->execute();
$payments = $payStmt->fetchAll();
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Billing & Subscription</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="dashboard.php">User</a></li>
                                <li class="breadcrumb-item active">Billing</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Current Plan Card -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 h-100" style="border-radius: 1.5rem;">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-4">Current Plan</h5>
                            <?php if($subscription): ?>
                                <div class="bg-primary-subtle p-3 rounded-4 mb-3">
                                    <h4 class="text-primary fw-bold mb-1"><?php echo $subscription['plan_name']; ?></h4>
                                    <p class="text-muted mb-0">$<?php echo number_format($subscription['plan_price'], 2); ?> / <?php echo $subscription['billing_cycle']; ?></p>
                                </div>
                                <div class="mb-3">
                                    <p class="text-muted mb-1 fs-13">Status</p>
                                    <span class="badge bg-success-subtle text-success">Active</span>
                                </div>
                                <div>
                                    <p class="text-muted mb-1 fs-13">Next Renewal</p>
                                    <h6 class="fw-bold"><?php echo date('M d, Y', strtotime($subscription['expires_at'])); ?></h6>
                                </div>
                                <div class="mt-4">
                                    <a href="plans.php" class="btn btn-primary w-100 rounded-pill">Manage Plan</a>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <div class="avatar-md mx-auto mb-3">
                                        <div class="avatar-title bg-light text-muted rounded-circle fs-24">
                                            <i class="ri-error-warning-line"></i>
                                        </div>
                                    </div>
                                    <h5>No Active Plan</h5>
                                    <p class="text-muted">You are currently on the free tier.</p>
                                    <a href="plans.php" class="btn btn-primary rounded-pill px-4 mt-2">Upgrade Now</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Billing History -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-4">Billing History</h5>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle table-nowrap mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Transaction ID</th>
                                            <th>Status</th>
                                            <th>Receipt</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($payments)): ?>
                                            <tr>
                                                <td colspan="5" class="text-center py-4">No payment history found.</td>
                                            </tr>
                                        <?php endif; ?>
                                        <?php foreach($payments as $payment): ?>
                                            <tr>
                                                <td><?php echo date('d M, Y', strtotime($payment['payment_date'])); ?></td>
                                                <td class="fw-bold">$<?php echo number_format($payment['amount'], 2); ?></td>
                                                <td class="text-muted"><?php echo $payment['transaction_id']; ?></td>
                                                <td>
                                                    <span class="badge <?php echo $payment['payment_status'] == 'completed' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'; ?>">
                                                        <?php echo ucfirst($payment['payment_status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-soft-primary rounded-pill">
                                                        <i class="ri-download-2-line align-bottom"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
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
