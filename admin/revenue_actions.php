<?php
require_once('../config/db.php');
require_once('../includes/functions.php');

redirect_if_not_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $user_id = $_POST['user_id'];
        $amount = $_POST['amount'];
        $transaction_id = $_POST['transaction_id'] ?: 'MANUAL-' . time();
        $currency = 'USD';
        
        $stmt = $pdo->prepare("INSERT INTO payments (user_id, amount, currency, transaction_id, payment_date) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$user_id, $amount, $currency, $transaction_id]);
        
        log_activity($pdo, $_SESSION['user_id'], 'create_payment', "Recorded manual payment of $amount for User ID: $user_id ($transaction_id)");
        header("Location: revenue.php?success=payment_recorded");
        exit;
    } elseif ($action === 'delete') {
        // Demo mode check
        if ($demo_mode === true) {
            header("Location: revenue.php?error=demo_mode_disabled");
            exit;
        }

        $payment_id = $_POST['payment_id'];
        $stmt = $pdo->prepare("DELETE FROM payments WHERE id = ?");
        $stmt->execute([$payment_id]);
        
        log_activity($pdo, $_SESSION['user_id'], 'delete_payment', "Deleted payment record ID: $payment_id");
        header("Location: revenue.php?success=payment_deleted");
        exit;
    }
}

header("Location: revenue.php");
exit;
