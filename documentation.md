# 📄 SaaS Starter Kit - Technical Reference Manual

Building on top of this kit is designed to be intuitive. This document explains the core logic and architecture to help you customize the platform for your specific business needs.

---

## 🏗️ 1. Architecture Overview
This is a modular **PHP-MySQL** application follows a standard directory-based organization. It uses a **procedural includes** pattern for UI sharing and a **Centralized Functions** pattern for business logic.

### Core Database System
- **PDO-Only**: All database interactions use PHP Data Objects (PDO) with prepared statements to ensure 100% protection against SQL Injection.
- **Foreign Key Constraints**: The database uses InnoDB with `ON DELETE CASCADE` for users, ensuring that when a user is deleted, their logs, notifications, and payments are cleaned up automatically.

---

## 🔐 2. Customizing Authentication
All auth logic resides in `/auth`.
- **Role Control**: Global roles are `admin` and `user`. You can extend this in the `users` table ENUM and update the session checks in `includes/functions.php`.
- **Session Security**: Sessions are initialized in `config/db.php`. We recommend forcing HTTPS on production for secure cookie handling.

---

## 📊 3. The Pagination Engine
The kit includes a standardized, Bootstrap-compliant pagination system.
- **Function**: `render_pagination($total_pages, $current_page)` found in `includes/functions.php`.
- **Standardization**: By default, all system tables are set to a **7-row limit** for a compact, clean UI. You can adjust this by changing the `$items_per_page` or `$limit` variable at the top of any admin/user page.

---

## 💳 4. Billing & Stripe Integration
Found in `/payments` and `/user/billing.php`.
- **Mock Mode**: If `STRIPE_SECRET_KEY` is not set or keeps its default value, the system triggers `checkout.php`'s mock branch, simulating a successful transaction locally for easy UI testing.
- **Real Mode**: Once Stripe keys are provided, it uses the **Stripe Checkout API**, redirecting users to a secure, hosted payment page.
- **Plan Logic**: Plans are fetched from the `plans` table. To add features like "Unlimited Export", add a boolean column to the `plans` table and check it in your application code.

---

## 📣 5. Activity Logging & Notifications
- **Audit Trails**: Every sensitive action (login, plan upgrade, user deletion) triggers `log_activity()`. Logs are viewable in the Admin Security section.
- **Global Broadcasts**: Admins can send "Mass Notifications" via the Dashboard. These are stored in the `notifications` table and displayed as unread alerts in the user dashboard.

---

## 🎨 6. UI & Custom Styling
- **CSS Framework**: Bootstrap 5 (modified).
- **Core Styles**: `/assets/css/app.min.css` (primary) and `/assets/css/custom.css` (override).
- **Icons**: Remix Icons library is imported via CDN in the header.

---

## 🔥 Scaling Advice
1.  **Environment Variables**: For production, move sensitive credentials from `config/db.php` to a real `.env` file using a library like `phpdotenv`.
2.  **Asset Minification**: Combine your custom CSS/JS into minified files if you plan to have high concurrent traffic.
3.  **Caching**: Implement Redis or Memcached if your user table grows beyond 10,000 active records.

---

© 2026 Developer Documentation - Professional SaaS Starter Kit.
