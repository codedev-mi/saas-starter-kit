<?php
require_once(__DIR__ . '/../config/db.php');

echo "Generating dummy data...\n";

// 1. Clear existing dynamic data (optional, but good for clean start)
// Keep admin user (usually ID 1) and core plans
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
$tablesToClear = ['payments', 'subscriptions', 'activity_logs', 'notifications'];
foreach ($tablesToClear as $table) {
    try {
        $pdo->exec("DELETE FROM $table");
        echo "Cleared $table\n";
    } catch (PDOException $e) {
        echo "Error clearing $table: " . $e->getMessage() . "\n";
    }
}
$pdo->exec("DELETE FROM users WHERE role = 'user'");
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

// 2. Ensure we have enough plans
try {
    $pdo->exec("DELETE FROM plans");
} catch (PDOException $e) {
    echo "Error clearing plans: " . $e->getMessage() . "\n";
}
$plans = [
    ['Basic', 0.00, 'month', 'Up to 3 Projects,Community Support,Basic Analytics'],
    ['Professional', 29.00, 'month', 'Unlimited Projects,Priority Email Support,Advanced Analytics,Custom Branding'],
    ['Enterprise', 99.00, 'month', 'Unlimited Projects,Dedicated Account Manager,API Access,SLA,Audit Logs']
];

$planStmt = $pdo->prepare("INSERT INTO `plans` (`name`, `price`, `billing_cycle`, `features`) VALUES (?, ?, ?, ?)");
foreach ($plans as $p) {
    try {
        $planStmt->execute($p);
    } catch (PDOException $e) {
        echo "Error inserting plan: " . $e->getMessage() . "\n";
    }
}
$planIds = $pdo->query("SELECT id FROM `plans`")->fetchAll(PDO::FETCH_COLUMN);

// 3. Generate Users
$firstNames = ['John', 'Jane', 'Michael', 'Emily', 'Chris', 'Sarah', 'David', 'Laura', 'Robert', 'Emma', 'William', 'Olivia', 'James', 'Sophia', 'Alexander', 'Isabella'];
$lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson'];

$userStmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status, created_at) VALUES (?, ?, ?, 'user', 'active', ?)");
$pass = password_hash('password123', PASSWORD_BCRYPT);

for ($i = 0; $i < 40; $i++) {
    $name = $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
    $email = strtolower(str_replace(' ', '.', $name)) . rand(1, 999) . '@example.com';
    $createdAt = date('Y-m-d H:i:s', strtotime("-" . rand(1, 60) . " days"));
    $userStmt->execute([$name, $email, $pass, $createdAt]);
}

$uIds = $pdo->query("SELECT id FROM users WHERE role = 'user'")->fetchAll(PDO::FETCH_COLUMN);

// 4. Generate Subscriptions, Payments, Activity, and Notifications
$subStmt = $pdo->prepare("INSERT INTO subscriptions (user_id, plan_id, status, start_date, expires_at) VALUES (?, ?, ?, ?, ?)");
$payStmt = $pdo->prepare("INSERT INTO payments (user_id, amount, transaction_id, payment_date) VALUES (?, ?, ?, ?)");
$actStmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details, created_at) VALUES (?, ?, ?, ?)");
$notifStmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message, is_read, created_at) VALUES (?, ?, ?, ?, ?)");

$actions = ['login', 'dashboard_view', 'profile_update', 'payment_success', 'subscription_change', 'api_key_regen'];
$notifTemplates = [
    ['Welcome!', 'Thanks for joining the platform. We are glad to have you here.'],
    ['Plan Updated', 'Your subscription was successfully updated.'],
    ['Security Alert', 'A new login was detected from a new device.'],
    ['Payment Success', 'We have received your payment. Thank you!']
];

foreach ($uIds as $uid) {
    // Randomly assign subscription for most users
    if (rand(1, 10) > 3) {
        $pId = $planIds[array_rand($planIds)];
        $planPrice = $pdo->query("SELECT price FROM plans WHERE id = $pId")->fetchColumn();
        $startDate = date('Y-m-d H:i:s', strtotime("-" . rand(1, 30) . " days"));
        $endDate = date('Y-m-d H:i:s', strtotime($startDate . " +1 month"));
        $status = 'active';
        
        $subStmt->execute([$uid, $pId, $status, $startDate, $endDate]);
        $subId = $pdo->lastInsertId();
        
        // Match user with subscription
        $pdo->exec("UPDATE users SET subscription_id = $subId WHERE id = $uid");

        // Generate payments
        if ($planPrice > 0) {
            $payStmt->execute([$uid, $planPrice, 'TXN_' . strtoupper(bin2hex(random_bytes(6))), $startDate]);
        }
    }

    // Activity Logs (3-8 per user)
    $numLogs = rand(3, 8);
    for ($j = 0; $j < $numLogs; $j++) {
        $action = $actions[array_rand($actions)];
        $date = date('Y-m-d H:i:s', strtotime("-" . rand(0, 30) . " days"));
        $actStmt->execute([$uid, $action, "User performed $action activity", $date]);
    }

    // Notifications (1-4 per user)
    $numNotifs = rand(1, 4);
    for ($k = 0; $k < $numNotifs; $k++) {
        $notif = $notifTemplates[array_rand($notifTemplates)];
        $date = date('Y-m-d H:i:s', strtotime("-" . rand(0, 15) . " days"));
        $notifStmt->execute([$uid, $notif[0], $notif[1], rand(0, 1), $date]);
    }
}

echo "Dummy data generated successfully!\n";
?>
