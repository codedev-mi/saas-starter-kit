<?php
require_once('config/db.php');
require_once('includes/functions.php');

$siteName = get_setting($pdo, 'site_name', 'SaaSStarter');
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$displayUsers = max($totalUsers, 1250); 
?>
<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
<head>
    <meta charset="utf-8" />
    <title><?php echo $siteName; ?> | The Professional PHP SaaS Foundation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="<?php echo $siteName; ?> - Accelerate your SaaS development with the most complete, secure, and developer-friendly PHP starter kit on the market." name="description" />
    <link rel="shortcut icon" href="assets/images/favicon.ico">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #3cb089;
            --primary-dark: #2a8a6a;
            --secondary: #4b38b3;
            --dark: #0c1a17;
            --light: #f8faff;
            --white: #ffffff;
            --gray: #64748b;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--dark);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
        }

        /* Navbar */
        .navbar-landing {
            padding: 20px 0;
            transition: all 0.3s ease;
            background: transparent;
        }
        .navbar-landing.is-sticky {
            padding: 12px 0;
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(20px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .nav-link {
            font-weight: 600;
            color: var(--dark) !important;
            margin: 0 15px;
            font-size: 15px;
        }
        .nav-link.active {
            color: var(--primary) !important;
        }

        /* Hero Section */
        .hero-section {
            padding: 180px 0 120px;
            background: radial-gradient(circle at top right, rgba(60, 176, 137, 0.05), transparent),
                        radial-gradient(circle at bottom left, rgba(75, 56, 179, 0.05), transparent);
            position: relative;
        }
        .hero-badge {
            background: rgba(60, 176, 137, 0.1);
            color: var(--primary);
            padding: 8px 16px;
            border-radius: 100px;
            font-weight: 700;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            margin-bottom: 24px;
        }
        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            line-height: 1.1;
            letter-spacing: -0.04em;
            margin-bottom: 24px;
        }
        .hero-title span {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-desc {
            font-size: 1.15rem;
            color: var(--gray);
            line-height: 1.6;
            margin-bottom: 40px;
            max-width: 600px;
        }

        .btn-primary-custom {
            background: var(--primary);
            color: white;
            padding: 16px 36px;
            border-radius: 100px;
            font-weight: 700;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 15px 30px rgba(60, 176, 137, 0.2);
        }
        .btn-primary-custom:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(60, 176, 137, 0.3);
            color: white;
        }
        .btn-outline-custom {
            border: 2px solid #e2e8f0;
            padding: 14px 36px;
            border-radius: 100px;
            font-weight: 700;
            color: var(--dark);
            transition: all 0.3s ease;
        }
        .btn-outline-custom:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: transparent;
            transform: translateY(-3px);
        }

        .hero-image-wrapper {
            position: relative;
            z-index: 1;
        }
        .hero-image-card {
            background: white;
            border-radius: 30px;
            padding: 10px;
            box-shadow: 0 50px 100px -20px rgba(0,0,0,0.12), 0 30px 60px -30px rgba(0,0,0,0.15);
        }
        .floating-badge {
            position: absolute;
            background: white;
            padding: 15px 20px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 2;
            animation: float 6s ease-in-out infinite;
        }
        .badge-1 { top: 10%; right: -20px; }
        .badge-2 { bottom: 15%; left: -30px; animation-delay: -3s; }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* Features */
        .section-tag {
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-weight: 800;
            font-size: 13px;
            margin-bottom: 16px;
            display: block;
        }
        .feature-card {
            padding: 50px 40px;
            border-radius: 32px;
            background: var(--white);
            border: 1px solid #f1f5f9;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-12px);
            border-color: var(--primary);
            box-shadow: 0 30px 60px rgba(0,0,0,0.05);
        }
        .feature-icon {
            width: 70px;
            height: 70px;
            background: var(--light);
            color: var(--primary);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }
        .feature-card:hover .feature-icon {
            background: var(--primary);
            color: white;
            transform: rotate(10deg);
        }

        /* Stats */
        .stats-section {
            background: var(--dark);
            padding: 100px 0;
            border-radius: 60px;
            margin: 0 20px;
            position: relative;
            overflow: hidden;
        }
        .stat-item h2 {
            color: white;
            font-size: 4rem;
            margin-bottom: 8px;
        }
        .stat-item p {
            color: rgba(255,255,255,0.5);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        /* Pricing */
        .pricing-card {
            background: white;
            border-radius: 40px;
            padding: 60px 45px;
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
        }
        .pricing-card.popular {
            border: 2px solid var(--primary);
            box-shadow: 0 40px 80px rgba(0,0,0,0.08);
            transform: scale(1.05);
            z-index: 2;
        }
        .pricing-card .price {
            font-size: 4rem;
            letter-spacing: -0.04em;
            color: var(--dark);
        }

        /* Footer */
        .site-footer {
            background: #08100e;
            padding: 100px 0 40px;
            color: white;
            margin-top: 100px;
        }
        .footer-logo {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .footer-link {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            transition: all 0.3s;
            margin-bottom: 12px;
            display: block;
        }
        .footer-link:hover {
            color: var(--primary);
            padding-left: 5px;
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbar-example">
    <?php include('includes/demo-banner.php'); ?>

    <nav class="navbar navbar-expand-lg navbar-landing fixed-top" id="navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="ri-rocket-fill text-primary" style="font-size: 28px;"></i>
                <span class="ms-2 fw-bold text-dark fs-20"><?php echo $siteName; ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <i class="ri-menu-line"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="#hero">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#plans">Pricing</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="<?php echo $_SESSION['role'] == 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>" class="btn btn-primary-custom py-2">My Dashboard</a>
                    <?php else: ?>
                        <a href="auth/login.php" class="text-dark fw-bold text-decoration-none">Login</a>
                        <a href="auth/register.php" class="btn btn-primary-custom py-2">Get Started</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <header class="hero-section" id="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-start">
                    <div class="animate__animated animate__fadeInLeft">
                        <div class="hero-badge"><i class="ri-sparkling-fill me-2"></i> Trusted by 10,000+ Teams</div>
                        <h1 class="hero-title">Launch Your SaaS <span>Faster & Smarter</span></h1>
                        <p class="hero-desc">The ultimate PHP foundation for founders who value time. Secure auth, global billing, and production-ready dashboards—fully documented and ready to deploy in minutes.</p>
                        
                        <div class="d-flex gap-3 mt-4">
                            <a href="auth/register.php" class="btn btn-primary-custom">Start Building Now</a>
                            <a href="#features" class="btn btn-outline-custom">View Features</a>
                        </div>

                        <div class="mt-5 d-flex align-items-center gap-3">
                            <div class="avatar-group d-flex">
                                <img src="assets/images/users/avatar-1.jpg" class="rounded-circle border border-3 border-white" style="width: 48px; height: 48px;">
                                <img src="assets/images/users/avatar-2.jpg" class="rounded-circle border border-3 border-white ms-n3" style="width: 48px; height: 48px;">
                                <img src="assets/images/users/avatar-3.jpg" class="rounded-circle border border-3 border-white ms-n3" style="width: 48px; height: 48px;">
                            </div>
                            <div class="text-muted fs-14">
                                <span class="fw-bold text-dark"><?php echo number_format($displayUsers); ?>+</span> founders shipped this week
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mt-lg-0 mt-5">
                    <div class="hero-image-wrapper animate__animated animate__fadeInRight animate__delay-1s">
                        <div class="floating-badge badge-1">
                            <div class="icon-sm bg-success-subtle text-success rounded-circle p-2"><i class="ri-funds-line"></i></div>
                            <div><div class="fw-bold text-dark">$42,910</div><div class="text-muted fs-11">MRR Reached</div></div>
                        </div>
                        <div class="floating-badge badge-2">
                            <div class="icon-sm bg-primary-subtle text-primary rounded-circle p-2"><i class="ri-user-add-line"></i></div>
                            <div><div class="fw-bold text-dark">+142</div><div class="text-muted fs-11">New users</div></div>
                        </div>
                        <div class="hero-image-card">
                            <img src="assets/images/hero-illustration.png" class="img-fluid rounded-4" alt="SaaS Dashboard">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="section py-5" id="features">
        <div class="container py-5">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-7">
                    <span class="section-tag">Core Features</span>
                    <h2 class="display-5 mb-4">Everything you need to launch and scale</h2>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="ri-shield-check-line"></i></div>
                        <h3>Enterprise-Grade Auth</h3>
                        <p class="text-muted">Production-ready authentication with multi-role support, advanced encryption, and secure session management designed for scale.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="ri-pulse-line"></i></div>
                        <h3>Insightful Analytics</h3>
                        <p class="text-muted">Monitor your growth with deep-dive analytics. Track users, revenue trends, and system health from a unified administrative command center.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="ri-global-line"></i></div>
                        <h3>Global Billing</h3>
                        <p class="text-muted">Seamless Stripe integration with support for recurring subscriptions, global currencies, and automated invoice generation.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container text-center">
            <div class="row g-5">
                <div class="col-md-4 stat-item">
                    <h2>99.9%</h2>
                    <p>Uptime Guaranteed</p>
                </div>
                <div class="col-md-4 stat-item">
                    <h2>4.9/5</h2>
                    <p>Developer Rating</p>
                </div>
                <div class="col-md-4 stat-item">
                    <h2>24/7</h2>
                    <p>Support System</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section py-5" id="plans">
        <div class="container py-5">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-7">
                    <span class="section-tag">Pricing Plans</span>
                    <h2 class="display-5 mb-4">Pricing that scales with you</h2>
                    <p class="text-muted fs-18">Start free and upgrade as you grow. No hidden fees.</p>
                </div>
            </div>

            <div class="row g-4 align-items-center">
                <?php
                $stmt = $pdo->query("SELECT * FROM plans ORDER BY price ASC");
                while($plan = $stmt->fetch()):
                    $isPopular = ($plan['id'] == 2 || stripos($plan['name'], 'Pro') !== false);
                ?>
                <div class="col-lg-4">
                    <div class="pricing-card <?php echo $isPopular ? 'popular' : ''; ?>">
                        <h5 class="text-primary mb-4"><?php echo $plan['name']; ?></h5>
                        <div class="price mb-4">$<?php echo number_format($plan['price'], 0); ?><span class="fs-18 text-muted fw-normal">/mo</span></div>
                        <ul class="list-unstyled text-start mb-5">
                            <?php 
                            $feats = json_decode($plan['features'], true) ?: explode(',', $plan['features']);
                            foreach($feats as $f): 
                            ?>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="ri-checkbox-circle-fill text-primary me-2 fs-20"></i> <?php echo trim($f); ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="auth/register.php" class="btn <?php echo $isPopular ? 'btn-primary-custom' : 'btn-outline-custom'; ?> w-100">Get Started</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="footer-logo">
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

    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        window.onscroll = function() {
            var navbar = document.getElementById("navbar");
            if (window.pageYOffset > 50) {
                navbar.classList.add("is-sticky");
            } else {
                navbar.classList.remove("is-sticky");
            }
        };
    </script>
</body>
</html>
