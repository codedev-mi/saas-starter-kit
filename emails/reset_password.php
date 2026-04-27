<?php
/**
 * Password Reset Email Template
 * Variables: $userName, $resetUrl, $siteName
 */
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Inter', sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f7ff; }
        .container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .header { background: #f06548; padding: 30px 20px; text-align: center; color: white; }
        .content { padding: 40px 30px; }
        .footer { padding: 20px; text-align: center; font-size: 12px; color: #888; background: #f9f9f9; }
        .btn { display: inline-block; padding: 12px 30px; background: #f06548; color: white !important; text-decoration: none; border-radius: 50px; font-weight: bold; margin-top: 20px; }
        h2 { margin: 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Reset Your Password</h2>
        </div>
        <div class="content">
            <p>Hi <?php echo $userName ?? 'User'; ?>,</p>
            <p>We received a request to reset the password for your account associated with this email address.</p>
            <p>If you didn't make this request, you can safely ignore this email. Otherwise, you can reset your password using the button below:</p>
            <center>
                <a href="<?php echo $resetUrl ?? '#'; ?>" class="btn">Reset Password</a>
            </center>
            <p style="margin-top: 30px; font-size: 13px; color: #666;">This link will expire in 1 hour for security reasons.</p>
            <p>Stay secure,<br>The <?php echo $siteName ?? 'SaaSStarter'; ?> Team</p>
        </div>
        <div class="footer">
            &copy; <?php echo date('Y'); ?> <?php echo $siteName ?? 'SaaSStarter'; ?>. All rights reserved.
        </div>
    </div>
</body>
</html>
