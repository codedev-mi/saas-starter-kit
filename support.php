<?php
$pageTitle = "Support & Help Center";
require_once('includes/header.php');
require_once('includes/sidebar.php');
require_once('includes/functions.php');

redirect_if_not_logged_in();
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Support & Help</h4>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Contact Support</h5>
                        </div>
                        <div class="card-body">
                            <form action="#" method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Subject</label>
                                    <input type="text" class="form-control" placeholder="What do you need help with?">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Message</label>
                                    <textarea class="form-control" rows="5" placeholder="Describe your issue in detail..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5>Need faster help?</h5>
                            <p>Check our documentation or reach out via live chat during business hours.</p>
                            <a href="mailto:support@example.com" class="btn btn-light btn-sm">Email Support</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('includes/footer.php'); ?>
