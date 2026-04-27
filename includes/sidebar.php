<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="<?php echo BASE_URL; ?>" class="logo logo-dark">
            <span class="logo-sm">
                <img src="<?php echo BASE_URL; ?>assets/images/logo-sm.png" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="<?php echo BASE_URL; ?>assets/images/logo-dark.png" alt="" height="17">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="<?php echo BASE_URL; ?>" class="logo logo-light">
            <span class="logo-sm">
                <h3 class="text-white mt-1 mb-0"><i class="ri-leaf-fill text-success"></i></h3>
            </span>
            <span class="logo-lg text-start ps-3">
                <h3 class="text-white mt-1 mb-0 fw-bold d-flex align-items-center"><i class="ri-rocket-fill text-primary me-2"></i> <?php echo $siteName; ?></h3>
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">MENU</span></li>
                
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?><?php echo ($_SESSION['role'] === 'admin' ? 'admin/' : 'user/'); ?>dashboard.php">
                        <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">My Dashboard</span>
                    </a>
                </li>

                <?php if ($_SESSION['role'] === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo $current_page == 'analytics.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/analytics.php">
                        <i class="ri-pie-chart-line"></i> <span data-key="t-analytics">System Analytics</span>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($_SESSION['role'] !== 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo $current_page == 'subscription.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>user/subscription.php">
                        <i class="ri-bill-line"></i> <span data-key="t-subscription">My Subscription</span>
                    </a>
                </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo $current_page == 'pricing.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>pricing.php">
                        <i class="ri-price-tag-3-line"></i> <span data-key="t-pricing">Plans & Pricing</span>
                    </a>
                </li>

                <?php if ($_SESSION['role'] !== 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo $current_page == 'billing.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>user/billing.php">
                        <i class="ri-hand-coin-line"></i> <span data-key="t-billing">Billing & Invoices</span>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Admin Management Section -->
                <?php if ($_SESSION['role'] === 'admin'): ?>
                <li class="menu-title"><span data-key="t-admin">ADMINISTRATION</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo $current_page == 'users.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/users.php">
                        <i class="ri-user-settings-line"></i> <span data-key="t-users">User Management</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo $current_page == 'subscriptions.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/subscriptions.php">
                        <i class="ri-vip-crown-line"></i> <span data-key="t-subscriptions">Subscriptions Management</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo $current_page == 'plans.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/plans.php">
                        <i class="ri-price-tag-3-line"></i> <span data-key="t-plans">Plans Management</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo $current_page == 'revenue.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/revenue.php">
                        <i class="ri-money-dollar-circle-line"></i> <span data-key="t-revenue">Revenue & Payments</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo $current_page == 'notifications.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/notifications.php">
                        <i class="ri-notification-3-line"></i> <span data-key="t-broadcast">Mass Notifications</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo $current_page == 'activity_logs.php' && strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/activity_logs.php">
                        <i class="ri-list-check-2"></i> <span data-key="t-activity">System Activity Logs</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/settings.php">
                        <i class="ri-settings-4-line"></i> <span data-key="t-settings">Site Settings</span>
                    </a>
                </li>
                <?php endif; ?>

                <li class="menu-title"><span data-key="t-account">ACCOUNT</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>user/profile.php">
                        <i class="ri-account-circle-line"></i> <span data-key="t-profile">My Profile</span>
                    </a>
                </li>


                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo ($current_page == 'activity_logs.php') && strpos($_SERVER['PHP_SELF'], '/user/') !== false ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>user/activity_logs.php">
                        <i class="ri-history-line"></i> <span data-key="t-user-activity">Activity Logs</span>
                    </a>
                </li>



                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo ($current_page == 'support.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>support.php">
                        <i class="ri-customer-service-2-line"></i> <span data-key="t-support">Support</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="<?php echo BASE_URL; ?>auth/logout.php">
                        <i class="ri-logout-box-line"></i> <span data-key="t-logout">Logout</span>
                    </a>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>
