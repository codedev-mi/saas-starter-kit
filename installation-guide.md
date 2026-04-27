# 🛠️ SaaS Starter Kit - Professional Installation Guide

This guide ensures your application is set up correctly for both local development and production environments.

---

## 📋 Prerequisites
Confirm your environment meets these standards before proceeding:
- **PHP Version**: 8.0 or higher.
- **Web Server**: Apache, Nginx, or local tools like XAMPP, WAMP, Load, or Laragon.
- **Database**: MySQL 5.7+ or MariaDB 10.4+.
- **PHP Extensions**: `pdo_mysql`, `curl`, `json`, `mbstring`.

---

## ⚡ Step-By-Step Setup

### Phase 1: Database Initialization
1.  **Create Database**: Log into PHPMyAdmin (or your preferred DB tool) and create a new database called `saas_starter_kit`.
2.  **Import Schema**: Locate `database.sql` in the root folder and import it into your new database. 
    - *Note: This will populate the base tables and create the default admin user.*
3.  **Optional Demo Data**: If you want to see a full dashboard immediately, you can also import `demo-data.sql` (if provided).

### Phase 2: Core Configuration
1.  Navigate to `config/db.php`.
2.  **Database Link**: Update your connection details:
    ```php
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', 'your_password'); // Leave empty for default XAMPP
    define('DB_NAME', 'saas_starter_kit');
    ```
3.  **URL Mapping**: The `BASE_URL` is automatically detected, but ensure your folder permissions allow the server to read the directory.

### Phase 3: Activating Stripe (Optional)
This kit works out-of-the-box in **Mock Mode** for testing. To enable real payments:
1.  Go to the **Admin Dashboard > Settings**.
2.  Enter your **Stripe Publishable Key** and **Secret Key**.
3.  Set your desired **Currency Symbol** (e.g., $, €, £).
4.  Alternatively, you can hardcode them in `config/stripe_config.php`.

---

## 🔑 Initial Access Control
| Page | Path | Default Login |
| :--- | :--- | :--- |
| **Landing Page** | `/index.php` | N/A |
| **Login Portal** | `/auth/login.php` | `admin@example.com` / `admin123` |

---

## 🛡️ Production Deployment Checklist
Before you take your SaaS live, satisfy these security requirements:
1.  **Change Admin Password**: Log in as admin and update your password immediately.
2.  **Delete Script Files**: Remove any `.sql` files from your server root once installation is complete.
3.  **Enable HTTPS**: Ensure your server is served over SSL to protect user session cookies.
4.  **SMTP Configuration**: Set up a real SMTP service in `includes/functions.php` to handle transactional emails reliably.

---

© 2026 High-Performance SaaS Installation Workflow.
