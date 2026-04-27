<?php
$pageTitle = "My Profile";
require_once('../includes/header.php');
require_once('../includes/sidebar.php');

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = $_POST['name'];
        
        // Handle Avatar Upload
        $avatar = $currentUser['avatar'];
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['avatar']['tmp_name'];
            $fileName = $_FILES['avatar']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $newFileName = $user_id . '_' . time() . '.' . $fileExtension;
            $uploadPath = '../assets/images/users/' . $newFileName;
            
            if (move_uploaded_file($fileTmpPath, $uploadPath)) {
                $avatar = $newFileName;
            }
        }

        $stmt = $pdo->prepare("UPDATE users SET name = ?, avatar = ? WHERE id = ?");
        if ($stmt->execute([$name, $avatar, $user_id])) {
            $success_msg = "Profile updated successfully!";
            $_SESSION['name'] = $name;
            $currentUser['name'] = $name;
            $currentUser['avatar'] = $avatar;
            log_activity($pdo, $user_id, 'profile_update', "Updated name and/or avatar");
        } else {
            $error_msg = "Failed to update profile.";
        }
    } elseif (isset($_POST['change_password'])) {
        $old_pass = $_POST['old_password'];
        $new_pass = $_POST['new_password'];
        $confirm_pass = $_POST['confirm_password'];

        if ($new_pass !== $confirm_pass) {
            $error_msg = "New passwords do not match!";
        } elseif (password_verify($old_pass, $currentUser['password'])) {
            $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($stmt->execute([$hashed_pass, $user_id])) {
                log_activity($pdo, $user_id, 'password_change', "Successfully changed account password");
                $success_msg = "Password changed successfully!";
            } else {
                $error_msg = "Failed to update password.";
            }
        } else {
            $error_msg = "Incorrect current password.";
        }
    }
}
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            
            <div class="row mb-4 align-items-center">
                <div class="col-sm-8">
                    <h3 class="fw-black mb-0 text-dark fs-24">Account Settings</h3>
                    <p class="text-muted mb-0">Manage your digital identity, update your security protocols, and customize your profile.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="p-5 rounded-top position-relative overflow-hidden" style="background: linear-gradient(135deg, #4b38b3 0%, #6d59e0 100%);">
                                <div class="position-absolute" style="top: -20px; right: -20px; opacity: 0.1;">
                                    <i class="ri-user-settings-line" style="font-size: 15rem;"></i>
                                </div>
                                <div class="d-flex align-items-center position-relative">
                                    <div class="flex-shrink-0">
                                        <div class="avatar-lg p-1 bg-white bg-opacity-25 rounded-circle">
                                            <img src="<?php echo BASE_URL; ?>assets/images/users/<?php echo $currentUser['avatar'] ?: 'avatar-1.jpg'; ?>" alt="" class="img-fluid rounded-circle border border-3 border-white shadow-lg">
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-4">
                                        <h2 class="text-white mb-1 fw-black"><?php echo htmlspecialchars($currentUser['name']); ?></h2>
                                        <div class="d-flex align-items-center gap-3 mt-1">
                                            <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-20 px-3 py-2 rounded-pill">
                                                <i class="ri-shield-user-fill me-1"></i> <?php echo strtoupper($currentUser['role']); ?>
                                            </span>
                                            <span class="text-white text-opacity-75 fs-14">
                                                <i class="ri-mail-line me-1"></i> <?php echo htmlspecialchars($currentUser['email']); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-4">
                                <?php if($success_msg): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <?php echo $success_msg; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>
                                <?php if($error_msg): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <?php echo $error_msg; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>

                                <!-- Tabs -->
                                <ul class="nav nav-tabs nav-tabs-custom border-bottom-0" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#personalDetails" role="tab">
                                            <i class="ri-user-settings-line me-1"></i> Personal Details
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#changePassword" role="tab">
                                            <i class="ri-lock-password-line me-1"></i> Change Password
                                        </a>
                                    </li>
                                </ul>

                                <div class="tab-content text-muted mt-4">
                                    <div class="tab-pane active" id="personalDetails" role="tabpanel">
                                        <form action="profile.php" method="POST" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="mb-3">
                                                        <label for="name" class="form-label">Name</label>
                                                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($currentUser['name']); ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="mb-3">
                                                        <label for="email" class="form-label">Email Address</label>
                                                        <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($currentUser['email']); ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label for="avatar" class="form-label">Profile Picture</label>
                                                        <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 text-end">
                                                    <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="tab-pane" id="changePassword" role="tabpanel">
                                        <form action="profile.php" method="POST">
                                            <div class="row g-2">
                                                <div class="col-lg-4">
                                                    <div>
                                                        <label for="old_password" class="form-label">Old Password*</label>
                                                        <input type="password" class="form-control" id="old_password" name="old_password" placeholder="Enter current password" required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div>
                                                        <label for="new_password" class="form-label">New Password*</label>
                                                        <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter new password" required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div>
                                                        <label for="confirm_password" class="form-label">Confirm Password*</label>
                                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 text-end mt-3">
                                                    <button type="submit" name="change_password" class="btn btn-danger">Change Password</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

<?php require_once('../includes/footer.php'); ?>
