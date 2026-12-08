# TeamBoard

**Design and Implementation of a Lightweight Internal Announcement, Employee Directory, and Document Sharing System Using Laravel**

TeamBoard is a private, role-based internal employee intranet built for the **Intranet Systems Development** university course. It centralises staff profiles, organisational announcements, and protected document sharing behind authenticated access.

---

## Table of Contents

1. [Project Objectives](#project-objectives)
2. [Technology Stack](#technology-stack)
3. [Core Modules & Features](#core-modules--features)
4. [Database Schema](#database-schema)
5. [Project Structure](#project-structure)
6. [Security Architecture](#security-architecture)
7. [Local Setup Instructions](#local-setup-instructions)
8. [Default Test Accounts](#default-test-accounts)
9. [Running Tests](#running-tests)
10. [5-Member GitHub Collaboration Workflow](#5-member-github-collaboration-workflow)

---

## Project Objectives

- Restrict access strictly to authenticated, active employees (private intranet—no public registration).
- Provide a centralised, searchable **Employee Directory** with department filtering.
- Enable administrators to publish, edit, categorise, and highlight **Internal Announcements**.
- Allow authenticated staff to upload, browse, and securely download **Shared Documents**.
- Integrate key organisational metrics, recent updates, and cross-module **Global Search** on a unified **Dashboard**.
- Enforce server-side role-based access control (`Administrator` vs `Employee`).

---

## Technology Stack

| Layer | Technology |
| :--- | :--- |
| **Backend** | PHP 8.3+, Laravel 13 |
| **Database** | MySQL (via XAMPP / phpMyAdmin) |
| **Frontend** | HTML5, CSS3, JavaScript, Bootstrap 5.3, Bootstrap Icons |
| **Package Management** | Composer, Node.js & npm |
| **Version Control** | Git & GitHub (`https://github.com/Nkemal26/Teamboard`) |

---

## Core Modules & Features

### 1. Authentication & User Management
- Split-panel login page (`/login`) with email/password validation, "Keep me signed in", and password visibility toggle.
- Active-account enforcement: deactivated users (`is_active = false`) are blocked from signing in.
- Session ID regeneration on login and full session/CSRF token invalidation on logout.
- Self-service **My Profile** (`/profile`) for updating name and password (verifies current password).
- **Admin User Management** (`/admin/users`) to search, filter, create, edit, and activate/deactivate accounts—with safeguards preventing admins from demoting or deactivating themselves.

### 2. Employee Directory & Department Management
- **Employee Directory** (`/employees`) showing active staff cards with optional profile photos or generated initials, employee ID (`employee_code`), department, job title, email, and office location.
- Search by name, employee ID, or job title, plus filter by department.
- Individual **Employee Profile** view (`/employees/{id}`).
- Admin-only creation, editing, and deactivation of employee profiles (`/employees/create`, `/employees/{id}/edit`).
- **Department Management** (`/admin/departments`) with employee counts and safe delete checks.

### 3. Internal Announcement System
- Categorised notice board (`/announcements`) across five categories: *General Notices*, *Academic Announcements*, *Staff Meetings*, *Administrative Notices*, and *Events*.
- Priority ordering displaying **Important** notices first with highlighted badges and borders.
- Search by title/content and filter by category.
- Admin-only creation, editing, and deletion enforced on the server via middleware.

### 4. Document Sharing & Management
- Centralised **Document Library** (`/documents`) organised into categories (*Policies & Handbooks*, *Academic Resources*, *Forms & Templates*, *Meeting Minutes*, *Reports*).
- Supports `PDF`, `DOC`, `DOCX`, `XLS`, `XLSX`, `PPT`, and `PPTX` uploads up to 10 MB with colour-coded file-type icons.
- Private storage under `storage/app/private/documents/` (never exposed via `public/` URLs).
- Authenticated streaming downloads (`/documents/{id}/download`) and server-enforced delete permissions (Admin or original uploader only).

### 5. Integrated Dashboard & Global Search
- **Dashboard** (`/`) displaying a personalised welcome banner, 4 live KPI cards (Active Employees, Departments, Announcements, Shared Documents), quick navigation links, the 5 latest announcements, and the 5 most recent documents.
- **Global Search** (`/search`) accessible from the navigation bar, searching employees, announcements, and documents with section filters.

---

## Database Schema

TeamBoard uses six primary relational MySQL tables managed through Laravel migrations:

- **`departments`**: `id`, `name` (unique), `code` (unique), `description`, `timestamps`
- **`users`**: `id`, `name`, `email` (unique), `password` (bcrypt), `role` (`admin` / `employee`), `is_active`, `department_id` (FK → `departments.id`, `nullOnDelete`), `employee_code` (unique), `job_title`, `phone`, `office_location`, `avatar_path`, `timestamps`
- **`announcement_categories`**: `id`, `name` (unique), `slug` (unique), `timestamps`
- **`announcements`**: `id`, `user_id` (FK → `users.id`, `cascadeOnDelete`), `category_id` (FK → `announcement_categories.id`, `restrictOnDelete`), `title`, `content`, `is_important`, `published_at`, `timestamps`
- **`document_categories`**: `id`, `name` (unique), `slug` (unique), `timestamps`
- **`documents`**: `id`, `user_id` (FK → `users.id`, `cascadeOnDelete`), `category_id` (FK → `document_categories.id`, `restrictOnDelete`), `title`, `description`, `file_path`, `original_name`, `mime_type`, `file_size`, `timestamps`

---

## Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── DepartmentController.php
│   │   │   └── UserController.php
│   │   ├── AnnouncementController.php
│   │   ├── AuthController.php
│   │   ├── DocumentController.php
│   │   ├── EmployeeController.php
│   │   ├── HomeController.php
│   │   ├── ProfileController.php
│   │   └── SearchController.php
│   └── Middleware/
│       └── EnsureUserIsAdmin.php
├── Models/
│   ├── Announcement.php
│   ├── AnnouncementCategory.php
│   ├── Department.php
│   ├── Document.php
│   ├── DocumentCategory.php
│   └── User.php
└── Providers/
    └── AppServiceProvider.php
database/
├── migrations/
└── seeders/
    └── DatabaseSeeder.php
resources/views/
├── admin/ (departments/, users/)
├── announcements/
├── auth/
├── documents/
├── employees/
├── layouts/app.blade.php
├── profile/
├── search/
└── home.blade.php
routes/web.php
tests/Feature/
├── ExampleTest.php
└── TeamBoardTest.php
```

---

## Security Architecture

- **Private Access:** `auth` middleware wraps all internal routes; unauthenticated visitors are redirected to `/login`.
- **Server-Side Role Enforcement:** `EnsureUserIsAdmin` middleware (`'admin'` alias in `bootstrap/app.php`) returns `403 Forbidden` when non-admins access administrative or announcement-publishing routes.
- **Password & Form Security:** Passwords are hashed with bcrypt; all state-changing forms enforce `@csrf` tokens; Blade `{{ ... }}` syntax prevents XSS.
- **Protected Uploads:** Documents and profile avatars are stored on Laravel's private `'local'` disk (`storage/app/private`) and served only through authenticated controller routes.
- **Environment Isolation:** `.env` is excluded via `.gitignore`; `.env.example` provides the safe MySQL configuration template.

---

## Local Setup Instructions

### 1. Prerequisites
Ensure **PHP 8.2+** (with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`), **Composer**, **Git**, and **XAMPP** (Apache + MySQL) are installed.

### 2. Create the MySQL Database
1. Start **Apache** and **MySQL** in the **XAMPP Control Panel**.
2. Open `http://localhost/phpmyadmin`.
3. Create a new database named **`teamboard`** with collation `utf8mb4_unicode_ci`.

### 3. Clone & Install
```powershell
git clone https://github.com/Nkemal26/Teamboard.git
cd Teamboard
composer install
Copy-Item .env.example .env
php artisan key:generate
```
*(If your local MySQL `root` user has a password, add it to `DB_PASSWORD=` inside `.env`.)*

### 4. Migrate, Seed & Run
```powershell
php artisan config:clear
php artisan migrate:fresh --seed
php artisan serve
```
Visit **`http://127.0.0.1:8000`** *(or run `php artisan serve --port=8080` if port `8000` is occupied)*.

---

## Default Test Accounts

All seeded accounts use the password **`password`**:

| Name | Role | Department | Email |
| :--- | :--- | :--- | :--- |
| System Administrator | `admin` | Information Technology | `admin@teamboard.local` |
| Test Employee | `employee` | Academic Affairs | `employee@teamboard.local` |
| Sarah Johnson | `employee` | Human Resources | `sarah.hr@teamboard.local` |
| David Chen | `employee` | Finance & Administration | `david.fin@teamboard.local` |

---

## Running Tests

Automated feature tests (`tests/Feature/ExampleTest.php` and `tests/Feature/TeamBoardTest.php`) cover authentication redirects, inactive user blocking, `403` role enforcement, announcement publishing, private document upload/download/delete permissions, dashboard rendering, and global search:

```powershell
php artisan test
```

---

## 5-Member GitHub Collaboration Workflow

| Member | Branch | Responsibility |
| :--- | :--- | :--- |
| **Member 1 (Lead)** | `main` / `feature/dashboard-search` | Foundation, Layout, Dashboard, Global Search, PR Reviews & Integration |
| **Member 2** | `feature/auth-users` | Authentication, Role Middleware, Profile & Admin User Management |
| **Member 3** | `feature/employee-directory` | Departments, Employee Directory, Search/Filters & Private Avatars |
| **Member 4** | `feature/announcements` | Announcement Categories, Notice Board & Priority Highlighting |
| **Member 5** | `feature/documents` | Document Categories, File Validation & Private Storage Downloads |

Teammates pull the latest `main`, develop on their own `feature/...` branch, test locally, and submit a **Pull Request** on GitHub before merging into `main`.