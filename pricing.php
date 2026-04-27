<?php
$pageTitle = "Plans & Pricing";
require_once('includes/header.php');
require_once('includes/sidebar.php');

// Fetch user subscription info
$stmt = $pdo->prepare("SELECT s.*, p.name as plan_name 
                       FROM subscriptions s 
                       JOIN plans p ON s.plan_id = p.id 
                       WHERE s.user_id = ? AND s.status = 'active' LIMIT 1");
$stmt->execute([$user_id]);
$subscription = $stmt->fetch();

$plansStmt = $pdo->query("SELECT * FROM plans ORDER BY price ASC");
$plans = $plansStmt->fetchAll();
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-5">
                    <h1 class="fw-black text-dark mb-3 display-5">Simple, <span class="text-primary text-gradient">Transparent</span> Pricing</h1>
                    <p class="text-muted fs-18 mx-auto" style="max-width: 600px;">Choose the plan that fits your business stage. Upgrade or downgrade at any time with no hidden fees.</p>
                    
                    <!-- Billing Toggle -->
                    <div class="d-flex align-items-center justify-content-center mt-5 mb-2">
                        <span class="fw-bold text-muted me-3">Monthly</span>
                        <div class="form-check form-switch pricing-switch">
                            <input class="form-check-input" type="checkbox" id="billingToggle" checked>
                        </div>
                        <span class="fw-bold text-dark ms-3">Yearly <span class="badge bg-success-subtle text-success ms-2 rounded-pill fs-12 border border-success-subtle">-20% OFF</span></span>
                    </div>
                </div>
            </div>

            <div class="row g-4 justify-content-center mb-5 mt-2">
                <?php foreach($plans as $plan): ?>
                <?php 
                    $isPopular = ($plan['name'] === 'Professional' || $plan['name'] === 'Pro' || $plan['id'] == 2); 
                    $feats = json_decode($plan['features'], true) ?: explode(',', $plan['features']);
                    $monthlyPrice = (float)$plan['price'];
                    $yearlyPrice = round($monthlyPrice * 12 * 0.8, 2);
                ?>
                <div class="col-xl-4 col-lg-6">
                    <div class="card h-100 border-0 pricing-card <?php echo $isPopular ? 'popular shadow-xl' : 'shadow-lg'; ?>">
                        <?php if($isPopular): ?>
                            <div class="popular-badge">MOST POPULAR</div>
                        <?php endif; ?>
                        
                        <div class="card-body p-xl-5 p-4">
                            <div class="mb-5">
                                <h4 class="fw-bold mb-2 text-dark"><?php echo $plan['name']; ?></h4>
                                <p class="text-muted fs-14 mb-4">Perfect for <?php echo strtolower($plan['name']); ?> needs and growing teams.</p>
                                
                                <div class="price-container">
                                    <div class="price-monthly d-none">
                                        <h1 class="fw-black mb-0 text-dark display-4">$<?php echo $monthlyPrice; ?></h1>
                                        <span class="text-muted fw-medium">/ month</span>
                                    </div>
                                    <div class="price-yearly">
                                        <h1 class="fw-black mb-0 text-dark display-4">$<?php echo round($yearlyPrice/12, 2); ?></h1>
                                        <span class="text-muted fw-medium">/ month, billed yearly</span>
                                    </div>
                                </div>
                            </div>

                            <div class="features-list mb-5">
                                <h6 class="text-uppercase fw-bold text-dark fs-12 tracking-widest mb-4">What's Included</h6>
                                <ul class="list-unstyled">
                                    <?php foreach($feats as $feature): ?>
                                    <li class="d-flex align-items-center mb-3">
                                        <div class="feature-icon-wrap me-3">
                                            <i class="ri-check-line text-success"></i>
                                        </div>
                                        <span class="text-dark-75 fw-medium"><?php echo trim($feature); ?></span>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>

                            <div class="mt-auto">
                                <form action="payments/checkout.php" method="POST">
                                    <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">
                                    <input type="hidden" name="billing_cycle" class="billing-cycle-input" value="yearly">
                                    <button type="submit" class="btn <?php echo $isPopular ? 'btn-primary' : 'btn-outline-primary'; ?> w-100 py-3 fw-bold rounded-pill <?php echo $subscription && $subscription['plan_id'] == $plan['id'] ? 'disabled' : ''; ?>">
                                        <?php echo $subscription && $subscription['plan_id'] == $plan['id'] ? 'Current Plan' : 'Get Started with ' . $plan['name']; ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="row mt-5">
                <div class="col-lg-12">
                    <div class="card bg-light border-0 rounded-4 shadow-sm overflow-hidden">
                        <div class="card-body p-5">
                            <div class="row align-items-center">
                                <div class="col-lg-8">
                                    <h3 class="fw-bold text-dark mb-2">Need a custom enterprise solution?</h3>
                                    <p class="text-muted mb-0 fs-16">Contact our sales team for personalized features, dedicated support, and custom volume pricing.</p>
                                </div>
                                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                                    <a href="support.php" class="btn btn-dark btn-lg px-5 rounded-pill fw-bold">Contact Sales</a>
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
:root {
    --pricing-primary: #405189;
    --pricing-gradient: linear-gradient(135deg, #405189 0%, #0ab39c 100%);
}

.text-gradient {
    background: var(--pricing-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.fw-black { font-weight: 800; }

.pricing-card {
    border-radius: 2rem;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    position: relative;
    overflow: hidden;
    background: #fff;
    border: 1px solid rgba(0,0,0,0.05) !important;
}

.pricing-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 30px 60px -12px rgba(50, 50, 93, 0.15), 0 18px 36px -18px rgba(0, 0, 0, 0.2) !important;
}

.pricing-card.popular {
    border: 2px solid var(--pricing-primary) !important;
    background: #fcfdff;
}

.popular-badge {
    position: absolute;
    top: 20px;
    right: -35px;
    background: var(--pricing-primary);
    color: white;
    padding: 8px 40px;
    font-size: 11px;
    font-weight: 800;
    transform: rotate(45deg);
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.feature-icon-wrap {
    width: 24px;
    height: 24px;
    background: #e6f7f4;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.feature-icon-wrap i {
    font-size: 14px;
    font-weight: bold;
}

.pricing-switch .form-check-input {
    width: 3.5rem;
    height: 1.75rem;
    cursor: pointer;
}

.price-container {
    height: 80px;
    display: flex;
    align-items: center;
}

.display-4 {
    letter-spacing: -2px;
}
</style>

<script>
document.getElementById('billingToggle').addEventListener('change', function() {
    const isYearly = this.checked;
    const monthlyPrices = document.querySelectorAll('.price-monthly');
    const yearlyPrices = document.querySelectorAll('.price-yearly');
    const inputs = document.querySelectorAll('.billing-cycle-input');

    if (isYearly) {
        monthlyPrices.forEach(p => p.classList.add('d-none'));
        yearlyPrices.forEach(p => p.classList.remove('d-none'));
        inputs.forEach(i => i.value = 'yearly');
    } else {
        monthlyPrices.forEach(p => p.classList.remove('d-none'));
        yearlyPrices.forEach(p => p.classList.add('d-none'));
        inputs.forEach(i => i.value = 'monthly');
    }
});
</script>

<?php require_once('includes/footer.php'); ?>

