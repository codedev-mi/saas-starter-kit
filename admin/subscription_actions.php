<?php
require_once('../config/db.php');
require_once('../includes/functions.php');

redirect_if_not_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $subscription_id = $_POST['subscription_id'] ?? 0;

    if ($action && $subscription_id) {
        if ($action === 'cancel') {
            $stmt = $pdo->prepare("UPDATE subscriptions SET status = 'cancelled' WHERE id = ?");
            $stmt->execute([$subscription_id]);
            log_activity($pdo, $_SESSION['user_id'], 'cancel_subscription', "Cancelled subscription ID: $subscription_id");
            header("Location: subscriptions.php?success=cancelled");
            exit;
        } elseif ($action === 'expire') {
            $stmt = $pdo->prepare("UPDATE subscriptions SET status = 'expired' WHERE id = ?");
            $stmt->execute([$subscription_id]);
            log_activity($pdo, $_SESSION['user_id'], 'expire_subscription', "Expired subscription ID: $subscription_id");
            header("Location: subscriptions.php?success=expired");
            exit;
        } elseif ($action === 'delete') {
            // Demo mode check
            if ($demo_mode === true) {
                header("Location: subscriptions.php?error=demo_mode_disabled");
                exit;
            }

            $stmt = $pdo->prepare("DELETE FROM subscriptions WHERE id = ?");
            $stmt->execute([$subscription_id]);
            log_activity($pdo, $_SESSION['user_id'], 'delete_subscription', "Deleted subscription ID: $subscription_id");
            header("Location: subscriptions.php?success=deleted");
            exit;
        } elseif ($action === 'update_date') {
            $new_date = $_POST['expires_at'];
            $stmt = $pdo->prepare("UPDATE subscriptions SET expires_at = ? WHERE id = ?");
            $stmt->execute([$new_date, $subscription_id]);
            log_activity($pdo, $_SESSION['user_id'], 'update_subscription_date', "Updated subscription ID $subscription_id end date to $new_date");
            header("Location: subscriptions.php?success=date_updated");
            exit;
        }
    }
}

header("Location: subscriptions.php");
exit;
