# 🚀 Premium PHP SaaS Starter Kit

[![PHP Version](https://img.shields.io/badge/php-%3E%3D%208.0-8892bf.svg)](https://php.net/)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE.txt)
[![Maintenance](https://img.shields.io/badge/Maintained%3F-yes-green.svg)](https://github.com/codedev-mi/saas-starter-kit/graphs/commit-activity)

**Launch your next big idea in minutes, not months.** This is a production-ready, feature-rich SaaS Boilerplate built with modern PHP, MySQL, and Bootstrap 5. It includes everything you need to start a subscription-based business.

---

## ✨ Key Features

### 🔐 Secure Authentication & Authorization
- **Multi-Role System**: Out-of-the-box support for Admins and regular Users.
- **Secure Sessions**: Built-in CSRF protection and BCRYPT password hashing.
- **Activity Tracking**: Comprehensive logs for every user action.

### 💳 Complete Billing & Subscriptions
- **Stripe Integration**: Ready-to-use Stripe Checkout integration.
- **Flexible Plans**: Manage Monthly/Yearly plans directly from the Admin Panel.
- **Grace Periods**: Automated handling of subscription expiration and access control.

### 📊 Powerful Admin Dashboard
- **Real-time Analytics**: Visualized revenue and user growth charts using Chart.js.
- **User Management**: Complete CRUD operations for managing your user base.
- **System Settings**: Global configuration for site-wide branding and behavior.

### 📱 Responsive User Dashboard
- **Metric Tiles**: At-a-glance view of important user statistics.
- **Profile Management**: Secure avatar uploads and profile customization.
- **Billing History**: Integrated transaction history and invoice access.

---

## 🛠️ Tech Stack

- **Backend**: PHP 8.1+ (Clean & Modular)
- **Database**: MySQL 8.0+
- **Frontend**: Bootstrap 5, Vanilla CSS, Vanilla JS
- **Payments**: Stripe API
- **Icons**: Remix Icons, Boxicons

---

## 📂 Project Structure

```bash
├── admin/              # Management Dashboard (Users, Subs, Revenue, Logs)
├── auth/               # Secure Login & Registration Logic
├── user/               # End-User Dashboard (Profile, Billing, Activity)
├── config/             # Centralized Database & Site settings
├── includes/           # Reusable UI Components & Global Functions
├── assets/             # CSS, JS, and Image assets
├── database.sql        # High-Performance MySQL Schema
└── .env.example        # Environment variable template
```

---

## 🚀 Quick Installation

1. **Clone the repository**:
   ```bash
   git clone https://github.com/codedev-mi/saas-starter-kit.git
   ```
2. **Database Setup**:
   - Create a new MySQL database.
   - Import `database.sql` to initialize the schema.
3. **Configuration**:
   - Copy `.env.example` to `.env`.
   - Update `config/db.php` with your database credentials.
4. **Run Local Server**:
   ```bash
   # Using PHP built-in server (optional)
   php -S localhost:8000
   ```

---

## 🔑 Default Credentials

| Account Type | Email | Password |
| :--- | :--- | :--- |
| **Administrator** | `admin@example.com` | `admin123` |
| **Standard User** | `user@example.com` | `admin123` |

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE.txt](LICENSE.txt) file for details.

---

Built with ❤️ by [codedev-mi](https://github.com/codedev-mi)
