<?php
$pageTitle = "Site Settings";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');

require_once('../includes/functions.php');
redirect_if_not_admin();

$success_msg = '';

// Fetch existing settings
$stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
$current_settings = [];
while ($row = $stmt->fetch()) {
    $current_settings[$row['setting_key']] = $row['setting_value'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Demo mode check
    if ($demo_mode === true) {
        $error_msg = "Settings cannot be modified in demo mode.";
    } else {
        $to_save = $_POST['settings'] ?? [];
        
        foreach ($to_save as $key => $value) {
            $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) 
                                   VALUES (?, ?) 
                                   ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
            $stmt->execute([$key, $value]);
        }
        
        // Refresh settings
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
        $current_settings = [];
        while ($row = $stmt->fetch()) {
            $current_settings[$row['setting_key']] = $row['setting_value'];
        }
        
        $success_msg = "Settings updated successfully!";
    }
}
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Site Settings</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="dashboard.php">System</a></li>
                                <li class="breadcrumb-item active">Settings</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0" style="border-radius: 2rem; overflow: hidden;">
                        <div class="card-body p-0">
                            <!-- Banner -->
                            <div class="p-4" style="background: linear-gradient(to right, #082f27, #0f4035) !important;">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="avatar-md rounded-circle border border-3 border-white shadow d-flex align-items-center justify-content-center bg-white text-primary fs-3">
                                            <i class="ri-settings-4-fill"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="text-white mb-1">Application Configuration</h5>
                                        <p class="text-white-50 mb-0">Manage global site rules, integrations, and preferences.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4">
                                <?php if($success_msg): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <?php echo $success_msg; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>

                                <?php if(isset($error_msg) && $error_msg): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <?php echo $error_msg; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>

                                <!-- Tabs -->
                                <ul class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0 mb-4" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#generalDetails" role="tab">
                                            <i class="ri-global-line"></i> General
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#billingSettings" role="tab">
                                            <i class="ri-wallet-3-line"></i> Payment & Billing
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#brandingSettings" role="tab">
                                            <i class="ri-palette-line"></i> Branding & SEO
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#systemSettings" role="tab">
                                            <i class="ri-server-line"></i> System Settings
                                        </a>
                                    </li>
                                </ul>

                                <div class="tab-content text-muted">
                                    <!-- TAB 1: General -->
                                    <div class="tab-pane active" id="generalDetails" role="tabpanel">
                                        <form action="settings.php" method="POST">
                                            <div class="row g-4">
                                                <div class="col-lg-6">
                                                    <div>
                                                        <label for="siteName" class="form-label">Application Name</label>
                                                        <input type="text" name="settings[site_name]" class="form-control" id="siteName" value="<?php echo htmlspecialchars($current_settings['site_name'] ?? 'SaaSStarter'); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div>
                                                        <label for="companyName" class="form-label">Company Entity Name</label>
                                                        <input type="text" name="settings[company_name]" class="form-control" id="companyName" value="<?php echo htmlspecialchars($current_settings['company_name'] ?? 'SaaSStarter LLC'); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div>
                                                        <label for="siteEmail" class="form-label">Support Email Address</label>
                                                        <input type="email" name="settings[support_email]" class="form-control" id="siteEmail" value="<?php echo htmlspecialchars($current_settings['support_email'] ?? 'support@example.com'); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div>
                                                        <label for="phoneNumber" class="form-label">Contact Phone Number</label>
                                                        <input type="text" name="settings[contact_phone]" class="form-control" id="phoneNumber" value="<?php echo htmlspecialchars($current_settings['contact_phone'] ?? '+1 (555) 123-4567'); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <label for="companyAddress" class="form-label">Physical Address</label>
                                                    <textarea name="settings[company_address]" class="form-control" id="companyAddress" rows="2"><?php echo htmlspecialchars($current_settings['company_address'] ?? 'Tech District, Silicon Valley, CA'); ?></textarea>
                                                </div>
                                                <div class="col-lg-12 text-end">
                                                    <button type="submit" class="btn btn-primary">Save General Settings</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- TAB 2: Payment -->
                                    <div class="tab-pane" id="billingSettings" role="tabpanel">
                                        <form action="settings.php" method="POST">
                                            <div class="row g-4">
                                                <div class="col-lg-4">
                                                    <div>
                                                        <label for="currency" class="form-label">Default Currency Symbol</label>
                                                        <select name="settings[currency]" class="form-select" id="currency">
                                                            <option <?php echo ($current_settings['currency'] ?? '$') == '$' ? 'selected' : ''; ?> value="$">USD ($)</option>
                                                            <option <?php echo ($current_settings['currency'] ?? '') == '€' ? 'selected' : ''; ?> value="€">EUR (€)</option>
                                                            <option <?php echo ($current_settings['currency'] ?? '') == '£' ? 'selected' : ''; ?> value="£">GBP (£)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div>
                                                        <label for="stripeKey" class="form-label">Stripe Public/Publishable Key</label>
                                                        <input type="text" name="settings[stripe_publishable_key]" class="form-control" id="stripeKey" value="<?php echo htmlspecialchars($current_settings['stripe_publishable_key'] ?? 'pk_test_'); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div>
                                                        <label for="stripeSecret" class="form-label">Stripe Secret Key</label>
                                                        <input type="text" name="settings[stripe_secret_key]" class="form-control" id="stripeSecret" value="<?php echo htmlspecialchars($current_settings['stripe_secret_key'] ?? 'sk_test_'); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div>
                                                        <label for="taxRate" class="form-label">Global Tax Rate (%)</label>
                                                        <input type="number" name="settings[tax_rate]" class="form-control" id="taxRate" value="<?php echo htmlspecialchars($current_settings['tax_rate'] ?? '0'); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 text-end">
                                                    <button type="submit" class="btn btn-primary">Update Billing Engine</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- TAB 3: Branding -->
                                    <div class="tab-pane" id="brandingSettings" role="tabpanel">
                                        <form action="settings.php" method="POST">
                                            <div class="row g-4">
                                                <div class="col-lg-12">
                                                    <div class="alert alert-info border-0 d-flex align-items-center mb-0">
                                                        <i class="ri-image-line fs-24 me-2"></i>
                                                        These settings govern the public face of your application. Logo uploads are restricted to PNGs.
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div>
                                                        <label for="appLogo" class="form-label">Primary Application Logo</label>
                                                        <input type="file" class="form-control" id="appLogo" accept="image/png">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div>
                                                        <label for="appFavicon" class="form-label">Site Favicon</label>
                                                        <input type="file" class="form-control" id="appFavicon" accept="image/x-icon,image/png">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div>
                                                        <label for="metaTitle" class="form-label">SEO Meta Title</label>
                                                        <input type="text" class="form-control" id="metaTitle" value="SaaS Starter Kit - The best platform for you">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div>
                                                        <label class="form-label">Meta Social Image</label>
                                                        <input type="file" class="form-control" accept="image/*">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <label for="metaDesc" class="form-label">SEO Meta Description</label>
                                                    <textarea class="form-control" id="metaDesc" rows="2">Join thousands of users accelerating their workflow with our premium toolkit.</textarea>
                                                </div>
                                                <div class="col-lg-12 text-end">
                                                    <button type="submit" class="btn btn-primary">Save Identity Assets</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- TAB 4: System -->
                                    <div class="tab-pane" id="systemSettings" role="tabpanel">
                                        <div class="row g-4">
                                            <div class="col-lg-6">
                                                <div class="border border-dashed rounded p-3">
                                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                                        <h5 class="fs-14 fw-bold mb-0">Maintenance Mode</h5>
                                                        <div class="form-check form-switch form-switch-danger mb-0">
                                                            <input class="form-check-input" type="checkbox" id="maintenanceMode">
                                                        </div>
                                                    </div>
                                                    <p class="text-muted fs-13 mb-0">Disables login for regular users. Only administrators can bypass this lock.</p>
                                                </div>
                                            </div>
                                            
                                            <div class="col-lg-6">
                                                <div class="border border-dashed rounded p-3">
                                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                                        <h5 class="fs-14 fw-bold mb-0">Registration System</h5>
                                                        <div class="form-check form-switch form-switch-success mb-0">
                                                            <input class="form-check-input" type="checkbox" id="regMode" checked>
                                                        </div>
                                                    </div>
                                                    <p class="text-muted fs-13 mb-0">Allow new users to sign up via the public registration page.</p>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="border border-dashed rounded p-3">
                                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                                        <h5 class="fs-14 fw-bold mb-0">SMTP Email Subsystem</h5>
                                                        <div class="form-check form-switch form-switch-primary mb-0">
                                                            <input class="form-check-input" type="checkbox" id="smtpMode" checked>
                                                        </div>
                                                    </div>
                                                    <p class="text-muted fs-13 mb-0">Route all outgoing transactional emails through valid SMTP instead of native PHP mail.</p>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="border border-dashed rounded p-3">
                                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                                        <h5 class="fs-14 fw-bold mb-0">Strict Device Enforcement</h5>
                                                        <div class="form-check form-switch form-switch-warning mb-0">
                                                            <input class="form-check-input" type="checkbox" id="deviceMode">
                                                        </div>
                                                    </div>
                                                    <p class="text-muted fs-13 mb-0">Force users to re-login if their IP address changes within an active session.</p>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

<?php require_once('../includes/footer.php'); ?>
