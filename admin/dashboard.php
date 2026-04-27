<?php
$pageTitle = "Admin Dashboard";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');

require_once('../includes/functions.php');

// Standardized Redirect if not admin
redirect_if_not_admin();

// Fetch some stats
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
$totalUsers = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM subscriptions WHERE status = 'active'");
$activeSubscriptions = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT SUM(amount) FROM payments");
$totalRevenue = $stmt->fetchColumn() ?: 0;

// Fetch data for Charts (Last 7 days registrations & revenue)
$chartData = [];
$revenueChartData = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));

    // User registrations
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE DATE(created_at) = ? AND role = 'user'");
    $stmt->execute([$date]);
    $count = $stmt->fetchColumn();
    $chartData[] = ['date' => date('D', strtotime($date)), 'count' => $count];

    // Revenue
    $stmt = $pdo->prepare("SELECT SUM(amount) FROM payments WHERE DATE(payment_date) = ?");
    $stmt->execute([$date]);
    $rev = $stmt->fetchColumn() ?: 0;
    $revenueChartData[] = $rev;
}

$chartLabels = json_encode(array_column($chartData, 'date'));
$chartCounts = json_encode(array_column($chartData, 'count'));
$revCounts = json_encode($revenueChartData);

// Handle Test Notification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_notif'])) {
    $notifTitle = $_POST['title'];
    $notifMsg = $_POST['message'];

    // Send to all regular users
    $stmt = $pdo->query("SELECT id FROM users WHERE role = 'user'");
    $users = $stmt->fetchAll();

    $insertStmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)");
    foreach ($users as $user) {
        $insertStmt->execute([$user['id'], $notifTitle, $notifMsg]);
    }
    $notif_success = "Notification sent to " . count($users) . " users!";
}
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Admin Dashboard</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboards</a></li>
                                <li class="breadcrumb-item active">Admin</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <!-- Total Users -->
                <div class="col-xl-4 col-md-6">
                    <div class="card p-3">
                        <div class="card-body p-1">
                            <p class="text-muted fw-semibold fs-13 mb-1">Member Ecosystem</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="fs-22 fw-bold text-dark mb-1"><span class="counter-value"
                                            data-target="<?php echo $totalUsers; ?>"><?php echo $totalUsers; ?></span>
                                    </h4>
                                    <a href="users.php"
                                        class="mb-0 fs-11 text-success fw-semibold text-decoration-none">Manage Users <i
                                            class="ri-arrow-right-line align-middle"></i></a>
                                </div>
                                <div class="d-flex align-items-end" style="height: 40px; gap: 4px;">
                                    <div style="width: 6px; height: 15px; background: #3cb089; border-radius: 2px;">
                                    </div>
                                    <div style="width: 6px; height: 35px; background: #3cb089; border-radius: 2px;">
                                    </div>
                                    <div style="width: 6px; height: 25px; background: #cce7dd; border-radius: 2px;">
                                    </div>
                                    <div style="width: 6px; height: 20px; background: #3cb089; border-radius: 2px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Subscriptions -->
                <div class="col-xl-4 col-md-6">
                    <div class="card p-3">
                        <div class="card-body p-1">
                            <p class="text-muted fw-semibold fs-13 mb-1">Active Entitlements</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="fs-22 fw-bold text-dark mb-1"><span class="counter-value"
                                            data-target="<?php echo $activeSubscriptions; ?>"><?php echo $activeSubscriptions; ?></span>
                                    </h4>
                                    <a href="subscriptions.php"
                                        class="mb-0 fs-11 text-success fw-semibold text-decoration-none">View All <i
                                            class="ri-arrow-right-line align-middle"></i></a>
                                </div>
                                <div class="d-flex align-items-end" style="height: 40px; gap: 4px;">
                                    <div style="width: 6px; height: 25px; background: #3cb089; border-radius: 2px;">
                                    </div>
                                    <div style="width: 6px; height: 35px; background: #3cb089; border-radius: 2px;">
                                    </div>
                                    <div style="width: 6px; height: 15px; background: #cce7dd; border-radius: 2px;">
                                    </div>
                                    <div style="width: 6px; height: 20px; background: #3cb089; border-radius: 2px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Revenue -->
                <div class="col-xl-4 col-md-6">
                    <div class="card p-3">
                        <div class="card-body p-1">
                            <p class="text-muted fw-semibold fs-13 mb-1">Gross Cumulative Revenue</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="fs-22 fw-bold text-dark mb-1">
                                        $<?php echo number_format($totalRevenue, 2); ?></h4>
                                    <a href="revenue.php"
                                        class="mb-0 fs-11 text-success fw-semibold text-decoration-none">View All <i
                                            class="ri-arrow-right-line align-middle"></i></a>
                                </div>
                                <div class="d-flex align-items-end" style="height: 40px; gap: 4px;">
                                    <div style="width: 6px; height: 15px; background: #3cb089; border-radius: 2px;">
                                    </div>
                                    <div style="width: 6px; height: 40px; background: #cce7dd; border-radius: 2px;">
                                    </div>
                                    <div style="width: 6px; height: 25px; background: #3cb089; border-radius: 2px;">
                                    </div>
                                    <div style="width: 6px; height: 30px; background: #3cb089; border-radius: 2px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-6">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-header border-0 align-items-center d-flex bg-transparent p-4 pb-0">
                            <h4 class="card-title mb-0 flex-grow-1 fw-bold">Ecosystem Growth (7-Day Trend)</h4>
                        </div>
                        <div class="card-body p-0 pb-2">
                            <div class="w-100" style="height: 300px; padding: 20px;">
                                <canvas id="userTrendChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-header border-0 align-items-center d-flex bg-transparent p-4 pb-0">
                            <h4 class="card-title mb-0 flex-grow-1 fw-bold">Monetary Inflow (7-Day Insight)</h4>
                        </div>
                        <div class="card-body p-0 pb-2">
                            <div class="w-100" style="height: 300px; padding: 20px;">
                                <canvas id="revenueTrendChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Activity Feed -->
                <div class="col-xl-4">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Activity Feed</h4>
                        </div><!-- end card header -->

                        <div class="card-body">
                            <div class="acitivity-timeline acitivity-main">
                                <?php
                                $actStmt = $pdo->prepare("
                                    SELECT al.*, u.name 
                                    FROM activity_logs al 
                                    JOIN users u ON al.user_id = u.id 
                                    WHERE al.action = 'login'
                                    ORDER BY al.created_at DESC 
                                    LIMIT 2
                                ");
                                $actStmt->execute();
                                $recentActivities = $actStmt->fetchAll();

                                if (empty($recentActivities)):
                                    ?>
                                    <div class="text-center py-3">
                                        <p class="text-muted">No recent activity.</p>
                                    </div>
                                <?php else:
                                    foreach ($recentActivities as $act):
                                        $icon = 'ri-notification-3-line';
                                        $bg = 'bg-info-subtle text-info';
                                        if (strpos($act['action'], 'login') !== false) {
                                            $icon = 'ri-user-follow-line';
                                            $bg = 'bg-success-subtle text-success';
                                        }
                                        if (strpos($act['action'], 'delete') !== false) {
                                            $icon = 'ri-delete-bin-line';
                                            $bg = 'bg-danger-subtle text-danger';
                                        }
                                        if (strpos($act['action'], 'password') !== false) {
                                            $icon = 'ri-lock-2-line';
                                            $bg = 'bg-warning-subtle text-warning';
                                        }
                                        ?>
                                        <div class="acitivity-item d-flex mb-3">
                                            <div class="flex-shrink-0">
                                                <div class="avatar-xs acitivity-avatar">
                                                    <div class="avatar-title rounded-circle <?php echo $bg; ?>">
                                                        <i class="<?php echo $icon; ?>"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1"><?php echo ucwords(str_replace('_', ' ', $act['action'])); ?>
                                                </h6>
                                                <p class="text-muted mb-1"><?php echo htmlspecialchars($act['name']); ?>:
                                                    <?php echo htmlspecialchars($act['details']); ?>
                                                </p>
                                                <small
                                                    class="mb-0 text-muted"><?php echo date('H:i', strtotime($act['created_at'])); ?></small>
                                            </div>
                                        </div>
                                    <?php endforeach; endif; ?>
                            </div>
                            <div class="text-center mt-3">
                                <a href="activity_logs.php" class="btn btn-soft-primary btn-sm">View Full Logs</a>
                            </div>
                        </div>
                    </div><!-- end card -->
                </div><!-- end col -->

                <div class="col-xl-8">
                    <div class="card h-100 shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-header border-0 align-items-center d-flex bg-transparent p-4 pb-0">
                            <h4 class="card-title mb-0 flex-grow-1 fw-bold">Send Mass Notification</h4>
                        </div>
                        <div class="card-body p-4">
                            <?php if (isset($notif_success)): ?>
                                <div class="alert alert-success border-0 bg-success-subtle text-success rounded-3 mb-4">
                                    <i class="ri-checkbox-circle-line me-2"></i> <?php echo $notif_success; ?>
                                </div>
                            <?php endif; ?>
                            <form action="dashboard.php" method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Subject Title</label>
                                    <input type="text" name="title" class="form-control rounded-pill"
                                        placeholder="e.g. System Maintenance Update" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Message Content</label>
                                    <textarea name="message" class="form-control" rows="4"
                                        style="border-radius: 1.2rem;" placeholder="Write your message here..."
                                        required></textarea>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-4">
                                    <a href="notifications.php" class="text-primary fw-semibold text-decoration-none"><i
                                            class="ri-history-line align-middle me-1"></i> View Sent History</a>
                                    <button type="submit" name="send_notif" class="btn btn-primary rounded-pill px-4">
                                        <i class="ri-send-plane-2-line align-bottom me-1"></i> Launch Broadcast
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Recent Users</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive table-card">
                            <table class="table table-borderless table-centered align-middle table-nowrap mb-0">
                                <thead class="text-muted table-light">
                                    <tr>
                                        <th scope="col">User</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Joined Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $stmt = $pdo->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC LIMIT 5");
                                    while ($row = $stmt->fetch()):
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0 me-2">
                                                        <img src="<?php echo BASE_URL; ?>assets/images/users/avatar-3.jpg"
                                                            alt="" class="avatar-xs rounded-circle" />
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <?php echo htmlspecialchars($row['name']); ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td>
                                                <span
                                                    class="badge bg-success-subtle text-success"><?php echo ucfirst($row['status']); ?></span>
                                            </td>
                                            <td><?php echo date('d M, Y', strtotime($row['created_at'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    </div> <!-- end card -->
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div> <!-- end container-fluid -->
    </div> <!-- end page-content -->
</div> <!-- end main-content -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('userTrendChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: <?php echo $chartLabels; ?>,
                    datasets: [{
                        label: 'Member Activation',
                        data: <?php echo $chartCounts; ?>,
                        borderWidth: 3,
                        borderColor: '#3cb089',
                        backgroundColor: 'rgba(60, 176, 137, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        }

        const ctxRev = document.getElementById('revenueTrendChart');
        if (ctxRev) {
            new Chart(ctxRev, {
                type: 'bar',
                data: {
                    labels: <?php echo $chartLabels; ?>,
                    datasets: [{
                        label: 'Validated Inflow ($)',
                        data: <?php echo $revCounts; ?>,
                        backgroundColor: '#4b38b3',
                        borderRadius: 5,
                        barThickness: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) { return '$' + value; }
                            }
                        }
                    }
                }
            });
        }
    });
</script>

<?php require_once('../includes/footer.php'); ?>