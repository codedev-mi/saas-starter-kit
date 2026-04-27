<?php
$pageTitle = "Notifications Center";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');
require_once('../includes/functions.php');

redirect_if_not_logged_in();

// Mark all as read if requested
if (isset($_GET['mark_all_read'])) {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $stmt->execute([$user_id]);
    header("Location: notifications.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 50");
$stmt->execute([$user_id]);
$notifs = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Notifications Center</h4>
                        <div class="page-title-right">
                            <a href="?mark_all_read=1" class="btn btn-soft-primary">Mark All as Read</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <?php if (empty($notifs)): ?>
                        <div class="card">
                            <div class="card-body p-5 text-center">
                                <i class="ri-notification-off-line fs-24 text-muted"></i>
                                <h5 class="mt-3">No notifications found</h5>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach($notifs as $notif): ?>
                            <div class="card mb-2 <?php echo $notif['is_read'] ? 'bg-light opacity-75' : 'bg-primary-subtle border-primary-subtle'; ?>">
                                <div class="card-body d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="avatar-sm">
                                            <div class="avatar-title rounded-circle bg-primary text-white fs-18">
                                                <i class="ri-notification-3-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($notif['title']); ?></h6>
                                        <p class="text-muted mb-0"><?php echo htmlspecialchars($notif['message']); ?></p>
                                    </div>
                                    <div class="flex-shrink-0 ms-3 text-end">
                                        <p class="mb-0 text-muted fs-12"><?php echo date('d M, H:i', strtotime($notif['created_at'])); ?></p>
                                        <?php if(!$notif['is_read']): ?>
                                            <span class="badge bg-danger rounded-pill">New</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('../includes/footer.php'); ?>
