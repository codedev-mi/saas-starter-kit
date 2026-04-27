<?php
require_once('../config/db.php');
require_once('../config/stripe_config.php');

$pageTitle = "Payment Successful";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');

$session_id = $_GET['session_id'] ?? '';
$is_mock = isset($_GET['mock']);
$payment_validated = false;

if ($session_id) {
    // REAL STRIPE VERIFICATION
    $stripe_url = "https://api.stripe.com/v1/checkout/sessions/" . $session_id;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $stripe_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_USERPWD, STRIPE_SECRET_KEY . ':');
    $result = curl_exec($ch);
    $session = json_decode($result, true);
    curl_close($ch);

    if (isset($session['payment_status']) && $session['payment_status'] === 'paid') {
        $client_ref = explode('_', $session['client_reference_id']);
        $user_id = (int)$client_ref[0];
        $plan_id = (int)$client_ref[1];
        $amount = $session['amount_total'] / 100;
        $trx_id = $session['payment_intent'];

        // Prevent duplicate processing (simple check)
        $checkStmt = $pdo->prepare("SELECT id FROM payments WHERE transaction_id = ?");
        $checkStmt->execute([$trx_id]);
        if (!$checkStmt->fetch()) {
            // 1. Record payment
            $stmt = $pdo->prepare("INSERT INTO payments (user_id, amount, transaction_id) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $amount, $trx_id]);

            // 2. Fetch Plan to get interval
            $pStmt = $pdo->prepare("SELECT * FROM plans WHERE id = ?");
            $pStmt->execute([$plan_id]);
            $plan = $pStmt->fetch();

            // 3. Update/Insert subscription
            $stmt = $pdo->prepare("UPDATE subscriptions SET status = 'expired' WHERE user_id = ? AND status = 'active'");
            $stmt->execute([$user_id]);

            $interval = ($plan['billing_cycle'] === 'year') ? '+1 year' : '+1 month';
            $expires_at = date('Y-m-d H:i:s', strtotime($interval));
            
            $stmt = $pdo->prepare("INSERT INTO subscriptions (user_id, plan_id, status, expires_at) VALUES (?, ?, 'active', ?)");
            $stmt->execute([$user_id, $plan_id, $expires_at]);
            $sub_id = $pdo->lastInsertId();

            // 4. Update user table
            $stmt = $pdo->prepare("UPDATE users SET subscription_id = ? WHERE id = ?");
            $stmt->execute([$sub_id, $user_id]);
            
            log_activity($pdo, $user_id, 'subscription_upgrade', "Upgraded to " . $plan['name']);
        }
        $payment_validated = true;
    }
} elseif ($is_mock) {
    $payment_validated = true;
}
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-lg border-0 text-center p-5" style="border-radius: 2rem;">
                        <div class="card-body">
                            <?php if ($payment_validated): ?>
                                <div class="avatar-lg mx-auto mb-4">
                                    <div class="avatar-title bg-success-subtle text-success rounded-circle fs-60">
                                        <i class="ri-checkbox-circle-fill"></i>
                                    </div>
                                </div>
                                <h2 class="fw-bold text-dark mb-3">Payment Successful!</h2>
                                <p class="text-muted fs-16 mb-4">Thank you for your purchase. Your account has been upgraded and your features are now unlocked.</p>
                                <div class="d-grid gap-2 mt-4">
                                    <a href="../user/dashboard.php" class="btn btn-primary rounded-pill py-3 fw-bold shadow">Go to Dashboard</a>
                                    <a href="history.php" class="btn btn-light rounded-pill py-3 fw-bold">View Receipt</a>
                                </div>
                            <?php else: ?>
                                <div class="avatar-lg mx-auto mb-4">
                                    <div class="avatar-title bg-danger-subtle text-danger rounded-circle fs-60">
                                        <i class="ri-error-warning-fill"></i>
                                    </div>
                                </div>
                                <h2 class="fw-bold text-dark mb-3">Payment Failed</h2>
                                <p class="text-muted fs-16 mb-4">We couldn't verify your payment. If funds were deducted, please contact support.</p>
                                <a href="../user/subscription.php" class="btn btn-primary rounded-pill py-3 fw-bold shadow w-100">Try Again</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('../includes/footer.php'); ?>
