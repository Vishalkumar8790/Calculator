# Enterprise-Level Calculator Tools CMS Architecture

## 1. Full Project Architecture

### Platform
- Laravel 11 application
- Blade front-end themes with theme switching via `igaster/laravel-theme`
- Dynamic admin panel and user panel
- Spatie Permissions for roles and permissions
- Astrotomic Translatable for multi-language content
- Sanctum for API token support
- Media management via Spatie MediaLibrary
- Caching, search, analytics, and visitor tracking with existing packages

### Key Modules
- Super Admin Panel
- User Panel
- Tools Management
- Calculator Builder
- Pages & Policies
- Blog & SEO
- Reviews & Ratings
- Security & Roles
- Subscription & Revenue
- Ads & Translation
- Notifications & Support
- Backup & File Manager

## 2. Full Folder Structure

Root structure is already a Laravel app with these major directories:

- `app/`
  - `Http/Controllers/Admin/`
  - `Models/`
  - `Traits/`
  - `Repositories/`
  - `Components/`
  - `Helpers/`
  - `Tools/`
  - `Widgets/`
- `bootstrap/`
- `config/`
- `database/`
  - `migrations/`
  - `seeders/`
- `public/`
- `resources/`
  - `themes/`
  - `lang/`
- `routes/`
- `tests/`

### Enterprise extension structure
- `app/Http/Controllers/User/`
- `app/Http/Controllers/Admin/AnalyticsController.php`
- `app/Http/Controllers/Admin/ReviewController.php`
- `app/Http/Controllers/Admin/SeoController.php`
- `app/Http/Controllers/Admin/NotificationController.php`
- `app/Http/Controllers/Admin/SupportTicketController.php`
- `app/Http/Controllers/Admin/ApiKeyController.php`
- `app/Http/Controllers/Admin/SecurityController.php`
- `app/Http/Controllers/Admin/BackupController.php`
- `app/Models/Calculator.php`
- `app/Models/Review.php`
- `app/Models/Rating.php`
- `app/Models/Subscription.php`
- `app/Models/Referral.php`
- `app/Models/Ticket.php`
- `app/Models/Notification.php`

## 3. Full Database.sql

Generated and saved in `Database.sql` at project root.
Contains enterprise-level schema for:
- `users`, `admins`, `roles`, `permissions`
- `categories`, `tools`, `calculators`, `blogs`, `pages`, `faqs`
- `reviews`, `ratings`, `subscriptions`, `wallets`, `transactions`
- `tickets`, `notifications`, `activity_logs`, `audit_logs`, `security_logs`
- `seo_settings`, `site_settings`, `media`

## 4. Admin Panel Navigation

### Primary sections
- Dashboard
- Calculators
- Tools Management
- Categories
- Pages & Policies
- Users
- Reviews
- SEO
- Blog
- AI Settings
- Revenue
- Ads
- Translation
- API Settings
- Security
- Settings
- Notifications
- Support Tickets
- Analytics
- Activity Logs
- Backup Manager
- File Manager
- Referral System
- Subscription Management
- Wallet Management

### Super Admin utilities
- Role Management
- Permission Management
- Admin/Sub-Admin/Staff Management
- Activity Logs
- Login History
- Admin Session Monitor
- Global Search
- Dark/Light Mode
- System Health
- Server & DB monitor
- Maintenance Mode
- Backup/Restore
- Audit Trail
- IP Whitelist/Blocklist
- API Access Control
- User Impersonation
- Security Alerts
- Data Export/Import
- Cache Management
- Theme Control
- SMTP & License Management
- Cron and Scheduler Control
- Multi-language Control

## 5. User Panel Navigation

- Dashboard
- Profile
- My Calculations
- Favorite Tools
- Calculation History
- Saved Results
- Downloads
- Notifications
- Support Tickets
- Security Settings
- Subscription
- Wallet
- Referrals
- Usage Analytics
- Account Settings

## 6. Tools Management Navigation

- Tools List
- Add Tool
- Edit Tool
- Clone Tool
- Import Tool
- Export Tool
- Enable / Disable Tool
- Feature / Popular / Trending Badges
- Schedule / Archive Tool
- Tool Categories
- Tool Properties
- Tool Templates
- FAQ Section
- SEO Settings
- Schema Markup
- API Access

## 7. Calculator Builder Flow

1. Admin creates Calculator entity
2. Define category, slug, title, description, formula and metadata
3. Add dynamic input fields
4. Add output fields and result templates
5. Add help content, FAQ, schema, SEO data
6. Configure access, translation, schedule and publish status
7. Preview calculator
8. Save and publish
9. User accesses calculator from frontend or embed code

## 8. Database Relationships

- `users` -> `user_profiles` (1:1)
- `users` -> `transactions` (1:N)
- `users` -> `subscriptions` (1:N)
- `users` -> `tickets` (1:N)
- `users` -> `notifications` (1:N)
- `users` -> `reviews` (1:N)
- `tools` -> `tool_translations` (1:N)
- `tools` -> `tool_properties` (1:N)
- `tools` -> `tool_fields` (1:N)
- `tools` -> `tool_results` (1:N)
- `tools` -> `categories` via `tool_categories` / `catables`
- `pages` -> `page_translations` (1:N)
- `blog_categories` -> `blog_category_translations` (1:N)
- `blog_tags` -> `blog_tag_translations` (1:N)
- `blogs` -> `blog_taggables` (N:M polymorphic)
- `reviews` -> `ratings` (1:N)
- `activity_logs`, `audit_logs`, `security_logs` -> `users` (nullable)

## 9. CRUD Flow

- Admin pages: create/read/update/delete via controller actions
- Tools: create/edit/status/bulk operations
- Categories: hierarchical category CRUD with type-based filtering
- Calculators: full builder create/edit/publish/delete
- Blog: category, tag, post CRUD, drafts, schedules
- Users: manage roles, suspend, delete, restore
- Reviews: approve/reject, reply, spam detection
- Settings: dynamic site, SEO, AI, payment, email, security settings
- Notifications: create, list, mark read
- Tickets: create, reply, assign, close

## 10. Security Flow

- Role-based access control via `spatie/laravel-permission`
- 2FA via `pragmarx/google2fa-laravel`
- IP whitelist/blocklist support
- Login history and session monitor
- audit logs and security logs for sensitive operations
- request throttling and brute-force protection via middleware
- Content validation on every CRUD form
- Media upload sanitization and file type filtering
- HTTPS enforcement for production

## 11. Authentication Flow

- User registration / login / email verification
- Admin login with separate admin dashboard
- Social login support via Laravel Socialite
- Password reset flow with secure tokens
- API token auth via Laravel Sanctum
- 2FA enable/disable and emergency backup codes
- Session tracking for active logins

## 12. Role Permission Flow

- Roles assigned to users and admins
- Permissions stored in `permissions` table
- Role-permission mapping via `role_has_permissions`
- User-role mapping via `model_has_roles`
- User-permission mapping via `model_has_permissions`
- Permission gates on admin routes using `->can(...)`
- Separate admin roles for Super Admin, Admin, Sub Admin, Staff
- Multi-level access control for feature gating

## 13. Scalability Plan

- Use database indexes on foreign keys and searchable columns
- Use JSON fields for flexible tool settings, SEO schema, notifications payload
- Separate read/write concerns via caching for settings and menus
- Keep media assets on S3 or CDN via Flysystem
- Horizontal scaling by making app stateless where possible
- Use queue workers for email, backups, analytics ingestion
- Rate limiting for API and AI endpoints
- Use DB partitioning for logs and audit tables if volume grows
- Optimize queries with eager loading and search indices

## 14. Deployment Ready Architecture

- Environment-driven config with `.env`
- Production-ready build using Vite asset pipeline
- HTTPS + HSTS + secure cookies
- Database backups and restore from admin UI
- Cache, queue, and scheduler configured
- Health endpoints for monitoring server and database status
- Use `config:cache`, `route:cache`, `view:cache` in deployment
- S3 / cloud storage support for media
- SMTP and payment gateway settings fully dynamic from admin
- Multi-language support for global hosting

---

## Next Steps
1. Use the generated `Database.sql` to create the enterprise schema.
2. Add missing controllers, models and migrations for reviews, tickets, subscriptions, referrals, security logs, and AI settings.
3. Build admin blade views and user-panel pages aligned with the navigation map.
4. Extend existing `routes/admin.php` and `routes/web.php` to include the new modules.
5. Seed default roles, permissions, categories and tools.

This repository already contains a strong foundation for a dynamic tools CMS; the generated schema and architecture provide a production-ready blueprint to complete the enterprise-level implementation.
