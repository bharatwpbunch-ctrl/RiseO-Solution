# RiseO Solutions — Website & Custom CMS

> **Brand Tagline:** Build Your Brand. Accelerate Your Growth.  
> **Brand Message:** Modern Branding, Marketing & Digital Growth Agency.  
> **Target Audience:** Manufacturing, Engineering, Machinery, and B2B Leaders across India.

---

## 1. Project Overview

**RiseO Solutions** is a bespoke, enterprise-grade web application combining:
1. **Public Corporate Website:** High-performance, server-rendered HTML5 frontend optimized for technical SEO, fast page loading, and high-intent B2B conversion.
2. **Custom Admin CMS:** A secure, intuitive management portal (`/admin`) enabling non-technical staff to control site copy, blog articles, services, case studies, enquiries, and SEO metadata without editing code.

This platform is custom-built with **Laravel &amp; PHP**. It avoids third-party bloat, WordPress dependencies, Elementor, and prebuilt themes.

---

## 2. Technology Stack

- **Backend:** PHP 8.2+ / Laravel 12.x
- **Templating:** Laravel Blade (semantic components, zero unnecessary JS framework overhead)
- **Database:** MySQL 8+ (normalized schema, Eloquent ORM, foreign key integrity)
- **Frontend:** Vanilla HTML5, CSS3 Custom Properties (Design Tokens), lightweight Vanilla JavaScript
- **Typography:** Headings: *Manrope*, Body: *Inter*
- **Architecture:** Monolithic Laravel application with strictly separated Frontend and Admin interfaces

---

## 3. Brand Design System & Color Tokens

| Token Name | Hex Code | Visual Application |
|---|---|---|
| **Deep Teal** | `#073F40` | Structural headers, primary cards, corporate anchors |
| **Growth Green** | `#248C36` | Primary accents, conversion CTAs, interactive highlights |
| **Lime Green** | `#B4C92E` | Subtle highlight pills, micro-badges, dark-mode accents |
| **Digital Blue** | `#2583B7` | Secondary links, informational badges, tech accents |
| **Midnight Navy** | `#142B35` | High-contrast body copy and structural elements |
| **Dark Background** | `#07191D` | Immersive hero sections, footer, admin sidebar |
| **Soft Off-White** | `#F4F7F5` | Neutral card backdrops, subtle background contrast |
| **Pure White** | `#FFFFFF` | Core text on dark surfaces, clean content backgrounds |
| **Slate Grey** | `#68777B` | Secondary captions, metadata, borders |

---

## 4. Directory & Architectural Layout

```
RiseO Solutions/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Frontend/           # Public controllers (Home, About, Services, Blog, etc.)
│   │   │   └── Admin/              # CMS controllers (Auth\LoginController, DashboardController)
│   │   └── Middleware/
│   │       └── EnsureUserIsAdmin.php # Admin role & activity gatekeeper
│   └── Models/
│       ├── User.php                # Admin user model with RBAC methods
│       ├── Role.php                # System & custom roles
│       ├── Permission.php          # Granular module permissions
│       ├── ActivityLog.php         # Security & audit logging
│       └── Setting.php             # Key-value site settings & SEO defaults
├── database/
│   ├── migrations/                 # Foundation tables (users, roles, permissions, logs, settings)
│   └── seeders/                    # RoleSeeder, PermissionSeeder, AdminUserSeeder, SettingSeeder
├── public/
│   └── assets/
│       ├── css/
│       │   ├── variables.css       # RiseO design tokens & scale
│       │   ├── base.css            # CSS reset, responsive containers, typography
│       │   ├── components.css      # Reusable buttons, cards, badges, alerts, forms
│       │   ├── frontend.css        # Public header, hero, footer, responsive nav
│       │   └── admin.css           # Custom CMS layout, sidebar, topbar, metric cards
│       └── js/
│           ├── main.js             # Vanilla frontend scripts (mobile menu, alerts)
│           └── admin.js            # Vanilla CMS scripts
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── frontend.blade.php  # Public base layout (SEO, Schema, Open Graph)
│       │   └── admin.blade.php     # Protected CMS shell
│       ├── components/
│       │   ├── frontend/           # Reusable header, footer, alerts
│       │   └── admin/              # Reusable sidebar, topbar
│       ├── frontend/               # Public page templates
│       └── admin/                  # CMS views & auth forms
├── routes/
│   ├── web.php                     # Public website routes
│   └── admin.php                   # CMS routes (/admin prefixed)
└── tests/
    └── Feature/                    # Test suites (AdminAuthTest, FrontendRoutesTest, RbacTest)
```

---

## 5. Local Setup & Execution Guide

### Prerequisites
- PHP 8.2 or 8.3 with extensions: `pdo_mysql`, `mbstring`, `openssl`, `zip`, `gd`, `curl`, `fileinfo`
- MySQL Server (e.g., via XAMPP or native service)
- Composer 2.x

### 1. Clone & Configure Environment
```bash
# Copy example environment
copy .env.example .env

# Generate application encryption key
php artisan key:generate
```

### 2. Configure Database
In your `.env` file, specify your local MySQL credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=riseo_solutions_db
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Run Migrations & Seed Foundation Data
```bash
# Execute migrations
php artisan migrate

# Seed roles, permissions, default settings, and initial Super Admin
php artisan db:seed
```

### 4. Default Admin Credentials
- **Portal URL:** `http://localhost:8000/admin/login`
- **Email:** `admin@riseosolutions.com`
- **Password:** `RiseO#2026Secure!` *(Configurable via `INITIAL_ADMIN_PASSWORD` in `.env`)*

### 5. Start the Development Server
```bash
php artisan serve
```
- Public Website: `http://localhost:8000`
- Custom CMS: `http://localhost:8000/admin`

---

## 6. Running Test Suites

Execute the automated test suite covering public routes, RBAC permissions, and admin authentication:
```bash
php artisan test
```

---

## 7. Phased Development Roadmap

- [x] **Stage 1 — Project Foundation:** Laravel setup, MySQL schema, routing architecture, design tokens, foundation layouts, admin auth stubs, test suites.
- [ ] **Stage 2 — Frontend Design System:** Reusable component library, navigation states, typography, responsive utilities.
- [ ] **Stage 3 — Public Website Development:** Complete Homepage, About, Services, Industries, Portfolio, Contact pages.
- [ ] **Stage 4 — Admin Authentication & Authorization:** Multi-user management, fine-grained role assignment.
- [ ] **Stage 5 — CMS Foundation:** Dynamic page content model and section editing interfaces.
- [ ] **Stage 6 — Blog Management:** Rich text editor, categories, tags, publishing schedule, SEO fields.
- [ ] **Stage 7 — Website Content Management:** Live section updating for all public pages.
- [ ] **Stage 8 — Media Library & SEO:** Asset uploads, image optimization, XML sitemap, redirects, JSON-LD generator.
- [ ] **Stage 9 — Enquiry Management:** Lead capture dashboard, email alerts, CSV export.
- [ ] **Stage 10 — Testing & Production Deployment:** Hostinger optimization, security hardening, caching, SSL setup.
