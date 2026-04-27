<?php
require_once('../config/db.php');
require_once('../includes/functions.php');

redirect_if_not_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $plan_id = $_POST['plan_id'] ?? 0;

    if ($action === 'create') {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $billing_cycle = $_POST['billing_cycle'];
        $features = json_encode(array_map('trim', explode(',', $_POST['features'])));

        $stmt = $pdo->prepare("INSERT INTO plans (name, price, billing_cycle, features) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $price, $billing_cycle, $features]);
        
        log_activity($pdo, $_SESSION['user_id'], 'create_plan', "Created new plan: $name");
        header("Location: plans.php?success=plan_created");
        exit;
    } elseif ($action === 'update' && $plan_id) {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $billing_cycle = $_POST['billing_cycle'];
        $features = json_encode(array_map('trim', explode(',', $_POST['features'])));

        $stmt = $pdo->prepare("UPDATE plans SET name = ?, price = ?, billing_cycle = ?, features = ? WHERE id = ?");
        $stmt->execute([$name, $price, $billing_cycle, $features, $plan_id]);
        
        log_activity($pdo, $_SESSION['user_id'], 'update_plan', "Updated plan ID: $plan_id");
        header("Location: plans.php?success=plan_updated");
        exit;
    } elseif ($action === 'delete' && $plan_id) {
        // Demo mode check
        if ($demo_mode === true) {
            header("Location: plans.php?error=demo_mode_disabled");
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM plans WHERE id = ?");
        $stmt->execute([$plan_id]);
        
        log_activity($pdo, $_SESSION['user_id'], 'delete_plan', "Deleted plan ID: $plan_id");
        header("Location: plans.php?success=plan_deleted");
        exit;
    }
}

header("Location: plans.php");
exit;
