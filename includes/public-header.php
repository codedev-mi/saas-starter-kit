<?php
require_once('config/db.php');
require_once('includes/functions.php');

$siteName = get_setting($pdo, 'site_name', 'SaaSStarter');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title><?php echo $pageTitle ?? $siteName; ?> - Professional SaaS Starter</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            background: var(--white);
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
        }

        /* Navbar */
        .navbar-landing {
            padding: 20px 0;
            transition: all 0.3s ease;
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

        .btn-primary-custom {
            background: var(--primary);
            color: white;
            padding: 12px 28px;
            border-radius: 100px;
            font-weight: 700;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-primary-custom:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            color: white;
        }

        .page-header {
            padding: 150px 0 80px;
            background: var(--light);
            text-align: center;
        }
        .content-section {
            padding: 80px 0;
            line-height: 1.8;
            color: var(--gray);
        }
        .content-section h2, .content-section h3 {
            color: var(--dark);
            margin-top: 40px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include('includes/demo-banner.php'); ?>

    <nav class="navbar navbar-expand-lg navbar-landing fixed-top">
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
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#plans">Pricing</a></li>
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="<?php echo $_SESSION['role'] == 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>" class="btn btn-primary-custom">Dashboard</a>
                    <?php else: ?>
                        <a href="auth/login.php" class="text-dark fw-bold text-decoration-none">Login</a>
                        <a href="auth/register.php" class="btn btn-primary-custom">Get Started</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
