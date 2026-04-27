<?php
// Includes demo mode banner if enabled
if (isset($demo_mode) && $demo_mode === true):
?>
<div class="demo-banner" style="background: linear-gradient(to right, #4b38b3, #3cb089); color: white; text-align: center; padding: 8px 15px; font-weight: 600; font-size: 14px; position: relative; z-index: 9999; border-bottom: 2px solid rgba(255,255,255,0.1);">
    <div class="container-fluid">
        <i class="ri-information-line align-middle me-2 fs-16"></i>
        <span>This is a demo environment. Some actions are disabled. <strong class="ms-2">Demo Mode: Reset every 24 hours.</strong></span>
    </div>
</div>

<style>
/* Adjust layouts to accommodate the banner if needed */
<?php if (strpos($_SERVER['PHP_SELF'], 'index.php') !== false || strpos($_SERVER['PHP_SELF'], 'public') !== false): ?>
    .navbar-landing.fixed-top {
        top: 40px !important; /* Move navbar down to show banner */
    }
    body {
        padding-top: 40px !important;
    }
<?php endif; ?>

/* Admin/Dashboard specific fixes */
#page-topbar {
    top: 38px !important;
}
.app-menu.navbar-menu {
    top: 38px !important;
}
.main-content {
    padding-top: 38px !important;
}

@media (max-width: 991.98px) {
    #page-topbar {
        top: 38px !important;
    }
    .main-content {
        padding-top: 70px !important;
    }
}
</style>
<?php endif; ?>
