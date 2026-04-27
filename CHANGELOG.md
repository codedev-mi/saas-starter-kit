# Changelog

All notable changes to the SaaS Starter Kit will be documented in this file.

## [1.2.0] - 2026-03-13

### ✨ Added
- **Global Pagination Standardization**: All data tables across Admin and User panels now strictly follow a 7-row limit for a cleaner UI.
- **Mass Notification System**: Added a centralized broadcast engine in the Admin Dashboard to send system-wide alerts.
- **Improved Analytics**: Refined 7-day trend charts for Ecosystem Growth (Users) and Monetary Inflow (Revenue).
- **Pro-Series Documentation**: Completely rewritten `README.md`, `documentation.md`, and `installation-guide.md` with a premium brand voice.

### 🎨 Changed
- **Dashboard Layout Overhaul**: 
    - Moved 'Mass Notification' to a prominent side-column.
    - Repositioned 'Recent Users' to a full-width bottom section for better readability.
    - Improved card spacing and responsive margins across the entire dashboard.
- **Activity Feed Optimization**: Filtered the dashboard activity feed to exclusively highlight the 2 most recent login events for immediate security visibility.
- **UI Aesthetics**: Standardized alert styles, border-radii (1.25rem - 2rem), and typography across all management pages.

### 🛡️ Security
- **Hardened for Distribution**: 
    - Optimized database queries with PDO prepared statements.
- **License Renewal**: Updated legal documents to 2026.

### 🧹 Database
- **Cleanup Utility**: Implemented a database trimming logic to keep demo datasets light (max 15 entries per table) while preserving admin accounts.

---

## [1.1.0] - 2024-01-10
- Initial implementation of Stripe Checkout.
- Added Multi-role Authentication system.
- Basic Admin Dashboard with User Management.
