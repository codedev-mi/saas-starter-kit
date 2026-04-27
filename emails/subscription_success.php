<?php
/**
 * Subscription Success Email Template
 * Variables: $userName, $planName, $amount, $nextBillingDate, $siteName
 */
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Inter', sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f7ff; }
        .container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .header { background: #3cb089; padding: 30px 20px; text-align: center; color: white; }
        .content { padding: 40px 30px; }
        .order-summary { background: #f8faff; border-radius: 8px; padding: 20px; margin: 20px 0; }
        .footer { padding: 20px; text-align: center; font-size: 12px; color: #888; background: #f9f9f9; }
        .label { color: #888; font-size: 13px; }
        .value { font-weight: bold; float: right; }
        .clear { clear: both; }
        .line { border-bottom: 1px solid #eee; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Subscription Activated!</h2>
        </div>
        <div class="content">
            <p>Hi <?php echo $userName ?? 'Customer'; ?>,</p>
            <p>Great news! Your subscription to <?php echo $siteName ?? 'SaaSStarter'; ?> is now active. You have full access to all the features of your new plan.</p>
            
            <div class="order-summary">
                <h4 style="margin-top: 0;">Plan Summary</h4>
                <div class="line"></div>
                <div class="item">
                    <span class="label">Plan Name:</span>
                    <span class="value"><?php echo $planName ?? 'Pro Plan'; ?></span>
                    <div class="clear"></div>
                </div>
                <div class="item" style="margin-top: 10px;">
                    <span class="label">Amount Paid:</span>
                    <span class="value">$<?php echo $amount ?? '0.00'; ?></span>
                    <div class="clear"></div>
                </div>
                <div class="item" style="margin-top: 10px;">
                    <span class="label">Next Billing Date:</span>
                    <span class="value"><?php echo $nextBillingDate ?? 'N/A'; ?></span>
                    <div class="clear"></div>
                </div>
            </div>

            <p>You can manage your subscription and view invoices at any time from your billing page.</p>
            <p>Thank you for choosing us!</p>
            <p>Cheers,<br>The <?php echo $siteName ?? 'SaaSStarter'; ?> Team</p>
        </div>
        <div class="footer">
            &copy; <?php echo date('Y'); ?> <?php echo $siteName ?? 'SaaSStarter'; ?>. All rights reserved.
        </div>
    </div>
</body>
</html>
