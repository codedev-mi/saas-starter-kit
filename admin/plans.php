<?php
$pageTitle = "Plan Management";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');
require_once('../includes/functions.php');

redirect_if_not_admin();

// Fetch all plans
$stmt = $pdo->query("SELECT * FROM plans ORDER BY price ASC");
$plans = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <?php 
            if(isset($_GET['success'])) {
                display_alert($_GET['success'] == 'plan_deleted' ? 'Plan deleted successfully!' : 'Operation successful!');
            }
            if(isset($_GET['error'])) {
                $error_msg = 'An error occurred.';
                if($_GET['error'] == 'demo_mode_disabled') $error_msg = 'This action is disabled in demo mode.';
                display_alert($error_msg, 'danger');
            }
            ?>
            
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">SaaS Subscription Plans</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="dashboard.php">System</a></li>
                                <li class="breadcrumb-item active">Plans</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0" style="border-radius: 2rem;">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-4">
                                <h5 class="card-title mb-0 flex-grow-1 fw-bold">Active Pricing plans</h5>
                                <div class="flex-shrink-0">
                                    <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addPlanModal">
                                        <i class="ri-add-line align-bottom me-1"></i> Create New Plan
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle table-nowrap mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Plan Name</th>
                                            <th>Price</th>
                                            <th>Billing Cycle</th>
                                            <th>Features (JSON)</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($plans)): ?>
                                            <tr><td colspan="6" class="text-center p-4">No plans configured.</td></tr>
                                        <?php endif; ?>
                                        <?php foreach($plans as $plan): ?>
                                            <tr>
                                                <td>#PLN-<?php echo $plan['id']; ?></td>
                                                <td class="fw-bold text-dark"><?php echo htmlspecialchars($plan['name']); ?></td>
                                                <td><span class="text-success fw-bold"><?php echo format_currency($plan['price']); ?></span></td>
                                                <td class="text-uppercase"><?php echo $plan['billing_cycle']; ?></td>
                                                <td><code class="text-muted"><?php echo substr($plan['features'] ?? '[]', 0, 50); ?>...</code></td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="ri-more-fill"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li><a class="dropdown-item" href="javascript:void(0);" onclick='openEditPlanModal(<?php echo json_encode($plan); ?>)'>
                                                                <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                            </a></li>
                                                            <li class="dropdown-divider"></li>
                                                            <li><a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deletePlan(<?php echo $plan['id']; ?>)">
                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                            </a></li>
                                                        </ul>
                                                    </div>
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

            <!-- Add Plan Modal -->
            <div class="modal fade" id="addPlanModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 1.5rem;">
                        <div class="modal-header p-4 border-0">
                            <h5 class="modal-title fw-bold">New Subscription Plan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="plan_actions.php" method="POST">
                            <input type="hidden" name="action" value="create">
                            <div class="modal-body p-4 pt-0">
                                <div class="mb-3">
                                    <label class="form-label">Plan Name</label>
                                    <input type="text" name="name" class="form-control rounded-pill" placeholder="e.g. Professional" required>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Price</label>
                                            <input type="number" step="0.01" name="price" class="form-control rounded-pill" placeholder="29.99" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Billing Cycle</label>
                                            <select name="billing_cycle" class="form-select rounded-pill">
                                                <option value="month">Monthly</option>
                                                <option value="year">Yearly</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-0">
                                    <label class="form-label">Features (Comma Separated)</label>
                                    <textarea name="features" class="form-control" rows="3" placeholder="Feature 1, Feature 2, Feature 3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer p-4 border-0 pt-0">
                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary rounded-pill px-4">Create Plan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Plan Modal -->
            <div class="modal fade" id="editPlanModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 1.5rem;">
                        <div class="modal-header p-4 border-0">
                            <h5 class="modal-title fw-bold">Update Pricing Plan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="plan_actions.php" method="POST">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="plan_id" id="edit_plan_id">
                            <div class="modal-body p-4 pt-0">
                                <div class="mb-3">
                                    <label class="form-label">Plan Name</label>
                                    <input type="text" name="name" id="edit_plan_name" class="form-control rounded-pill" required>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Price</label>
                                            <input type="number" step="0.01" name="price" id="edit_plan_price" class="form-control rounded-pill" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Billing Cycle</label>
                                            <select name="billing_cycle" id="edit_plan_billing_cycle" class="form-select rounded-pill">
                                                <option value="month">Monthly</option>
                                                <option value="year">Yearly</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-0">
                                    <label class="form-label">Features (Comma Separated)</label>
                                    <textarea name="features" id="edit_plan_features" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer p-4 border-0 pt-0">
                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success rounded-pill px-4">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<form id="delete-plan-form" action="plan_actions.php" method="POST" style="display:none;">
    <input type="hidden" name="plan_id" id="delete_plan_id">
    <input type="hidden" name="action" value="delete">
</form>

<script>
function deletePlan(id) {
    if(confirm('CRITICAL: Permanent delete this plan? This may affect existing subscriptions.')) {
        document.getElementById('delete_plan_id').value = id;
        document.getElementById('delete-plan-form').submit();
    }
}

function openEditPlanModal(plan) {
    document.getElementById('edit_plan_id').value = plan.id;
    document.getElementById('edit_plan_name').value = plan.name;
    document.getElementById('edit_plan_price').value = plan.price;
    document.getElementById('edit_plan_billing_cycle').value = plan.billing_cycle;
    
    // Attempt to parse features if it's JSON, or just show as is
    try {
        let features = JSON.parse(plan.features);
        document.getElementById('edit_plan_features').value = features.join(', ');
    } catch(e) {
        document.getElementById('edit_plan_features').value = plan.features;
    }
    
    var myModal = new bootstrap.Modal(document.getElementById('editPlanModal'));
    myModal.show();
}
</script>

<?php require_once('../includes/footer.php'); ?>
