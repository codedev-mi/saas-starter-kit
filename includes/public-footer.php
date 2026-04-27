    <footer class="site-footer" style="background: #08100e; padding: 100px 0 40px; color: white; margin-top: 100px;">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="footer-logo" style="font-size: 24px; font-weight: 800; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                        <i class="ri-rocket-fill text-primary"></i> <?php echo $siteName; ?>
                    </div>
                    <p class="text-white-50 mb-4">Building the future of digital products with our robust theme. Simplify your development workflow today.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="avatar-sm bg-white-10 text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(255,255,255,0.05);"><i class="ri-twitter-fill"></i></a>
                        <a href="#" class="avatar-sm bg-white-10 text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(255,255,255,0.05);"><i class="ri-github-fill"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 ms-auto">
                    <h6 class="text-white mb-4 fw-bold">Company</h6>
                    <a href="about.php" class="footer-link">About Us</a>
                    <a href="team.php" class="footer-link">Our Team</a>
                    <a href="careers.php" class="footer-link">Careers</a>
                </div>
                <div class="col-lg-2">
                    <h6 class="text-white mb-4 fw-bold">Resources</h6>
                    <a href="docs.php" class="footer-link">Documentation</a>
                    <a href="api.php" class="footer-link">API Reference</a>
                    <a href="contact.php" class="footer-link">Support</a>
                </div>
                <div class="col-lg-2">
                    <h6 class="text-white mb-4 fw-bold">Legal</h6>
                    <a href="privacy.php" class="footer-link">Privacy Policy</a>
                    <a href="terms.php" class="footer-link">Terms of Use</a>
                    <a href="cookies.php" class="footer-link">Cookie Policy</a>
                </div>
            </div>
            <hr class="my-5" style="border-top: 1px solid rgba(255,255,255,0.05);">
            <div class="text-center text-white-50 fs-14">
                &copy; <?php echo date('Y'); ?> <?php echo $siteName; ?>. All rights reserved. Built with ❤️ for developers.
            </div>
        </div>
    </footer>

    <style>
        .footer-link {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            transition: all 0.3s;
            margin-bottom: 12px;
            display: block;
        }
        .footer-link:hover {
            color: #3cb089;
            padding-left: 5px;
        }
    </style>

    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
