<?php
require_once('../config/db.php');
require_once('../includes/functions.php');

$siteName = get_setting($pdo, 'site_name', 'SaaSStarter');
?>
<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
<head>
    <meta charset="utf-8" />
    <title>Forgot Password | <?php echo $siteName; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="<?php echo $siteName; ?> - Professional SaaS Starter" name="description" />
    <link rel="shortcut icon" href="../assets/images/favicon.ico">

    <!-- Bootstrap Css -->
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="../assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="../assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="../assets/css/custom.min.css" rel="stylesheet" type="text/css" />
    <style>
        body {
            background-color: #f4f7f6;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            margin: 0;
        }
        .auth-container {
            background: #fff;
            border-radius: 2rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
            overflow: hidden;
            max-width: 500px;
            width: 95%;
            padding: 3rem;
        }
        .auth-logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: #f2994a;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-primary-custom {
            background-color: #f2994a;
            border: none;
            padding: 0.8rem;
            font-weight: 600;
            border-radius: 0.8rem;
            transition: all 0.3s;
        }
        .btn-primary-custom:hover {
            background-color: #e08836;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(242, 153, 74, 0.2);
        }
        .form-control {
            border-radius: 0.8rem;
            padding: 0.75rem 1rem;
            border: 1px solid #e1e8e6;
        }
        .icon-box {
            width: 80px;
            height: 80px;
            background: rgba(242, 153, 74, 0.1);
            color: #f2994a;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="text-center">
            <a href="../index.php" class="auth-logo text-decoration-none">
                <i class="ri-rocket-fill me-2"></i> <?php echo $siteName; ?>
            </a>
            
            <div class="icon-box">
                <i class="ri-lock-password-line"></i>
            </div>
            
            <h2 class="fw-bold text-dark mb-1">Forgot Password?</h2>
            <p class="text-muted mb-4">No worries, we'll send you reset instructions.</p>

            <form action="forgot-password.php" method="POST" class="text-start">
                <div class="mb-4">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
                </div>

                <button class="btn btn-primary-custom w-100 text-white mb-4" type="submit">Reset Password</button>
            </form>

            <p class="mb-0 text-muted"><i class="ri-arrow-left-line me-1"></i> Back to <a href="login.php" class="text-primary fw-bold text-decoration-none">Sign In</a></p>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
