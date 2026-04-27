<?php
/**
 * Welcome Email Template
 * Variables: $userName, $siteName, $loginUrl
 */
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Inter', sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f7ff; }
        .container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .header { background: linear-gradient(135deg, #4b38b3 0%, #6d59e0 100%); padding: 40px 20px; text-align: center; color: white; }
        .content { padding: 40px 30px; }
        .footer { padding: 20px; text-align: center; font-size: 12px; color: #888; background: #f9f9f9; }
        .btn { display: inline-block; padding: 12px 30px; background: #4b38b3; color: white !important; text-decoration: none; border-radius: 50px; font-weight: bold; margin-top: 20px; }
        h1 { margin: 0; font-size: 24px; }
        p { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to <?php echo $siteName ?? 'SaaSStarter'; ?>!</h1>
        </div>
        <div class="content">
            <p>Hi <?php echo $userName ?? 'Builder'; ?>,</p>
            <p>We're thrilled to have you on board! You've just taken the first step towards building something amazing.</p>
            <p>Your account is now ready. You can log in to your dashboard to start exploring our features, managing your projects, and scaling your business.</p>
            <center>
                <a href="<?php echo $loginUrl ?? '#'; ?>" class="btn">Get Started Now</a>
            </center>
            <p style="margin-top: 30px;">If you have any questions, feel free to reply to this email. Our support team is always here to help.</p>
            <p>Best regards,<br>The <?php echo $siteName ?? 'SaaSStarter'; ?> Team</p>
        </div>
        <div class="footer">
            &copy; <?php echo date('Y'); ?> <?php echo $siteName ?? 'SaaSStarter'; ?>. All rights reserved.<br>
            123 Innovation Drive, Tech City, TC 54321
        </div>
    </div>
</body>
</html>
