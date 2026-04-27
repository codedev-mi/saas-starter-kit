<?php
require_once('../config/db.php');
require_once('../includes/functions.php');

$siteName = get_setting($pdo, 'site_name', 'SaaSStarter');
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($name) && !empty($email) && !empty($password)) {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'user', 'active')");
            if ($stmt->execute([$name, $email, $hashed_password])) {
                $new_id = $pdo->lastInsertId();
                log_activity($pdo, $new_id, 'registration', "New user account created");
                $success = "Registration successful. You can now login.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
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
    <title>Sign Up | <?php echo $siteName; ?></title>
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
            max-width: 1000px;
            width: 95%;
            display: flex;
            min-height: 600px;
        }
        .auth-form-side {
            padding: 3rem;
            flex: 1;
        }
        .auth-illustration-side {
            flex: 1;
            background: linear-gradient(135deg, #4b38b3 0%, #302390 100%);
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
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));
        }
        .auth-logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: #4b38b3;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }
        .btn-primary-custom {
            background-color: #4b38b3;
            border: none;
            padding: 0.8rem;
            font-weight: 600;
            border-radius: 0.8rem;
            transition: all 0.3s;
        }
        .btn-primary-custom:hover {
            background-color: #302390;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(75, 56, 179, 0.2);
        }
        .form-control {
            border-radius: 0.8rem;
            padding: 0.75rem 1rem;
            border: 1px solid #e1e8e6;
        }
        .form-control:focus {
            border-color: #4b38b3;
            box-shadow: 0 0 0 0.2rem rgba(75, 56, 179, 0.1);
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
                <i class="ri-leaf-fill me-2"></i> <?php echo $siteName; ?>
            </a>
            
            <h2 class="fw-bold text-dark mb-1">Initialize Foundation</h2>
            <p class="text-muted mb-4">Establish your enterprise-ready infrastructure in seconds.</p>

            <?php if($error): ?>
                <div class="alert alert-danger border-0 bg-danger-subtle text-danger rounded-3" role="alert">
                    <i class="ri-error-warning-line me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success border-0 bg-success-subtle text-success rounded-3" role="alert">
                    <i class="ri-checkbox-circle-line me-2"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST" class="mt-2">
                <div class="mb-3">
                    <label for="full_name" class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="full_name" class="form-control" id="full_name" placeholder="John Doe" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="password-input">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" id="password-input" required>
                </div>

                <div class="mb-4 small text-muted">
                    By signing up, you agree to our <a href="#" class="text-primary">Terms of Service</a> and <a href="#" class="text-primary">Privacy Policy</a>.
                </div>

                <button class="btn btn-primary-custom w-100 text-white mb-4" type="submit">Sign Up</button>
            </form>

            <p class="text-center text-muted mb-0">Already have an account? <a href="login.php" class="text-primary fw-bold text-decoration-none">Sign In</a></p>
        </div>
        
        <div class="auth-illustration-side">
            <!-- Decorative blobs -->
            <div style="position: absolute; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; top: -50px; right: -50px;"></div>
            <div style="position: absolute; width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%; bottom: -30px; left: -30px;"></div>
            
            <div class="text-center">
                <img src="../assets/images/login-auth.png" alt="Auth Illustration" class="illustration-img mb-4" style="transform: scaleX(-1);">
                <h3 class="text-white fw-bold">Accelerate Your Trajectory.</h3>
                <p class="text-white-50">Integrate with the ecosystem trusted by world-class founders and engineering teams.</p>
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
