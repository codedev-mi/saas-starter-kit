<?php
$pageTitle = "System Notifications";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');
require_once('../includes/functions.php');

redirect_if_not_admin();

$success_msg = '';
$error_msg = '';

// Handle Send Notification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_notif'])) {
    $notifTitle = $_POST['title'];
    $notifMsg = $_POST['message'];
    
    try {
        // Send to all regular users
        $stmt = $pdo->query("SELECT id FROM users WHERE role = 'user'");
        $users = $stmt->fetchAll();
        
        $insertStmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)");
        foreach ($users as $user) {
            $insertStmt->execute([$user['id'], $notifTitle, $notifMsg]);
        }
        
        log_activity($pdo, $_SESSION['user_id'], 'mass_notification', "Sent notification: $notifTitle to " . count($users) . " users");
        $success_msg = "Successfully sent notification to " . count($users) . " users!";
    } catch (PDOException $e) {
        $error_msg = "Error sending notifications: " . $e->getMessage();
    }
}

// Handle Delete Notification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = ?");
    $stmt->execute([$delete_id]);
    log_activity($pdo, $_SESSION['user_id'], 'delete_notification', "Deleted notification ID: $delete_id");
    $success_msg = "Notification deleted successfully.";
}

// Pagination Logic
$items_per_page = 7;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $items_per_page;

$countStmt = $pdo->query("SELECT COUNT(*) FROM notifications");
$total_records = $countStmt->fetchColumn();
$total_pages = ceil($total_records / $items_per_page);

// Fetch recent notifications sent
$stmt = $pdo->prepare("
    SELECT n.*, u.name 
    FROM notifications n 
    JOIN users u ON n.user_id = u.id 
    ORDER BY n.created_at DESC 
    LIMIT ? OFFSET ?
");
$stmt->bindValue(1, $items_per_page, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$notifications = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Announcements & Notifications</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="dashboard.php">Communications</a></li>
                                <li class="breadcrumb-item active">Notifications</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-xl-4">
                    <div class="card shadow-sm border-0" style="border-radius: 2rem;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Broadcast New Message</h5>
                            <p class="text-muted mb-4 fs-13">Send a real-time notification to all registered users on the platform.</p>
                            
                            <?php if($success_msg): ?>
                                <div class="alert alert-success alert-border-left shadow fade show" role="alert">
                                    <i class="ri-check-double-line me-3 align-middle"></i> <?php echo $success_msg; ?>
                                </div>
                            <?php endif; ?>

                            <?php if($error_msg): ?>
                                <div class="alert alert-danger alert-border-left shadow fade show" role="alert">
                                    <i class="ri-error-warning-line me-3 align-middle"></i> <?php echo $error_msg; ?>
                                </div>
                            <?php endif; ?>

                            <form action="notifications.php" method="POST">
                                <div class="mb-3">
                                    <label class="form-label text-dark fw-bold">Subject / Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="e.g. Schedule Maintenance Notice" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-dark fw-bold">Message Content</label>
                                    <textarea name="message" class="form-control" rows="5" placeholder="Type your announcement here..." required></textarea>
                                </div>
                                <div class="d-grid mt-4">
                                    <button type="submit" name="send_notif" class="btn btn-primary btn-lg shadow">
                                        <i class="ri-send-plane-2-fill me-1"></i> Broadcast Now
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-xl-8">
                    <div class="card shadow-sm border-0" style="border-radius: 2rem;">
                        <div class="card-body">
                            <h5 class="fw-bold mb-4">Notification Dispatch History</h5>
                            <div class="table-responsive">
                                <table class="table table-nowrap align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Recipient</th>
                                            <th>Title</th>
                                            <th>Message</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($notifications)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center p-5">
                                                <i class="ri-notification-off-line fs-48 text-muted"></i>
                                                <p class="mt-2 text-muted">No notifications sent yet.</p>
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                        <?php foreach($notifications as $n): ?>
                                        <tr>
                                            <td class="fw-bold text-dark"><?php echo htmlspecialchars($n['name']); ?></td>
                                            <td><span class="text-primary fw-semibold"><?php echo htmlspecialchars($n['title']); ?></span></td>
                                            <td>
                                                <span class="text-truncate d-inline-block" style="max-width: 250px;">
                                                    <?php echo htmlspecialchars($n['message']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d M, H:i', strtotime($n['created_at'])); ?></td>
                                            <td><span class="badge bg-success-subtle text-success border border-success-subtle">delivered</span></td>
                                            <td>
                                                <button class="btn btn-soft-danger btn-sm rounded-pill" onclick="deleteNotification(<?php echo $n['id']; ?>)">
                                                    <i class="ri-delete-bin-fill"></i>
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

<form id="delete-notif-form" method="POST" style="display:none;">
    <input type="hidden" name="delete_id" id="delete_id">
</form>

<script>
function deleteNotification(id) {
    if(confirm('Delete this notification record?')) {
        document.getElementById('delete_id').value = id;
        document.getElementById('delete-notif-form').submit();
    }
}
</script>

<?php require_once('../includes/footer.php'); ?>
