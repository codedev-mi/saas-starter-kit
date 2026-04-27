<?php
$pageTitle = "Subscription Management";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');
require_once('../includes/functions.php');

redirect_if_not_admin();

// Fetch metrics for cards
$totalSubsCount = $pdo->query("SELECT COUNT(*) FROM subscriptions")->fetchColumn();
$activeSubs = $pdo->query("SELECT COUNT(*) FROM subscriptions WHERE status = 'active'")->fetchColumn();
$expiringSoon = $pdo->query("SELECT COUNT(*) FROM subscriptions WHERE status = 'active' AND expires_at <= NOW() + INTERVAL 7 DAY")->fetchColumn();

// Pagination Logic
$items_per_page = 7;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $items_per_page;
$total_pages = ceil($totalSubsCount / $items_per_page);

// Fetch paginated subscriptions with user and plan details
$stmt = $pdo->prepare("
    SELECT s.*, u.name, u.email, p.name as plan_name, p.price, p.billing_cycle 
    FROM subscriptions s 
    JOIN users u ON s.user_id = u.id 
    JOIN plans p ON s.plan_id = p.id 
    ORDER BY s.start_date DESC
    LIMIT ? OFFSET ?
");
$stmt->bindValue(1, $items_per_page, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$subscriptions = $stmt->fetchAll();

$totalSubs = $totalSubsCount;
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <?php 
            if(isset($_GET['success'])) {
                display_alert('Operation successful!');
            }
            if(isset($_GET['error'])) {
                $error_msg = 'An error occurred.';
                if($_GET['error'] == 'demo_mode_disabled') $error_msg = 'This action is disabled in demo mode.';
                display_alert($error_msg, 'danger');
            }
            ?>
            
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Subscriptions Management</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboards</a></li>
                                <li class="breadcrumb-item active">Subscriptions</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <!-- Total Subscriptions -->
                <div class="col-xl-4 col-md-6">
                    <div class="card p-3 shadow-sm" style="border-radius: 2rem; border: none;">
                        <div class="card-body p-1">
                            <p class="text-muted fw-semibold fs-13 mb-1">Total Subscriptions</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="fs-22 fw-bold text-dark mb-0"><?php echo $totalSubs; ?></h4>
                                <div class="bg-primary-subtle p-2 rounded-circle">
                                    <i class="ri-vip-crown-line text-primary fs-20"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active -->
                <div class="col-xl-4 col-md-6">
                    <div class="card p-3 shadow-sm" style="border-radius: 2rem; border: none;">
                        <div class="card-body p-1">
                            <p class="text-muted fw-semibold fs-13 mb-1">Active Now</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="fs-22 fw-bold text-dark mb-0"><?php echo $activeSubs; ?></h4>
                                <div class="bg-success-subtle p-2 rounded-circle">
                                    <i class="ri-checkbox-circle-line text-success fs-20"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Expiring Soon -->
                <div class="col-xl-4 col-md-6">
                    <div class="card p-3 shadow-sm" style="border-radius: 2rem; border: none;">
                        <div class="card-body p-1">
                            <p class="text-muted fw-semibold fs-13 mb-1">Expiring (7 days)</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="fs-22 fw-bold text-dark mb-0"><?php echo $expiringSoon; ?></h4>
                                <div class="bg-warning-subtle p-2 rounded-circle">
                                    <i class="ri-time-line text-warning fs-20"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0" style="border-radius: 2rem;">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-4">
                                <h5 class="card-title mb-0 flex-grow-1 fw-bold">Recent Subscriptions</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-nowrap align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Customer</th>
                                            <th>Plan</th>
                                            <th>Status</th>
                                            <th>Start Date</th>
                                            <th>Renewal Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($subscriptions)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center p-4">
                                                <div class="py-4">
                                                    <i class="ri-information-line fs-32 text-muted"></i>
                                                    <p class="mt-2 text-muted">No subscriptions found.</p>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                        <?php foreach($subscriptions as $sub): ?>
                                        <tr>
                                            <td>#SUB-<?php echo $sub['id']; ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-0 fs-14"><?php echo htmlspecialchars($sub['name']); ?></h6>
                                                        <small class="text-muted"><?php echo htmlspecialchars($sub['email']); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3"><?php echo $sub['plan_name']; ?></span>
                                                <div class="text-muted fs-11 mt-1"><?php echo format_currency($sub['price']); ?> / <?php echo $sub['billing_cycle']; ?></div>
                                            </td>
                                            <td>
                                                <?php if($sub['status'] === 'active'): ?>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2">Active</span>
                                                <?php elseif($sub['status'] === 'expired'): ?>
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2">Expired</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2">Cancelled</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo format_date($sub['start_date']); ?></td>
                                            <td><?php echo $sub['expires_at'] ? format_date($sub['expires_at']) : 'Never'; ?></td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill align-middle"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li><a class="dropdown-item" href="javascript:void(0);" onclick='openEditDateModal(<?php echo $sub['id']; ?>, "<?php echo $sub['expires_at']; ?>")'>
                                                            <i class="ri-calendar-event-fill align-bottom me-2 text-muted"></i> Change Date
                                                        </a></li>
                                                        <?php if($sub['status'] === 'active'): ?>
                                                            <li><a class="dropdown-item" href="javascript:void(0);" onclick="performAction(<?php echo $sub['id']; ?>, 'cancel')">
                                                                <i class="ri-close-circle-fill align-bottom me-2 text-warning"></i> Cancel
                                                            </a></li>
                                                            <li><a class="dropdown-item" href="javascript:void(0);" onclick="performAction(<?php echo $sub['id']; ?>, 'expire')">
                                                                <i class="ri-error-warning-fill align-bottom me-2 text-danger"></i> Force Expire
                                                            </a></li>
                                                        <?php endif; ?>
                                                        <li class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="javascript:void(0);" onclick="performAction(<?php echo $sub['id']; ?>, 'delete')">
                                                            <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete Record
                                                        </a></li>
                                                    </ul>
                                                </div>
                                                <form id="sub-form-<?php echo $sub['id']; ?>" action="subscription_actions.php" method="POST" style="display:none;">
                                                    <input type="hidden" name="subscription_id" value="<?php echo $sub['id']; ?>">
                                                    <input type="hidden" name="action" id="sub-action-<?php echo $sub['id']; ?>">
                                                </form>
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

            <!-- Change Date Modal -->
            <div class="modal fade" id="editDateModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 1.5rem;">
                        <div class="modal-header p-4 border-0">
                            <h5 class="modal-title fw-bold">Modify Subscription Expiry</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="subscription_actions.php" method="POST">
                            <input type="hidden" name="action" value="update_date">
                            <input type="hidden" name="subscription_id" id="edit_sub_id">
                            <div class="modal-body p-4 pt-0">
                                <label class="form-label">New Renewal/End Date</label>
                                <input type="date" name="expires_at" id="edit_expires_at" class="form-control rounded-pill" required>
                                <p class="text-muted fs-12 mt-2">Changing this will update when the user is next billed or when their access expires.</p>
                            </div>
                            <div class="modal-footer p-4 border-0 pt-0">
                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary rounded-pill px-4">Save New Date</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
function performAction(id, action) {
    let msg = 'Are you sure you want to perform this action?';
    if(action === 'delete') msg = 'CRITICAL: Are you sure you want to delete this subscription record? This cannot be undone.';
    
    if(confirm(msg)) {
        document.getElementById('sub-action-' + id).value = action;
        document.getElementById('sub-form-' + id).submit();
    }
}

function openEditDateModal(id, current_date) {
    document.getElementById('edit_sub_id').value = id;
    if(current_date) {
        document.getElementById('edit_expires_at').value = current_date.substring(0, 10);
    }
    var myModal = new bootstrap.Modal(document.getElementById('editDateModal'));
    myModal.show();
}
</script>

<?php require_once('../includes/footer.php'); ?>
