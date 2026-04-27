<?php
require_once('../config/db.php');
require_once('../includes/functions.php');

$siteName = get_setting($pdo, 'site_name', 'SaaSStarter');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            
            log_activity($pdo, $user['id'], 'login', "User logged in to the system");

            if ($user['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../user/dashboard.php");
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
<head>
    <meta charset="utf-8" />
    <title>Sign In | <?php echo $siteName; ?></title>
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
        }
        .auth-container {
            background: #fff;
            border-radius: 2rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
            overflow: hidden;
            max-width: 1000px;
            width: 95%;
            display: flex;
        }
        .auth-form-side {
            padding: 3rem;
            flex: 1;
        }
        .auth-illustration-side {
            flex: 1;
            background: linear-gradient(135deg, #3cb089 0%, #2a8a6a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
        }
        .illustration-img {
            max-width: 100%;
            height: auto;
            z-index: 1;
        }
        .auth-logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: #3cb089;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
        }
        .btn-primary-custom {
            background-color: #3cb089;
            border: none;
            padding: 0.8rem;
            font-weight: 600;
            border-radius: 0.8rem;
            transition: all 0.3s;
        }
        .btn-primary-custom:hover {
            background-color: #2a8a6a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(60, 176, 137, 0.2);
        }
        .form-control {
            border-radius: 0.8rem;
            padding: 0.75rem 1rem;
            border: 1px solid #e1e8e6;
        }
        .form-control:focus {
            border-color: #3cb089;
            box-shadow: 0 0 0 0.2rem rgba(60, 176, 137, 0.1);
        }
        @media (max-width: 991px) {
            .auth-illustration-side {
                display: none;
            }
        }
    </style>
</head>
<body>
    <?php include('../includes/demo-banner.php'); ?>
    <div class="auth-container">
        <div class="auth-form-side">
            <a href="../index.php" class="auth-logo text-decoration-none">
                <i class="ri-rocket-fill me-2"></i> <?php echo $siteName; ?>
            </a>
            
            <h2 class="fw-bold text-dark mb-1">Access Your Console</h2>
            <p class="text-muted mb-4">Authenticate to manage your ecosystem and assets.</p>

            <?php if($error): ?>
                <div class="alert alert-danger border-0 bg-danger-subtle text-danger rounded-3" role="alert">
                    <i class="ri-error-warning-line me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="mt-2">
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com" required>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label fw-semibold" for="password-input">Password</label>
                        <a href="forgot-password.php" class="text-primary text-decoration-none small">Forgot?</a>
                    </div>
                    <div class="position-relative">
                        <input type="password" name="password" class="form-control" placeholder="••••••••" id="password-input" required>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" value="" id="auth-remember-check">
                    <label class="form-check-label text-muted" for="auth-remember-check">Remember for 30 days</label>
                </div>

                <button class="btn btn-primary-custom w-100 text-white mb-4" type="submit">Sign In</button>
            </form>

            <p class="text-center text-muted mb-0">Don't have an account? <a href="register.php" class="text-primary fw-bold text-decoration-none">Create one</a></p>
        </div>
        
        <div class="auth-illustration-side">
            <!-- Decorative blobs -->
            <div style="position: absolute; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; top: -50px; right: -50px;"></div>
            <div style="position: absolute; width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%; bottom: -30px; left: -30px;"></div>
            
            <div class="text-center">
                <img src="../assets/images/login-auth.png" alt="Auth Illustration" class="illustration-img mb-4">
                <h3 class="text-white fw-bold">Architecting the Future.</h3>
                <p class="text-white-50">Deploy production-ready solutions with the industry's most trusted PHP foundation.</p>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/libs/feather-icons/feather.min.js"></script>
    <script>
        feather.replace();
    </script>
</body>
</html>
