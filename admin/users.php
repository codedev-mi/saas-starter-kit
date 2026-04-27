<?php
$pageTitle = "User Management";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');

require_once('../includes/functions.php');
redirect_if_not_admin();

// Pagination Logic
$items_per_page = 7;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $items_per_page;

// Count total users for pagination
$totalUsersCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_pages = ceil($totalUsersCount / $items_per_page);

// Fetch paginated users
$stmt = $pdo->prepare("SELECT * FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $items_per_page, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll();

// Stats for headers to match dashboard style
$totalUsers = $totalUsersCount;
$activeUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn();
$newUsersToday = $pdo->query("SELECT COUNT(*) FROM users WHERE created_at >= NOW() - INTERVAL 1 DAY")->fetchColumn();
?>


<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <?php 
            if(isset($_GET['success'])) {
                display_alert($_GET['success'] == 'user_deleted' ? 'User deleted successfully!' : 'Operation successful!');
            }
            if(isset($_GET['error'])) {
                $error_msg = 'An error occurred.';
                if($_GET['error'] == 'demo_mode_disabled') $error_msg = 'This action is disabled in demo mode.';
                if($_GET['error'] == 'cannot_delete_self') $error_msg = 'You cannot delete your own account.';
                display_alert($error_msg, 'danger');
            }
            ?>
            
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">User Management</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboards</a></li>
                                <li class="breadcrumb-item active">Users</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <!-- Total Users -->
                <div class="col-xl-4 col-md-6">
                    <div class="card p-3 shadow-sm" style="border-radius: 2rem; border: none;">
                        <div class="card-body p-1">
                            <p class="text-muted fw-semibold fs-13 mb-1">Total Users</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="fs-22 fw-bold text-dark mb-0"><?php echo $totalUsers; ?></h4>
                                <div class="bg-success-subtle p-2 rounded-circle">
                                    <i class="ri-user-line text-success fs-20"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Users -->
                <div class="col-xl-4 col-md-6">
                    <div class="card p-3 shadow-sm" style="border-radius: 2rem; border: none;">
                        <div class="card-body p-1">
                            <p class="text-muted fw-semibold fs-13 mb-1">Active Users</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="fs-22 fw-bold text-dark mb-0"><?php echo $activeUsers; ?></h4>
                                <div class="bg-primary-subtle p-2 rounded-circle">
                                    <i class="ri-user-follow-line text-primary fs-20"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- New Today -->
                <div class="col-xl-4 col-md-6">
                    <div class="card p-3 shadow-sm" style="border-radius: 2rem; border: none;">
                        <div class="card-body p-1">
                            <p class="text-muted fw-semibold fs-13 mb-1">New Today</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="fs-22 fw-bold text-dark mb-0"><?php echo $newUsersToday; ?></h4>
                                <div class="bg-info-subtle p-2 rounded-circle">
                                    <i class="ri-user-add-line text-info fs-20"></i>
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
                                <h5 class="card-title mb-0 flex-grow-1 fw-bold">All Registered Users</h5>
                                <div class="flex-shrink-0">
                                    <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addUserModal">
                                        <i class="ri-user-add-line align-bottom me-1"></i> Add New User
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-nowrap align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th>Joined At</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($users as $user): ?>
                                        <tr>
                                            <td><?php echo $user['id']; ?></td>
                                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                                            <td><span class="badge <?php echo $user['role'] == 'admin' ? 'bg-danger-subtle text-danger' : 'bg-info-subtle text-info'; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                                            <td><span class="badge <?php echo $user['status'] == 'active' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'; ?>"><?php echo ucfirst($user['status']); ?></span></td>
                                            <td><?php echo date('d M, Y', strtotime($user['created_at'])); ?></td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li><a class="dropdown-item" href="javascript:void(0);" 
                                                            onclick='openEditModal(<?php echo json_encode($user); ?>)'>
                                                            <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit Details
                                                        </a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0);" onclick="toggleUserStatus(<?php echo $user['id']; ?>)">
                                                            <i class="ri-refresh-line align-bottom me-2 text-muted"></i> 
                                                            <?php echo $user['status'] == 'active' ? 'Deactivate' : 'Activate'; ?>
                                                        </a></li>
                                                        <li class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteUser(<?php echo $user['id']; ?>)">
                                                            <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                        </a></li>
                                                    </ul>
                                                </div>

                                                <form id="action-form-<?php echo $user['id']; ?>" action="user_actions.php" method="POST" style="display:none;">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <input type="hidden" name="action" id="action-input-<?php echo $user['id']; ?>">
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

            <!-- Add User Modal -->
            <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 1.5rem;">
                        <div class="modal-header p-4 border-0">
                            <h5 class="modal-title fw-bold" id="exampleModalLabel">Create New User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="user_actions.php" method="POST">
                            <input type="hidden" name="action" value="create">
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name" class="form-control rounded-pill" placeholder="Enter full name" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control rounded-pill" placeholder="Enter email" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control rounded-pill" placeholder="Enter password" required>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Role</label>
                                            <select name="role" class="form-select rounded-pill">
                                                <option value="user">User</option>
                                                <option value="admin">Admin</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select rounded-pill">
                                                <option value="active">Active</option>
                                                <option value="inactive">Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer p-4 border-0 pt-0">
                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary rounded-pill px-4">Create User</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit User Modal -->
            <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 1.5rem;">
                        <div class="modal-header p-4 border-0">
                            <h5 class="modal-title fw-bold">Update User Profile</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="user_actions.php" method="POST">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="user_id" id="edit_user_id">
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name" id="edit_name" class="form-control rounded-pill" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" id="edit_email" class="form-control rounded-pill" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">New Password (Leave blank to keep current)</label>
                                    <input type="password" name="password" class="form-control rounded-pill" placeholder="Optional">
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Role</label>
                                            <select name="role" id="edit_role" class="form-select rounded-pill">
                                                <option value="user">User</option>
                                                <option value="admin">Admin</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <select name="status" id="edit_status" class="form-select rounded-pill">
                                                <option value="active">Active</option>
                                                <option value="inactive">Inactive</option>
                                            </select>
                                        </div>
                                    </div>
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

<script>
function deleteUser(id) {
    if(confirm('Are you sure you want to delete this user?')) {
        document.getElementById('action-input-' + id).value = 'delete';
        document.getElementById('action-form-' + id).submit();
    }
}

function toggleUserStatus(id) {
    if(confirm('Change user status?')) {
        document.getElementById('action-input-' + id).value = 'toggle_status';
        document.getElementById('action-form-' + id).submit();
    }
}

function openEditModal(user) {
    document.getElementById('edit_user_id').value = user.id;
    document.getElementById('edit_name').value = user.name;
    document.getElementById('edit_email').value = user.email;
    document.getElementById('edit_role').value = user.role;
    document.getElementById('edit_status').value = user.status;
    
    var myModal = new bootstrap.Modal(document.getElementById('editUserModal'));
    myModal.show();
}
</script>

<?php require_once('../includes/footer.php'); ?>

