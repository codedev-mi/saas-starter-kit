<?php
$pageTitle = "Contact Support";
require_once('includes/public-header.php');
?>

<header class="page-header">
    <div class="container">
        <h1 class="display-4 fw-bold">Contact Support</h1>
        <p class="lead text-muted">We're here to help you succeed. Reach out anytime.</p>
    </div>
</header>

<section class="content-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="card border-0 shadow-lg p-5 rounded-4">
                    <h3 class="mb-4">Send us a message</h3>
                    <form action="#" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Full Name</label>
                                <input type="text" class="form-control rounded-3 p-3" placeholder="John Doe">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Email Address</label>
                                <input type="email" class="form-control rounded-3 p-3" placeholder="john@example.com">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small">Subject</label>
                                <select class="form-select rounded-3 p-3">
                                    <option>General Inquiry</option>
                                    <option>Technical Support</option>
                                    <option>Billing Issues</option>
                                    <option>Partnership</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small">Message</label>
                                <textarea class="form-control rounded-3 p-3" rows="5" placeholder="How can we help you?"></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary-custom w-100">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="ps-lg-4">
                    <div class="mb-5">
                        <h5 class="fw-bold mb-3">Email Us Directly</h5>
                        <p class="text-muted">For urgent matters, please email us directly. We typically respond within 24 hours.</p>
                        <a href="mailto:support@example.com" class="text-primary fw-bold text-decoration-none">support@<?php echo str_replace(' ', '', strtolower($siteName)); ?>.com</a>
                    </div>

                    <div class="mb-5">
                        <h5 class="fw-bold mb-3">Office Location</h5>
                        <p class="text-muted">123 SaaS Street, Silicon Valley<br>California, CA 94043</p>
                    </div>

                    <div class="p-4 bg-light rounded-4">
                        <h6 class="fw-bold"><i class="ri-chat-voice-line text-primary me-2"></i> Live Chat</h6>
                        <p class="small text-muted mb-0">Our support team is available for live chat Mon-Fri, 9am - 6pm EST.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('includes/public-footer.php'); ?>
