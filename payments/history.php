<?php
$pageTitle = "Billing & Invoices";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');
require_once('../includes/functions.php');

$query = "SELECT p.*, u.name FROM payments p JOIN users u ON p.user_id = u.id";
if ($_SESSION['role'] !== 'admin') {
    $query .= " WHERE p.user_id = " . (int)$user_id;
}
$query .= " ORDER BY p.payment_date DESC";

$stmt = $pdo->query($query);
$payments = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            
            <div class="row mb-4 align-items-center">
                <div class="col-sm-8">
                    <h3 class="fw-bold mb-0 text-dark fs-24" style="font-weight: 800;">Billing & Invoices</h3>
                    <p class="text-muted mb-0">View all your past transactions and download receipts.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table table-nowrap align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Invoice ID</th>
                                            <?php if($_SESSION['role'] === 'admin'): ?>
                                            <th>Customer</th>
                                            <?php endif; ?>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($payments)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No payment records found.</td>
                                        </tr>
                                        <?php endif; ?>
                                        <?php foreach($payments as $payment): ?>
                                        <tr>
                                            <td class="fw-medium text-dark">#INV-<?php echo htmlspecialchars($payment['transaction_id'] ?: $payment['id']); ?></td>
                                            <?php if($_SESSION['role'] === 'admin'): ?>
                                            <td><?php echo htmlspecialchars($payment['name']); ?></td>
                                            <?php endif; ?>
                                            <td class="fw-bold"><?php echo format_currency($payment['amount']); ?></td>
                                            <td><span class="badge bg-success-subtle text-success rounded-pill px-3"><?php echo ucfirst($payment['payment_status']); ?></span></td>
                                            <td class="text-muted"><?php echo date('d M, Y', strtotime($payment['payment_date'])); ?></td>
                                            <td class="text-end">
                                                <a href="#" class="btn btn-soft-primary btn-sm rounded-pill"><i class="ri-download-line me-1"></i> Receipt</a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

<?php require_once('../includes/footer.php'); ?>
