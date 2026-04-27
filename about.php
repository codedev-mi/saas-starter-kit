<?php
$pageTitle = "About Us";
require_once('includes/public-header.php');
?>

<header class="page-header">
    <div class="container">
        <h1 class="display-4 fw-bold">About <?php echo $siteName; ?></h1>
        <p class="lead text-muted">We are on a mission to empower developers to build and scale faster.</p>
    </div>
</header>

<section class="content-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h2>Our Story</h2>
                <p>Founded with the goal of simplifying the SaaS development lifecycle, <?php echo $siteName; ?> provides a robust, production-ready foundation for entrepreneurs and developers alike. We believe that focusing on building features that matter is better than reinventing the wheel for authentication, billing, and administration.</p>
                
                <h3 class="mt-5">Our Values</h3>
                <div class="row text-start mt-4">
                    <div class="col-md-6 mb-4">
                        <div class="p-4 bg-light rounded-4">
                            <h5 class="fw-bold">Transparency</h5>
                            <p class="mb-0 small">We believe in clear communication and honest relationships with our users and partners.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="p-4 bg-light rounded-4">
                            <h5 class="fw-bold">Excellence</h5>
                            <p class="mb-0 small">Every line of code we write is crafted with performance and security in mind.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('includes/public-footer.php'); ?>
