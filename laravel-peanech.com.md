# Peanech Real Estate project document (Laravel, PDO MySQL, Tailwind CSS v4)

Peanech is a full-stack real estate platform for Cambodia that lets buyers, renters, agents, and admins interact through a modern web experience, operational admin tools, and optional payments. This document reframes the original native PHP plan into a Laravel-first architecture while preserving PDO MySQL usage, Tailwind CSS v4 styling, and modularity for long-term scalability.

---

## Project overview

- **Project name:** Peanech Real Estate (Cambodia PEANECH Estate)
- **Description:** A Laravel-based platform with public property discovery, agent-driven listing workflows, user dashboards, admin content tools, and optional payment integration via ABA PayWay. Tailwind CSS v4 is used for responsive UI.
- **Key outcomes:**
  - **Modern web experience:** Fast search, rich property details, and location filters.
  - **Operational efficiency:** Role-based admin panel with listings, users, content, finance, and reports.
  - **Data integrity:** PDO-backed MySQL with migrations, seeds, and structured domain models.
  - **Extensibility:** Optional REST API for mobile, payments, media management.

---

## Technology stack and architecture

- **Backend:** Laravel (latest stable), PHP 8.4.x
- **Database:** MySQL with PDO (Laravel Database layer and Query Builder use PDO under the hood)
- **Frontend:** Blade templates, Tailwind CSS v4, Alpine.js (optional)
- **Version control:** Git + GitHub
- **Optional integrations:** ABA PayWay (card, cash, QR), REST API (JWT-based)
- **Architecture approach:**
  - **Layered structure:** Controllers → Services → Repositories → Models
  - **Auth & roles:** Laravel Auth + Gates/Policies + Role middleware
  - **Caching:** Configurable for listings, search filters, and media metadata
  - **Observability:** Logs, audit trails, queued jobs for media processing
  - **Security:** CSRF protection, HTTPS, secure cookies, bcrypt hashing, prepared statements

---

## Laravel project structure

```
peanech-real-estate/
├── app/
│   ├── Console/
│   ├── Exceptions/
│   ├── Http/
│   │   ├── Controllers/            # Public + Admin controllers
│   │   ├── Middleware/             # Role-based access, localization
│   │   └── Requests/               # Form request validation
│   ├── Models/                     # User, Property, Agent, Image, Message, Payment
│   ├── Policies/                   # Access control (users, properties, content)
│   └── Services/                   # Domain services (search, media, finance)
├── bootstrap/
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── cache.php
│   ├── database.php                # PDO MySQL configuration
│   ├── mail.php
│   ├── queue.php
│   └── peanech.php                 # Project-specific settings
├── database/
│   ├── migrations/                 # Structured migrations
│   ├── seeders/                    # Initial data
│   └── factories/                  # Dev-only test data
├── public/                         # Public assets + index.php
├── resources/
│   ├── views/                      # Blade templates (public + admin)
│   │   ├── public/                 # Home, properties, details, about, contact
│   │   ├── user/                   # Dashboard, favorites, profile
│   │   └── admin/                  # CMS, listings, finance, reports, settings
│   ├── css/                        # Tailwind input
│   └── js/                         # Alpine.js or minimal JS
├── routes/
│   ├── web.php                     # Public + Admin routes (Blade)
│   └── api.php                     # REST API routes (optional)
├── storage/
├── tests/
├── tailwind.config.js              # Tailwind CSS v4
├── package.json
├── composer.json
└── README.md
```

- **Routing strategy:**
  - **Public web:** Home, listings, property details, search, contact, about.
  - **User:** Dashboard, favorites, profile, messages.
  - **Admin:** Authenticating via role middleware; sections for analytics, listings, users, agents, content, finance, reports, media; reusable Blade layouts.
- **Access control:**
  - **Policies/Gates:** Fine-grained permissions for viewing/editing properties, users, content.
  - **Middleware:** `auth`, `role:user|agent|admin`, `verified` (optional), `throttle` for rate-limiting.

---

## Features and modules

### Public website

- **Home and discovery:** Featured properties, hot developments, locations, search.
- **Listings:** Filters (type, price, bedrooms, bathrooms, area, status, location), pagination.
- **Property details:** Image galleries, agent info, contact forms, related properties.
- **Content:** News/guides, partner agency logos, about/contact.

### User portal

- **Dashboard:** Favorites, saved searches, recent views, messages.
- **Profile:** Contact info, password, notification preferences.
- **Favorites:** Add/remove, grouped by type/location.
- **Messages:** Threads with agents or support.

### Agent workflow

- **Listings management:** Create/update property details, upload images, set status.
- **Lead handling:** Replies, notes, reminders.
- **Agency info:** Branding, license, contact details.

### Admin panel

- **Analytics dashboard:** Traffic, conversion, inventory KPIs.
- **Property management:** Approvals, status changes, bulk updates.
- **User management:** CRUD, roles, activity logs, account status.
- **Agent management:** Verification, license tracking, agency profiles.
- **CMS:** Pages, news, guides, partner logos, media library.
- **Finance:** Billing records, payment status, reconciliation (with ABA).
- **Reports:** Inventory, performance, engagement, finance.
- **Settings:** Brand, locales, units, feature toggles, integrations.

---

## Database design and data model

### Core tables

- **users**
  - **Columns:** id, username, email, password_hash, role (user/agent/admin), created_at, updated_at
- **properties**
  - **Columns:** id, title, description, price, location, type (sale/rent), bedrooms, bathrooms, area, agent_id (FK), status (active/inactive), created_at, updated_at
- **agents**
  - **Columns:** id, user_id (FK), agency_name, phone, license_number, created_at, updated_at
- **images**
  - **Columns:** id, property_id (FK), filename, path, alt_text, created_at, updated_at
- **favorites**
  - **Columns:** id, user_id (FK), property_id (FK), created_at, updated_at
- **messages**
  - **Columns:** id, sender_id (FK), receiver_id (FK), subject, message, created_at, updated_at
- **payments** (optional)
  - **Columns:** id, user_id (FK), property_id (FK), amount, payment_method, transaction_id, status, created_at, updated_at

### Data practices

- **Migrations & seeds:** Structured, reversible migrations with seeders for users, properties, agents.
- **Indexes:** On `properties(type, status)`, `properties(location)`, `favorites(user_id)`, `images(property_id)`.
- **Relations:** Users–Agents (1:1), Agents–Properties (1:N), Properties–Images (1:N), Users–Favorites–Properties (M:N via favorites).
- **Validation & integrity:** Request-level validation; Policies prevent unauthorized writes; cascading deletes for images and favorites as appropriate.

---

## API design (optional, for mobile)

- **Authentication:** JWT tokens with short expiry; refresh via dedicated endpoint.
- **Endpoints:**
  - **Properties:** List, detail, create/update/delete (admin/agent only).
  - **Auth:** Login, register, password reset.
  - **User:** Favorites list/add/remove, messages.
- **Standards:**
  - **Versioning:** `v1` prefix.
  - **Rate limits:** Throttling based on role and endpoint.
  - **Pagination & filters:** Consistent params for listings; predictable responses.
  - **Security:** Validate payloads, sanitize inputs, enforce policies server-side.

---

## UI/UX design with Tailwind CSS v4

### Color system

- **Primary:** #2563eb (Blue)
- **Primary dark:** #1d4ed8
- **Secondary:** #059669 (Green)
- **Light:** #f8fafc
- **Dark:** #1e293b
- **Gray:** #64748b
- **Light gray:** #e2e8f0
- **Border:** #e2e8f0

### Designed pages

- **Home page:** Hero search, featured grid, hot developments, location chips, owner CTA, news, partner logos.
- **User dashboard:** Header, role perspectives (buyer/renter), widgets (favorites, saved searches, messages), performance metrics.
- **Admin dashboard:** Analytics widgets, quick actions, recent activities, system status.
- **Property details:** Gallery, key facts, agent contact, map/location, similar listings.
- **Search results:** Filter sidebar, responsive grid, pagination, sort options.

### Frontend principles

- **Responsiveness:** Mobile-first, accessible components, semantic markup via Blade.
- **Performance:** Lazy-loaded images, minimal JS, cached fragments for listings.
- **Accessibility:** Color contrast, keyboard navigation, ARIA labels on interactive elements.

---

## Optional integrations

### ABA PayWay

- **Scope:** Card payments, cash, QR code flows.
- **Artifacts:** Configuration settings, finance service for charge/refund, payment logs in `payments` table.
- **Admin ops:** Reconciliation, settlement status tracking, dispute handling workflow.

### Media library

- **Processing:** Async upload, metadata extraction, thumbnail generation (queued jobs).
- **Storage:** Public assets vs. private storage for sensitive docs; CDNs configurable.

---

## Deployment and setup

### Environment preparation

- **Runtime:** PHP 8.4.x, MySQL 8.x
- **Dependencies:** Composer, Node.js (for Tailwind v4 build)
- **Configuration:** `.env` for app key, database, mail, cache, queue, integrations

### Installation steps

- **Repository:** Clone, configure remotes, set protected branches.
- **Dependencies:** Composer install, Node install for Tailwind build.
- **Database:** Run migrations, run seeders for baseline data.
- **Assets:** Build Tailwind CSS, precompile Blade if needed.
- **Web server:** Configure Nginx/Apache to `public/`; ensure HTTPS and correct PHP-FPM setup.
- **CI/CD (optional):** Automated tests, linting, build, deploy to staging/production.

### Environments

- **Local:** Debug enabled, verbose logs, test data factories.
- **Staging:** Feature flags enabled, seed non-sensitive demo data, restricted access.
- **Production:** Caching enabled, queues running, log rotation, backups, monitoring.

---

## Development guidelines and security

- **Coding standards:** PSR-12, consistent naming, service-repository separation.
- **Database operations:** PDO-backed queries via Laravel DB/Query Builder; prepared statements and parameter binding.
- **Validation:** Form Requests for all write endpoints; centralized error responses.
- **Auth & sessions:** Secure cookies, CSRF protection, bcrypt for password hashing.
- **Access control:** Gates/Policies mapped to roles (user/agent/admin); avoid privilege leaks.
- **Input hygiene:** Sanitization of user content, image type checks, size limits.
- **Performance:** Database indexing, query optimization, response caching where appropriate.
- **Observability:** Structured logs, error tracking, audit trails for admin actions.
- **Backups & recovery:** Scheduled database backups, tested restore procedures, roll-forward migration strategy.

---

## Alignment map: original spec → Laravel implementation

- **Public pages:** Blade views under `resources/views/public` with shared layouts and components.
- **Admin templates:** Blade views under `resources/views/admin`, modular widgets and guides retained.
- **Controllers:** Mapped to `app/Http/Controllers` with role-based middleware.
- **Models & relations:** `app/Models` reflect original entities; Policies enforce permissions.
- **Media & uploads:** Storage-managed with queues; images table retained with alt_text and paths.
- **Search & filters:** Service-layer handling with optimized queries and caching.
- **Favorites & messaging:** Many-to-many (favorites), threaded messaging persisted with timestamps.
- **Payments:** Optional module guarded behind feature toggles and configurations.

---
