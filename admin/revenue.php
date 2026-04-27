<?php
$pageTitle = "Revenue & Payments Management";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');
require_once('../includes/functions.php');

redirect_if_not_admin();

// Fetch metrics
$totalRevenue = $pdo->query("SELECT SUM(amount) FROM payments")->fetchColumn() ?: 0;
$revenueMonth = $pdo->query("SELECT SUM(amount) FROM payments WHERE MONTH(payment_date) = MONTH(CURRENT_DATE) AND YEAR(payment_date) = YEAR(CURRENT_DATE)")->fetchColumn() ?: 0;
$pendingRefunds = 0; // Conceptual for SaaS demo
$totalTransactions = $pdo->query("SELECT COUNT(*) FROM payments")->fetchColumn();

// Pagination Logic
$items_per_page = 7;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $items_per_page;
$total_pages = ceil($totalTransactions / $items_per_page);

// Recent payments from everyone
$stmt = $pdo->prepare("
    SELECT p.*, u.name, u.email, u.avatar 
    FROM payments p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.payment_date DESC 
    LIMIT ? OFFSET ?
");
$stmt->bindValue(1, $items_per_page, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$payments = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <?php 
            if(isset($_GET['success'])) {
                display_alert('Transaction record updated!');
            }
            if(isset($_GET['error'])) {
                $error_msg = 'An error occurred.';
                if($_GET['error'] == 'demo_mode_disabled') $error_msg = 'This financial action is disabled in demo mode.';
                display_alert($error_msg, 'danger');
            }
            ?>
            
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Revenue & Payments Analytics</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="dashboard.php">Financials</a></li>
                                <li class="breadcrumb-item active">Revenue</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card shadow-sm border-0" style="border-radius: 2rem;">
                        <div class="card-body p-4 text-center">
                            <i class="ri-money-dollar-circle-fill fs-48 text-primary mb-3"></i>
                            <h5 class="text-muted fw-semibold mb-1">Total Life-time Revenue</h5>
                            <h3 class="fw-bold mb-0 text-dark"><?php echo format_currency($totalRevenue); ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card shadow-sm border-0" style="border-radius: 2rem;">
                        <div class="card-body p-4 text-center">
                            <i class="ri-line-chart-fill fs-48 text-success mb-3"></i>
                            <h5 class="text-muted fw-semibold mb-1">Monthly Recurring (MRR)</h5>
                            <h3 class="fw-bold mb-0 text-dark"><?php echo format_currency($revenueMonth); ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card shadow-sm border-0" style="border-radius: 2rem;">
                        <div class="card-body p-4 text-center">
                            <i class="ri-exchange-dollar-line fs-48 text-info mb-3"></i>
                            <h5 class="text-muted fw-semibold mb-1">Total Transactions</h5>
                            <h3 class="fw-bold mb-0 text-dark"><?php echo $totalTransactions; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card shadow-sm border-0" style="border-radius: 2rem;">
                        <div class="card-body p-4 text-center">
                            <i class="ri-hand-coin-fill fs-48 text-warning mb-3"></i>
                            <h5 class="text-muted fw-semibold mb-1">Avg. Transaction Value</h5>
                            <h3 class="fw-bold mb-0 text-dark">
                                <?php echo $totalTransactions > 0 ? format_currency($totalRevenue / $totalTransactions) : '$0.00'; ?>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0" style="border-radius: 2rem;">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-4">
                                <h5 class="card-title mb-0 flex-grow-1 fw-bold">Master Payment History (Global)</h5>
                                <div class="flex-shrink-0">
                                    <button class="btn btn-success rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                                        <i class="ri-add-circle-line align-bottom me-1"></i> Record Manual Payment
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-nowrap align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Transaction ID</th>
                                            <th>User Name</th>
                                            <th>Amount</th>
                                            <th>Currency</th>
                                            <th>Status</th>
                                            <th>Payment Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($payments)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center p-5 text-muted">No global payment records found.</td>
                                        </tr>
                                        <?php endif; ?>
                                        <?php foreach($payments as $p): ?>
                                        <tr>
                                            <td class="fw-bold text-dark">#TXN-<?php echo !empty($p['transaction_id']) ? $p['transaction_id'] : $p['id']; ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-0 fs-14"><?php echo htmlspecialchars($p['name']); ?></h6>
                                                        <small class="text-muted"><?php echo htmlspecialchars($p['email']); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fw-bold text-success"><?php echo format_currency($p['amount']); ?></td>
                                            <td><?php echo $p['currency']; ?></td>
                                            <td>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">Completed</span>
                                            </td>
                                            <td><?php echo format_date($p['payment_date'], 'd M Y, H:i'); ?></td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill align-middle"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li><a class="dropdown-item" href="#"><i class="ri-receipt-line align-bottom me-2 text-muted"></i> View Receipt</a></li>
                                                        <li class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deletePayment(<?php echo $p['id']; ?>)">
                                                            <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete Record
                                                        </a></li>
                                                    </ul>
                                                </div>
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

            <!-- Manual Payment Modal -->
            <div class="modal fade" id="addPaymentModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 1.5rem;">
                        <div class="modal-header p-4 border-0">
                            <h5 class="modal-title fw-bold">Manual Revenue Entry</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="revenue_actions.php" method="POST">
                            <input type="hidden" name="action" value="create">
                            <div class="modal-body p-4 pt-0">
                                <div class="mb-3">
                                    <label class="form-label">Customer ID</label>
                                    <input type="number" name="user_id" class="form-control rounded-pill" placeholder="e.g. 1" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Amount Paid</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light rounded-start-pill border-end-0">$</span>
                                        <input type="number" name="amount" step="0.01" class="form-control border-start-0 rounded-end-pill" placeholder="0.00" required>
                                    </div>
                                </div>
                                <div class="mb-0">
                                    <label class="form-label">Transaction Reference</label>
                                    <input type="text" name="transaction_id" class="form-control rounded-pill" placeholder="e.g. MANUAL-101">
                                </div>
                            </div>
                            <div class="modal-footer p-4 border-0 pt-0">
                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success rounded-pill px-4">Save Transaction</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<form id="delete-payment-form" action="revenue_actions.php" method="POST" style="display:none;">
    <input type="hidden" name="payment_id" id="delete_payment_id">
    <input type="hidden" name="action" value="delete">
</form>

<script>
function deletePayment(id) {
    if(confirm('CRITICAL: Permanent delete this financial record? This cannot be undone.')) {
        document.getElementById('delete_payment_id').value = id;
        document.getElementById('delete-payment-form').submit();
    }
}
</script>

<?php require_once('../includes/footer.php'); ?>
