<?php
$pageTitle = "My Subscription";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');

// Fetch user subscription info
$stmt = $pdo->prepare("SELECT s.*, p.name as plan_name, p.price as plan_price, p.billing_cycle as plan_interval 
                       FROM subscriptions s 
                       JOIN plans p ON s.plan_id = p.id 
                       WHERE s.user_id = ? AND s.status = 'active' LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$subscription = $stmt->fetch();
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            
            <!-- Dashboard Style Heading -->
            <div class="row mb-4 align-items-center">
                <div class="col-sm-8">
                    <h3 class="fw-bold mb-0 text-dark fs-24">My Subscription</h3>
                    <p class="text-muted mb-0">Manage your billing, plans, and subscription details.</p>
                </div>
                <div class="col-sm-4 text-sm-end">
                    <a href="plans.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="ri-flashlight-line me-1"></i> Change Plan
                    </a>
                </div>
            </div>

            <div class="row justify-content-center mt-5">
                <div class="col-lg-10">
                    
                    <?php if($subscription): ?>
                    <!-- Active Subscription Header Card -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 1.5rem; background: linear-gradient(135deg, #4b38b3 0%, #6d59e0 100%);">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-sm-8 text-white">
                                    <h5 class="fw-bold mb-1" style="opacity: 0.8; font-size: 14px; letter-spacing: 1px;">CURRENT PLAN</h5>
                                    <h2 class="fw-black mb-0 text-white"><?php echo $subscription['plan_name']; ?></h2>
                                    <p class="mb-0 mt-2" style="opacity: 0.7;">Your subscription is active and will renew on <?php echo date('M d, Y', strtotime($subscription['expires_at'])); ?></p>
                                </div>
                                <div class="col-sm-4 text-sm-end mt-3 mt-sm-0">
                                    <div class="d-inline-block p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-20 text-center">
                                        <h4 class="fw-black text-white mb-0">$<?php echo number_format($subscription['plan_price'], 2); ?></h4>
                                        <small class="text-white text-uppercase" style="opacity: 0.6; font-size: 10px; font-weight: 700;">Per <?php echo $subscription['plan_interval']; ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Launch Your Success Block (Hero) -->
                    <div class="card border-0 shadow-lg mb-5" style="border-radius: 2.5rem; background: #f8faff; border: 1px solid #e1e9ff !important;">
                        <div class="card-body p-5">
                            <div class="row align-items-center">
                                <div class="col-lg-6 text-center text-lg-start">
                                    <div class="avatar-xl bg-white shadow-sm rounded-circle mb-4 d-flex align-items-center justify-content-center mx-auto mx-lg-0">
                                        <i class="ri-rocket-2-line display-4 text-primary"></i>
                                    </div>
                                    <h2 class="fw-black text-dark mb-3 display-6">Elevate Your Presence</h2>
                                    <?php if($subscription): ?>
                                        <p class="text-muted fs-18 mb-4">You've successfully established your base. Now, scale your reach and unlock advanced architectural features with our premium tiers.</p>
                                    <?php else: ?>
                                        <p class="text-muted fs-18 mb-4">Launch your next breakthrough today. Upgrade to a premium plan to access unlimited deployments, deep analytics, and dedicated support channels.</p>
                                    <?php endif; ?>
                                    
                                    <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                                        <a href="plans.php" class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow-lg">View Plans</a>
                                        <a href="../payments/history.php" class="btn btn-soft-secondary px-4 py-3 rounded-pill fw-bold">Billing History</a>
                                    </div>
                                </div>
                                <div class="col-lg-5 ms-auto d-none d-lg-block">
                                    <img src="../assets/images/login-auth.png" alt="Success" class="img-fluid" style="filter: drop-shadow(0 20px 40px rgba(0,0,0,0.1));">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
.fw-black { font-weight: 800; }
.btn-soft-secondary { background: #f3f6f9; color: #405189; border: none; }
.btn-soft-secondary:hover { background: #e9eff5; }
</style>

<?php require_once('../includes/footer.php'); ?>
