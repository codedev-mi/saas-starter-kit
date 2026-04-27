<?php
$pageTitle = "Our Team";
require_once('includes/public-header.php');
?>

<header class="page-header">
    <div class="container">
        <h1 class="display-4 fw-bold">Our Team</h1>
        <p class="lead text-muted">The passionate individuals behind <?php echo $siteName; ?>.</p>
    </div>
</header>

<section class="content-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center p-4">
                    <img src="assets/images/users/avatar-1.jpg" class="rounded-circle mb-4 shadow-sm" width="120" height="120">
                    <h5 class="fw-bold mb-1">Alex Rivet</h5>
                    <p class="text-primary small fw-bold">Founder & CEO</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <img src="assets/images/users/avatar-2.jpg" class="rounded-circle mb-4 shadow-sm" width="120" height="120">
                    <h5 class="fw-bold mb-1">Sarah Chen</h5>
                    <p class="text-primary small fw-bold">CTO</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <img src="assets/images/users/avatar-3.jpg" class="rounded-circle mb-4 shadow-sm" width="120" height="120">
                    <h5 class="fw-bold mb-1">Marcus Thorne</h5>
                    <p class="text-primary small fw-bold">Lead Designer</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('includes/public-footer.php'); ?>
