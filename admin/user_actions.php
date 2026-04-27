<?php
require_once('../config/db.php');
require_once('../includes/functions.php');

// Standardized Redirect if not admin
redirect_if_not_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $user_id = $_POST['user_id'] ?? 0;

    if ($action && $user_id) {
        if ($action === 'delete') {
            // Demo mode check
            if ($demo_mode === true) {
                header("Location: users.php?error=demo_mode_disabled");
                exit;
            }
            
            // Don't let admin delete themselves
            if ($user_id == $_SESSION['user_id']) {
                header("Location: users.php?error=cannot_delete_self");
                exit;
            }
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            log_activity($pdo, $_SESSION['user_id'], 'delete_user', "Deleted user ID: $user_id");
            header("Location: users.php?success=user_deleted");
            exit;
        } elseif ($action === 'toggle_status') {
            $stmt = $pdo->prepare("SELECT status FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            
            if ($user) {
                $new_status = ($user['status'] === 'active') ? 'inactive' : 'active';
                $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
                $stmt->execute([$new_status, $user_id]);
                log_activity($pdo, $_SESSION['user_id'], 'toggle_user_status', "Changed user ID $user_id status to $new_status");
                header("Location: users.php?success=status_updated");
                exit;
            }
        } elseif ($action === 'create') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = $_POST['role'];
            $status = $_POST['status'];

            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $password, $role, $status]);
            log_activity($pdo, $_SESSION['user_id'], 'create_user', "Created new user: $email");
            header("Location: users.php?success=user_created");
            exit;
        } elseif ($action === 'update' && $user_id) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $role = $_POST['role'];
            $status = $_POST['status'];
            
            if (!empty($_POST['password'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ?, role = ?, status = ? WHERE id = ?");
                $stmt->execute([$name, $email, $password, $role, $status, $user_id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ?, status = ? WHERE id = ?");
                $stmt->execute([$name, $email, $role, $status, $user_id]);
            }
            
            log_activity($pdo, $_SESSION['user_id'], 'update_user', "Updated user ID: $user_id");
            header("Location: users.php?success=user_updated");
            exit;
        }
    }
}

header("Location: users.php");
exit;
