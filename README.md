# OrbitOS 🚀

OrbitOS is a premium **Multi-Tenant SaaS Task & User Management Platform** built with a robust **Modular Monolith** architecture. It is designed to scale and provide independent workspace environments for multiple organizations.

## ✨ Core Features

*   **Multi-Tenancy**: Complete isolation between company data using subdomains or smart session-based identification.
*   **RBAC (Role-Based Access Control)**: Granular permissions system with built-in roles (Administrator, Manager, User).
*   **Super Admin Portal**: A dedicated environment for platform owners to manage all tenants and global settings.
*   **Tenant Dashboard**: Real-time stats, activity tracking, and project overviews for every company.
*   **Task Management**: Comprehensive task lifecycle management with assignees, statuses, and due dates.
*   **Team Management**: Every company manages its own users and roles independently.

## 🛠️ Tech Stack

*   **Core**: Laravel 9+ (PHP 8.0)
*   **Architecture**: Modular Monolith (Independent modules for Auth, Tenant, Role, Task, User).
*   **Frontend**: Tailwind CSS 3.0, Alpine.js, Blade Components.
*   **Database**: MySQL / PostgreSQL with Global Scoping for data isolation.

## 🚀 Installation & Setup

1.  Clone the repository.
2.  Run `composer install`.
3.  Configure your `.env` file (Database, App Domain).
4.  Run migrations and seeders:
    ```bash
    php artisan migrate
    php artisan db:seed --class=PermissionSeeder
    ```
5.  Start the server:
    ```bash
    php artisan serve
    ```

---
Built with 🚀 by **Om Prakash Kumar**
