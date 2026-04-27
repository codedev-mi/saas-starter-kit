<?php
$pageTitle = "Choose Your Plan";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');

// Fetch user subscription info
$stmt = $pdo->prepare("SELECT s.*, p.name as plan_name, p.price as plan_price, p.billing_cycle as plan_interval 
                       FROM subscriptions s 
                       JOIN plans p ON s.plan_id = p.id 
                       WHERE s.user_id = ? AND s.status = 'active' LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$subscription = $stmt->fetch();

// Fetch all plans for upgrading
$stmt = $pdo->query("SELECT * FROM plans ORDER BY price ASC");
$plans = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            
            <div class="row mb-4 align-items-center">
                <div class="col-sm-8">
                    <h3 class="fw-bold mb-0 text-dark fs-24">Strategic Tier Selection</h3>
                    <p class="text-muted mb-0">Deploy the optimal infrastructure to amplify your throughput and unlock enterprise capabilities.</p>
                </div>
                <div class="col-sm-4 text-sm-end">
                    <a href="subscription.php" class="btn btn-soft-secondary rounded-pill px-4">
                        <i class="ri-arrow-left-line me-1"></i> Back to Subscription
                    </a>
                </div>
            </div>

            <div class="row g-4 justify-content-center py-4">
                <?php foreach($plans as $plan): ?>
                <?php 
                    $isPopular = ($plan['id'] == 2 || stripos($plan['name'], 'Pro') !== false); 
                    $isCurrent = ($subscription && $subscription['plan_id'] == $plan['id']);
                    $feats = json_decode($plan['features'], true) ?: explode(',', $plan['features']);
                ?>
                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm pricing-card-modern <?php echo $isPopular ? 'popular' : ''; ?>" style="border-radius: 2rem;">
                        <?php if($isPopular): ?>
                        <div class="popular-tag">MOST POPULAR</div>
                        <?php endif; ?>
                        
                        <div class="card-body p-4 p-xl-5">
                            <div class="mb-4">
                                <h5 class="fw-bold text-primary mb-1"><?php echo $plan['name']; ?></h5>
                                <div class="d-flex align-items-end gap-1">
                                    <h2 class="fw-black text-dark mb-0">$<?php echo number_format($plan['price'], 0); ?></h2>
                                    <span class="text-muted fs-14 mb-1">/mo</span>
                                </div>
                            </div>

                            <ul class="list-unstyled mb-5">
                                <?php foreach($feats as $feature): ?>
                                <li class="d-flex align-items-start mb-3">
                                    <i class="ri-checkbox-circle-fill text-success fs-20 me-2 mt-n1"></i>
                                    <span class="text-muted fs-15"><?php echo trim($feature); ?></span>
                                </li>
                                <?php endforeach; ?>
                            </ul>

                            <?php if($isCurrent): ?>
                                <button class="btn btn-soft-primary w-100 py-3 rounded-pill fw-bold disabled">Current Plan</button>
                            <?php else: ?>
                                <form action="../payments/checkout.php" method="POST">
                                    <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">
                                    <button type="submit" class="btn <?php echo $isPopular ? 'btn-primary shadow-lg' : 'btn-outline-primary'; ?> w-100 py-3 rounded-pill fw-bold">
                                        <?php echo ($subscription && $plan['price'] > $subscription['plan_price']) ? 'Upgrade Now' : 'Select Plan'; ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</div>

<style>
.fw-black { font-weight: 800; }
.pricing-card-modern {
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    position: relative;
    overflow: hidden;
    background: #fff;
    border: 1px solid #f1f2f5 !important;
}
.pricing-card-modern:hover {
    transform: translateY(-10px);
    box-shadow: 0 40px 80px rgba(0,0,0,0.1) !important;
}
.pricing-card-modern.popular {
    border: 2px solid #4b38b3 !important;
}
.popular-tag {
    position: absolute;
    top: 20px;
    right: -35px;
    background: #4b38b3;
    color: white;
    font-size: 10px;
    font-weight: 900;
    padding: 5px 40px;
    transform: rotate(45deg);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.btn-soft-primary { background: rgba(75, 56, 179, 0.1); color: #4b38b3; border: none; }
</style>

<?php require_once('../includes/footer.php'); ?>
