<?php
$pageTitle = "Advanced Analytics";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');
require_once('../includes/functions.php');

redirect_if_not_admin();

// Fetch 30-day stats for comprehensive analytics
$registrationData = [];
$revenueData = [];
$labels = [];

for ($i = 29; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('M d', strtotime($date));
    
    // New Registrations
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE DATE(created_at) = ? AND role = 'user'");
    $stmt->execute([$date]);
    $registrationData[] = $stmt->fetchColumn();

    // Daily Revenue
    $stmt = $pdo->prepare("SELECT SUM(amount) FROM payments WHERE DATE(payment_date) = ? AND payment_status = 'completed'");
    $stmt->execute([$date]);
    $revenueData[] = (float)($stmt->fetchColumn() ?: 0);
}

// Subscription Distribution (Pie Chart)
$stmt = $pdo->query("
    SELECT p.name, COUNT(s.id) as count 
    FROM plans p 
    LEFT JOIN subscriptions s ON p.id = s.plan_id AND s.status = 'active'
    GROUP BY p.id
");
$subDistribution = $stmt->fetchAll();
$subLabels = json_encode(array_column($subDistribution, 'name'));
$subCounts = json_encode(array_column($subDistribution, 'count'));

// Summary Stats
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$activeSubs = $pdo->query("SELECT COUNT(*) FROM subscriptions WHERE status = 'active'")->fetchColumn();
$monthlyRevenue = $pdo->query("SELECT SUM(amount) FROM payments WHERE payment_date >= NOW() - INTERVAL 30 DAY AND payment_status = 'completed'")->fetchColumn() ?: 0;
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">System Analytics</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active">Analytics</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Key Metrics -->
            <div class="row">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-body p-4 text-center">
                            <div class="avatar-md mx-auto mb-3">
                                <span class="avatar-title bg-primary-subtle text-primary rounded-circle fs-24">
                                    <i class="ri-user-heart-line"></i>
                                </span>
                            </div>
                            <h5 class="text-muted fw-semibold">Total Users</h5>
                            <h2 class="fw-bold mb-0"><?php echo number_format($totalUsers); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-body p-4 text-center">
                            <div class="avatar-md mx-auto mb-3">
                                <span class="avatar-title bg-success-subtle text-success rounded-circle fs-24">
                                    <i class="ri-copper-diamond-line"></i>
                                </span>
                            </div>
                            <h5 class="text-muted fw-semibold">Active Subscriptions</h5>
                            <h2 class="fw-bold mb-0"><?php echo number_format($activeSubs); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-body p-4 text-center">
                            <div class="avatar-md mx-auto mb-3">
                                <span class="avatar-title bg-info-subtle text-info rounded-circle fs-24">
                                    <i class="ri-refund-2-line"></i>
                                </span>
                            </div>
                            <h5 class="text-muted fw-semibold">30-Day Revenue</h5>
                            <h2 class="fw-bold mb-0">$<?php echo number_format($monthlyRevenue, 2); ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row 1 -->
            <div class="row mt-4">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-header bg-transparent border-0 p-4 pb-0">
                            <h5 class="card-title fw-bold mb-0">Member Registration Trend (Last 30 Days)</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="regTrendChart" style="height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-header bg-transparent border-0 p-4 pb-0">
                            <h5 class="card-title fw-bold mb-0">Plan Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="planDistChart" style="height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row 2 -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0" style="border-radius: 1.5rem;">
                        <div class="card-header bg-transparent border-0 p-4 pb-0">
                            <h5 class="card-title fw-bold mb-0">Revenue Growth ($)</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="revGrowthChart" style="height: 350px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const labels = <?php echo json_encode($labels); ?>;

    // Registration Trend
    new Chart(document.getElementById('regTrendChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'New Users',
                data: <?php echo json_encode($registrationData); ?>,
                borderColor: '#4b38b3',
                backgroundColor: 'rgba(75, 56, 179, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    // Plan Distribution
    new Chart(document.getElementById('planDistChart'), {
        type: 'doughnut',
        data: {
            labels: <?php echo $subLabels; ?>,
            datasets: [{
                data: <?php echo $subCounts; ?>,
                backgroundColor: ['#4b38b3', '#3cb089', '#f06548', '#ffbe0b'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '70%',
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // Revenue Growth
    new Chart(document.getElementById('revGrowthChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Revenue',
                data: <?php echo json_encode($revenueData); ?>,
                backgroundColor: '#3cb089',
                borderRadius: 4
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { 
                y: { 
                    beginAtZero: true,
                    ticks: { callback: function(value) { return '$' + value; } }
                } 
            }
        }
    });
});
</script>

<?php require_once('../includes/footer.php'); ?>
