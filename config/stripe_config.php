<?php
// config/stripe_config.php

// Fetch Stripe settings from database
function get_stripe_settings($pdo) {
    try {
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings WHERE setting_key LIKE 'stripe_%' OR setting_key = 'currency'");
        $settings = [];
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    } catch (Exception $e) {
        // Fallback if table doesn't exist yet
        return [
            'stripe_publishable_key' => 'pk_test_sample',
            'stripe_secret_key' => 'sk_test_sample',
            'currency' => 'USD'
        ];
    }
}

$stripeSettings = get_stripe_settings($pdo);

define('STRIPE_PUBLISHABLE_KEY', $stripeSettings['stripe_publishable_key'] ?? '');
define('STRIPE_SECRET_KEY', $stripeSettings['stripe_secret_key'] ?? '');
define('STRIPE_CURRENCY', $stripeSettings['currency'] ?? 'USD');
