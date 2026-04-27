<?php

/**
 * Checks if a user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Redirects if user is not logged in
 */
function redirect_if_not_logged_in() {
    if (!is_logged_in()) {
        header("Location: " . BASE_URL . "auth/login.php");
        exit;
    }
}

/**
 * Redirects if user is not an admin
 */
function redirect_if_not_admin() {
    if ($_SESSION['role'] !== 'admin') {
        header("Location: " . BASE_URL . "user/dashboard.php");
        exit;
    }
}

/**
 * Displays a bootstrap alert message
 */
function display_alert($msg, $type = 'success') {
    if ($msg) {
        echo '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
                ' . htmlspecialchars($msg) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}

/**
 * Formats a date for display
 */
function format_date($date, $format = 'd M, Y') {
    return date($format, strtotime($date));
}

/**
 * Formats a currency amount
 */
function format_currency($amount, $symbol = '$') {
    return $symbol . number_format($amount, 2);
}

/**
 * Logs a user activity
 */
function log_activity($pdo, $user_id, $action, $details = '') {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
    return $stmt->execute([$user_id, $action, $details]);
}

/**
 * Gets a site setting by key
 */
function get_setting($pdo, $key, $default = '') {
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $val = $stmt->fetchColumn();
        return $val !== false ? $val : $default;
    } catch (Exception $e) {
        return $default;
    }
}

/**
 * Renders Bootstrap pagination links
 */
function render_pagination($total_pages, $current_page, $base_url_params = '') {
    if ($total_pages <= 1) return;

    echo '<nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination pagination-separated justify-content-center mb-0">';
    
    // Previous Link
    $prev_class = ($current_page <= 1) ? 'disabled' : '';
    $prev_url = $prev_class ? '#' : '?' . $base_url_params . 'page=' . ($current_page - 1);
    echo '<li class="page-item ' . $prev_class . '">
            <a class="page-link" href="' . $prev_url . '" aria-label="Previous">
                <i class="ri-arrow-left-s-line"></i>
            </a>
          </li>';

    // Page Numbers
    for ($i = 1; $i <= $total_pages; $i++) {
        $active_class = ($i == $current_page) ? 'active' : '';
        echo '<li class="page-item ' . $active_class . '">
                <a class="page-link" href="?' . $base_url_params . 'page=' . $i . '">' . $i . '</a>
              </li>';
    }

    // Next Link
    $next_class = ($current_page >= $total_pages) ? 'disabled' : '';
    $next_url = $next_class ? '#' : '?' . $base_url_params . 'page=' . ($current_page + 1);
    echo '<li class="page-item ' . $next_class . '">
            <a class="page-link" href="' . $next_url . '" aria-label="Next">
                <i class="ri-arrow-right-s-line"></i>
            </a>
          </li>';

    echo '  </ul>
          </nav>';
}
?>
