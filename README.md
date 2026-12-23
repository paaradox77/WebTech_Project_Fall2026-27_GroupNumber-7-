# SkillBridge BD — Freelancing Marketplace (Final Term: PHP MVC, MySQL, Sessions, AJAX & JSON)

A Bangladesh-focused multi-tier freelancing marketplace web application built for **CSC 3215 · Web Technologies (Fall 2026-27)** using **PHP 8+, MySQL (mysqli), MVC Architecture, Sessions & Cookies, AJAX/JSON, File Handling, HTML5, and CSS3**.

**Four user roles, each structured with full MVC (`Model/`, `Controller/`, `View/`, `storage/`):** Freelancer, Client, Admin, and Moderator, accessible from `index.php`.

---

## 1. User Roles

| Role | Responsibility | Stack |
| :--- | :--- | :--- |
| **Freelancer** | Registers/logs in, publishes services, browses projects, submits proposals | PHP MVC + mysqli + Sessions/Cookies + AJAX/JSON + Uploads |
| **Client** | Registers/logs in, posts projects, hires freelancers, submits simulated payments | PHP MVC + mysqli + Sessions/Cookies + AJAX/JSON + Uploads |
| **Admin** | Manages users/staff, service categories, and platform reports | PHP MVC + mysqli + Sessions/Cookies + AJAX/JSON + Uploads |
| **Moderator** | Reviews user reports, resolves disputes, and investigates payment complaints | PHP MVC + mysqli + Sessions/Cookies + AJAX/JSON + Uploads |

---

## 2. Folder Structure

```text
WebTech_Project_Fall2026-27_GroupNumber-7-/
│
├── index.php                          # Homepage linking to all 4 role portals
├── README.md
│
├── Model/                             # Shared database layer for all modules
│   ├── db.php                         # mysqli connection + code generator
│   └── skillbridge.sql                # Full schema + seed data (import this)
│
├── Design/
│   └── Style.css
│
├── Images/
│   └── logo.png
│
├── JS/
│   └── Index.js
│
├── Freelancer/
│   ├── Controller/
│   │   ├── BrowseProjectsController.php
│   │   ├── CreateServiceController.php
│   │   ├── FreelancerLoginController.php
│   │   ├── FreelancerRegistrationController.php
│   │   ├── LogoutController.php
│   │   └── SubmitProposalController.php
│   ├── Model/
│   │   └── db.php
│   ├── View/
│   │   ├── Design/Style.css
│   │   ├── JS/
│   │   │   ├── BrowseProjectsAjax.js
│   │   │   └── CheckEmail.js
│   │   └── Pages/
│   │       ├── BrowseProjects.php
│   │       ├── CreateService.php
│   │       ├── FreelancerLogin.php
│   │       ├── FreelancerRegistration.php
│   │       ├── Logout.php
│   │       └── SubmitProposal.php
│   └── storage/
│       ├── .htaccess
│       ├── activity.json
│       └── uploads/
│
├── Client/
│   ├── Controller/
│   │   ├── ClientLoginController.php
│   │   ├── ClientRegistrationController.php
│   │   ├── HireFreelancerController.php
│   │   ├── LogoutController.php
│   │   ├── MakePaymentController.php
│   │   └── PostProjectController.php
│   ├── Model/
│   │   └── db.php
│   ├── View/
│   │   ├── Design/Style.css
│   │   ├── JS/
│   │   │   ├── CheckEmail.js
│   │   │   └── HireFreelancerAjax.js
│   │   └── Pages/
│   │       ├── ClientLogin.php
│   │       ├── ClientRegistration.php
│   │       ├── HireFreelancer.php
│   │       ├── Logout.php
│   │       ├── MakePayment.php
│   │       └── PostProject.php
│   └── storage/
│       ├── .htaccess
│       ├── activity.json
│       └── uploads/
│
├── Admin/
│   ├── Controller/
│   │   ├── AdminLoginController.php
│   │   ├── AdminRegistrationController.php
│   │   ├── GenerateReportsController.php
│   │   ├── LogoutController.php
│   │   ├── ManageCategoriesController.php
│   │   └── ManageUsersController.php
│   ├── Model/
│   │   └── db.php
│   ├── View/
│   │   ├── Design/Style.css
│   │   ├── JS/
│   │   │   ├── CheckAdmin.js
│   │   │   └── ManageUsersAjax.js
│   │   └── Pages/
│   │       ├── AdminLogin.php
│   │       ├── AdminRegistration.php
│   │       ├── GenerateReports.php
│   │       ├── Logout.php
│   │       ├── ManageCategories.php
│   │       └── ManageUsers.php
│   └── storage/
│       ├── .htaccess
│       ├── activity.json
│       └── uploads/
│
└── Moderator/
    ├── Controller/
    │   ├── LogoutController.php
    │   ├── ManageDisputesController.php
    │   ├── ModeratorLoginController.php
    │   ├── ModeratorRegistrationController.php
    │   ├── ReviewPaymentsController.php
    │   └── ReviewReportsController.php
    ├── Model/
    │   └── db.php
    ├── View/
    │   ├── Design/Style.css
    │   ├── JS/
    │   │   ├── CheckUser.js
    │   │   └── ModerationAjax.js
    │   └── Pages/
    │       ├── Logout.php
    │       ├── ManageDisputes.php
    │       ├── ModeratorLogin.php
    │       ├── ModeratorRegistration.php
    │       ├── ReviewPayments.php
    │       └── ReviewReports.php
    └── storage/
        ├── .htaccess
        ├── activity.json
        └── uploads/
```

---

## 3. Architecture & Core Features Across All Modules

### A. MVC Separation of Concerns
- **Model (`Model/`):** mysqli database connection (`db.php`), prepared SQL statements, and the shared schema + seed data (`skillbridge.sql`). Views never run SQL.
- **View (`View/`):** PHP presentation templates (`Pages/*.php`), external stylesheets (`Design/Style.css`), and AJAX scripts (`JS/*.js`). All rendered output is escaped via `htmlspecialchars()`.
- **Controller (`Controller/`):** Processes `$_GET` and `$_POST` requests, performs server-side PHP validation, enforces session/cookie authentication, and hands clean data to views.

### B. Module Workflows & Server-Side Validation

#### 1. Freelancer (`Freelancer/`)
| Page | Method | Features & PHP Validation |
| :--- | :--- | :--- |
| `FreelancerLogin.php` | `POST` | Email or `FRE-XXXX` ID format check, `password_verify()`, 30s session lockout after 3 failed attempts, `session_regenerate_id(true)`, `HttpOnly` `remember_freelancer` cookie |
| `FreelancerRegistration.php` | `POST` | 3+ char name, `FILTER_VALIDATE_EMAIL`, BD phone (`01[3-9]XXXXXXXX`), 18+ DOB check, password strength + `password_hash()`, duplicate email check, **AJAX + JSON** live email availability check |
| `CreateService.php` | `POST` | Session-protected; title (10–100 chars), category whitelist, description (100+ chars), price > 0, delivery (1–90 days), image upload validated by `finfo` MIME type & 2 MB limit |
| `BrowseProjects.php` | `GET` | Session-protected; search, category, `minBudget <= maxBudget`, skill, and deadline filtering with **AJAX + JSON** live table updates |
| `SubmitProposal.php` | `POST` | Session-protected; project existence check, duplicate proposal prevention (`hasProposed()` + `UNIQUE` key), 50+ char cover letter, price within budget range, 1–90 days, `FILTER_VALIDATE_URL` |

#### 2. Client (`Client/`)
| Page | Method | Features & PHP Validation |
| :--- | :--- | :--- |
| `ClientLogin.php` | `POST` | Email or BD phone validation, `password_verify()`, session regeneration, failed-attempt tracking, `HttpOnly` `remember_client` cookie |
| `ClientRegistration.php` | `POST` | Full name, unique email check, BD phone, optional company name, password strength + `password_hash()`, **AJAX + JSON** live email check |
| `PostProject.php` | `POST` | Session-protected; title (10–100 chars), description (100+ chars), `minBudget > 0`, `maxBudget >= minBudget`, future deadline, required skills, attachment upload (`finfo` MIME check) |
| `HireFreelancer.php` | `POST` | Session-protected; freelancer & project selection, agreed price > 0, valid delivery date, agreement check, **AJAX + JSON** proposal lookup |
| `MakePayment.php` | `POST` | Session-protected; simulated payment method (`bKash`, `Nagad`, `Rocket`, `Card`), amount > 0, BD mobile validation / Luhn card check, future expiry, CVV validation, confirmation |

#### 3. Admin (`Admin/`)
| Page | Method | Features & PHP Validation |
| :--- | :--- | :--- |
| `AdminLogin.php` | `POST` | `ADM-XXXX` ID format check, `password_verify()`, server-verified math CAPTCHA, `session_regenerate_id(true)`, `HttpOnly` `remember_admin` cookie |
| `AdminRegistration.php` | `POST` | Official email, unique `ADM-XXXX` ID check, role & permission selection (1+ required), `password_hash()`, **AJAX + JSON** live ID availability check |
| `ManageUsers.php` | `GET`/`POST` | Session-protected; search & role/status filter via **AJAX + JSON**, activate/suspend/deactivate accounts, prevents self-suspension |
| `ManageCategories.php` | `POST` | Session-protected; category name (3–40 chars), unique category code, duplicate check, category image upload (`finfo` MIME check) |
| `GenerateReports.php` | `GET`/`POST` | Session-protected; report type, past-only start/end dates (`start <= end`, max 366-day range), CSV/JSON export generation |

#### 4. Moderator (`Moderator/`)
| Page | Method | Features & PHP Validation |
| :--- | :--- | :--- |
| `ModeratorLogin.php` | `POST` | `MOD-XXXX` ID format check, `password_verify()`, `session_regenerate_id(true)`, `HttpOnly` `remember_moderator` cookie |
| `ModeratorRegistration.php` | `POST` | Official email, unique `MOD-XXXX` ID check, department selection, `password_hash()`, **AJAX + JSON** live ID availability check |
| `ReviewReports.php` | `GET`/`POST` | Session-protected; report ID verification, decision selection, required moderator notes, `FILTER_VALIDATE_URL` for evidence, **AJAX + JSON** status updates |
| `ManageDisputes.php` | `GET`/`POST` | Session-protected; existing order ID check, dispute category, resolution notes, evidence URL validation, decision recording |
| `ReviewPayments.php` | `GET`/`POST` | Session-protected; transaction ID check, refund `0 <= refund <= original_amount`, mandatory rejection/escalation notes |

---

## 4. Database, Sessions, Cookies, AJAX/JSON & Security

- **MySQL & mysqli (`skillbridge_bd`):** Shared relational schema with prepared statements (`prepare()` + `execute()`) across `freelancers`, `clients`, `admins`, `moderators`, `services`, `projects`, `proposals`, `hires`, `payments`, `categories`, `reports`, and `disputes`.
- **Sessions & Cookies:** `session_start()` + `session_regenerate_id(true)` protect all authenticated pages; `LogoutController.php` clears and destroys sessions; `setcookie()` stores non-sensitive Remember Me identifiers with `HttpOnly = true`.
- **AJAX & JSON:** `XMLHttpRequest` background calls return `application/json` (`json_encode()` / `JSON.parse()`) for live duplicate checks and dynamic table filtering without page reloads.
- **File Uploads & JSON Logs:** Uploaded files are validated using `finfo(FILEINFO_MIME_TYPE)` and size limits, stored in `storage/uploads/`, and actions are logged in `storage/activity.json` (protected by `storage/.htaccess` `Require all denied`).
- **Security:** `password_hash()` (bcrypt), `htmlspecialchars()` + `escapeHtml()` against XSS, prepared statements against SQL injection, and strict server-side validation on every endpoint.

---

## 5. How to Run Locally (XAMPP)

1. Copy the repository folder into your XAMPP `htdocs` directory (e.g., `htdocs/SkillBridge/`).
2. Open **XAMPP Control Panel** (`xampp-control.exe`) and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin` and import **`Model/skillbridge.sql`**. It creates the `skillbridge_bd` database, every table and the demo data.
4. Open `http://localhost/SkillBridge/index.php` in your browser and choose any portal.

### Demo accounts

Every seeded account uses the password **`Password123`**:

| Role | Login ID | Email |
| :--- | :--- | :--- |
| Admin | `ADM-1234` | `admin@skillbridge.bd` |
| Moderator | `MOD-1234` | `moderator@skillbridge.bd` |
| Freelancer | `FRE-1001` | `rahim@example.com` |
| Client | `CLI-1001` | `nadia@example.com` |

(Additional seeded freelancers: `FRE-1002`, `FRE-1003`, `FRE-1004`; clients: `CLI-1002`, `CLI-1003`, `CLI-1004`.)