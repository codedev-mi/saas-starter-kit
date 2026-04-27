<?php
require_once('../config/db.php');
require_once('../config/stripe_config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['plan_id'])) {
    $plan_id = (int)$_POST['plan_id'];
    $user_id = $_SESSION['user_id'] ?? 0;

    if (!$user_id) {
        header("Location: ../auth/login.php");
        exit;
    }

    // Fetch plan details
    $stmt = $pdo->prepare("SELECT * FROM plans WHERE id = ?");
    $stmt->execute([$plan_id]);
    $plan = $stmt->fetch();

    if ($plan) {
        // Check if Stripe is configured
        if (empty(STRIPE_SECRET_KEY) || STRIPE_SECRET_KEY === 'sk_test_') {
            // MOCK MODE: If keys aren't set, simulate a successful payment
            // In a real starter kit, this allows testing without keys
            
            // 1. Record payment
            $stmt = $pdo->prepare("INSERT INTO payments (user_id, amount, transaction_id) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $plan['price'], 'MOCK_TRX_' . time()]);

            // 2. Update/Insert subscription
            $stmt = $pdo->prepare("UPDATE subscriptions SET status = 'expired' WHERE user_id = ? AND status = 'active'");
            $stmt->execute([$user_id]);

            $interval = ($plan['billing_cycle'] === 'year') ? '+1 year' : '+1 month';
            $expires_at = date('Y-m-d H:i:s', strtotime($interval));
            
            $stmt = $pdo->prepare("INSERT INTO subscriptions (user_id, plan_id, status, expires_at) VALUES (?, ?, 'active', ?)");
            $stmt->execute([$user_id, $plan_id, $expires_at]);
            $sub_id = $pdo->lastInsertId();

            // 3. Update user table
            $stmt = $pdo->prepare("UPDATE users SET subscription_id = ? WHERE id = ?");
            $stmt->execute([$sub_id, $user_id]);

            header("Location: success.php?mock=true");
            exit;
        } else {
            // REAL STRIPE INTEGRATION: Using Stripe Checkout Session
            $stripe_url = "https://api.stripe.com/v1/checkout/sessions";
            
            $data = [
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => STRIPE_CURRENCY,
                        'product_data' => [
                            'name' => $plan['name'] . ' Plan',
                        ],
                        'unit_amount' => (int)($plan['price'] * 100), // Stripe uses cents
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => BASE_URL . 'payments/success.php?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => BASE_URL . 'user/subscription.php',
                'client_reference_id' => $user_id . '_' . $plan_id,
                'customer_email' => $_SESSION['email'] ?? '',
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $stripe_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_USERPWD, STRIPE_SECRET_KEY . ':');

            $result = curl_exec($ch);
            $response = json_decode($result, true);
            curl_close($ch);

            if (isset($response['url'])) {
                header("Location: " . $response['url']);
                exit;
            } else {
                // Handle error
                die("Stripe Error: " . ($response['error']['message'] ?? 'Unknown Error'));
            }
        }
    }
}
header("Location: ../user/subscription.php");
exit;
