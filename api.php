<?php
$pageTitle = "API Reference";
require_once('includes/public-header.php');
?>

<header class="page-header">
    <div class="container">
        <h1 class="display-4 fw-bold">API Reference</h1>
        <p class="lead text-muted">Integrate <?php echo $siteName; ?> into your existing applications.</p>
    </div>
</header>

<section class="content-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2>Authentication</h2>
                <p>All API requests must be authenticated with a Bearer Token. You can generate tokens in your User Dashboard.</p>
                
                <div class="bg-dark text-white p-4 rounded-4 my-4 font-monospace small">
                    Authorization: Bearer YOUR_API_KEY
                </div>

                <h3 class="mt-5">Endpoints</h3>
                <div class="table-responsive mt-4">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th>Endpoint</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge bg-success">GET</span></td>
                                <td><code>/v1/user</code></td>
                                <td>Retrieve current user profile details</td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-primary">POST</span></td>
                                <td><code>/v1/billing</code></td>
                                <td>Create a new billing session</td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-warning text-dark">PUT</span></td>
                                <td><code>/v1/settings</code></td>
                                <td>Update user account settings</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('includes/public-footer.php'); ?>
