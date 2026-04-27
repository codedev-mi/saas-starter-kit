<?php
$pageTitle = "Documentation";
require_once('includes/public-header.php');
?>

<header class="page-header">
    <div class="container">
        <h1 class="display-4 fw-bold">Documentation</h1>
        <p class="lead text-muted">Everything you need to get started with <?php echo $siteName; ?>.</p>
    </div>
</header>

<section class="content-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="sticky-top" style="top: 100px;">
                    <h6 class="fw-bold text-uppercase small text-muted mb-3">Getting Started</h6>
                    <ul class="list-unstyled mb-5">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-dark">Installation</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-dark">Configuring DB</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-dark">Environment Setup</a></li>
                    </ul>
                    
                    <h6 class="fw-bold text-uppercase small text-muted mb-3">Features</h6>
                    <ul class="list-unstyled mb-5">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-dark">Authentication</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-dark">Billing Integration</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-dark">Admin Panel</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="ps-lg-5">
                    <h2 id="installation">Installation Guide</h2>
                    <p>To get started with <?php echo $siteName; ?>, follow these simple steps to set up your local environment.</p>
                    
                    <div class="bg-light p-4 rounded-4 my-4 font-monospace small">
                        $ git clone https://github.com/your-repo/saas-starter.git<br>
                        $ cd saas-starter<br>
                        $ composer install
                    </div>

                    <h3 class="mt-5">Database Configuration</h3>
                    <p>Create a new MySQL database and import the <code>database.sql</code> file provided in the root directory. Update your connection details in <code>config/db.php</code>.</p>
                    
                    <div class="alert alert-info border-0 rounded-4">
                        <i class="ri-information-line me-2"></i> Ensure you have PHP 8.0+ and MySQL 5.7+ installed.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('includes/public-footer.php'); ?>
