<?php
require_once(__DIR__ . '/../config/db.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT id, name, email, role, avatar, password, created_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$currentUser = $stmt->fetch();

require_once(__DIR__ . '/functions.php');
$siteName = get_setting($pdo, 'site_name', 'SaaSStarter');
?>
<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
<head>
    <meta charset="utf-8" />
    <title><?php echo $pageTitle ?? 'Dashboard'; ?> | <?php echo $siteName; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="<?php echo $siteName; ?> - Professional PHP SaaS Boilerplate" name="description" />
    <link rel="shortcut icon" href="<?php echo BASE_URL; ?>assets/images/favicon.ico">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap Css -->
    <link href="<?php echo BASE_URL; ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?php echo BASE_URL; ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?php echo BASE_URL; ?>assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="<?php echo BASE_URL; ?>assets/css/custom.min.css" rel="stylesheet" type="text/css" />

    <style>
        :root {
            --primary-font: 'Inter', sans-serif;
            --heading-font: 'Outfit', sans-serif;
            --vz-primary: #3cb089;
            --vz-primary-rgb: 60, 176, 137;
        }
        body {
            font-family: var(--primary-font) !important;
        }
        h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: var(--heading-font) !important;
            font-weight: 700;
        }
        .card {
            border-radius: 1.25rem;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .btn-primary {
            background-color: var(--vz-primary) !important;
            border-color: var(--vz-primary) !important;
        }
        .header-profile-user {
            height: 32px;
            width: 32px;
            object-fit: cover;
        }
        .user-name-text {
            color: #495057;
        }
        .user-name-sub-text {
            color: #878a99;
        }
    </style>
</head>
<body>
    <?php include(__DIR__ . '/demo-banner.php'); ?>
    <div id="layout-wrapper">
        <header id="page-topbar">
            <div class="layout-width">
                <div class="navbar-header">
                    <div class="d-flex">
                        <!-- LOGO -->
                        <div class="navbar-brand-box horizontal-logo">
                            <a href="<?php echo BASE_URL; ?>" class="logo logo-dark text-decoration-none">
                                <span class="logo-sm">
                                    <h3 class="text-white mt-4 mb-0"><i class="ri-rocket-fill text-primary"></i></h3>
                                </span>
                                <span class="logo-lg text-start ps-3">
                                    <h3 class="text-white mt-4 mb-0 fw-bold d-flex align-items-center"><i class="ri-rocket-fill text-primary me-2"></i> <?php echo $siteName; ?></h3>
                                </span>
                            </a>
                            <a href="<?php echo BASE_URL; ?>" class="logo logo-light text-decoration-none">
                                <span class="logo-sm">
                                    <h3 class="text-white mt-4 mb-0"><i class="ri-rocket-fill text-primary"></i></h3>
                                </span>
                                <span class="logo-lg text-start ps-3">
                                    <h3 class="text-white mt-4 mb-0 fw-bold d-flex align-items-center"><i class="ri-rocket-fill text-primary me-2"></i> <?php echo $siteName; ?></h3>
                                </span>
                            </a>
                        </div>

                        <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger" id="topnav-hamburger-icon">
                            <span class="hamburger-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </button>
                    </div>

                    <div class="d-flex align-items-center">
                        <?php
                        // Fetch unread notifications
                        $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC LIMIT 5");
                        $stmt->execute([$user_id]);
                        $unreadNotifications = $stmt->fetchAll();
                        
                        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
                        $countStmt->execute([$user_id]);
                        $unreadCount = $countStmt->fetchColumn();
                        ?>
                        
                        <!-- Notifications Dropdown -->
                        <div class="dropdown topbar-head-dropdown ms-1 header-item">
                            <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle" id="page-header-notifications-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class='bx bx-bell fs-22'></i>
                                <?php if($unreadCount > 0): ?>
                                <span class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger"><?php echo $unreadCount; ?></span>
                                <?php endif; ?>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-notifications-dropdown">
                                <div class="dropdown-head dash-card-4 rounded-top">
                                    <div class="p-3">
                                        <div class="row align-items-center">
                                            <div class="col">
                                                <h6 class="m-0 fs-16 fw-semibold text-white"> Notifications </h6>
                                            </div>
                                            <div class="col-auto">
                                                <span class="badge bg-light-subtle text-body fs-13"> <?php echo $unreadCount; ?> New</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="pe-2 ps-2" style="max-height: 300px; overflow-y: auto;">
                                    <?php if(empty($unreadNotifications)): ?>
                                        <div class="text-center py-4">
                                            <i class="ri-notification-off-line fs-24 text-muted"></i>
                                            <p class="mt-2 text-muted">No new notifications</p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach($unreadNotifications as $notif): ?>
                                            <div class="text-reset notification-item d-block dropdown-item position-relative border-bottom py-3">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3 flex-shrink-0">
                                                        <span class="avatar-title bg-info-subtle text-info rounded-circle fs-16">
                                                            <i class="bx bx-info-circle"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mt-0 mb-1 fs-13 fw-semibold"><?php echo htmlspecialchars($notif['title']); ?></h6>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1"><?php echo htmlspecialchars($notif['message']); ?></p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> <?php echo date('h:i A', strtotime($notif['created_at'])); ?></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <div class="my-3 text-center view-all">
                                    <button type="button" class="btn btn-soft-success waves-effect waves-light">View All Notifications <i class="ri-arrow-right-line align-middle"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="ms-1 header-item d-none d-sm-flex">
                            <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode">
                                <i class='bx bx-moon fs-22'></i>
                            </button>
                        </div>

                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle header-profile-user" src="<?php echo BASE_URL; ?>assets/images/users/<?php echo $currentUser['avatar'] ?: 'avatar-1.jpg'; ?>" alt="Header Avatar">
                                    <span class="text-start ms-xl-2">
                                        <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text"><?php echo htmlspecialchars($currentUser['name']); ?></span>
                                        <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text"><?php echo ucfirst($currentUser['role']); ?></span>
                                    </span>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <div class="dropdown-header border-bottom pb-2 mb-2">
                                    <h6 class="text-overflow m-0 fw-bold"><?php echo htmlspecialchars($currentUser['name']); ?></h6>
                                    <small class="text-muted"><?php echo ucfirst($currentUser['role']); ?></small>
                                </div>
                                <a class="dropdown-item" href="<?php echo BASE_URL; ?>user/profile.php"><i class="ri-user-line text-muted fs-16 align-middle me-1"></i> <span class="align-middle">My Profile Settings</span></a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?php echo BASE_URL; ?>auth/logout.php"><i class="ri-logout-box-line text-muted fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Logout</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
