# SkillBridge BD — Freelancing Marketplace (Final Term: PHP MVC, MySQL, Sessions, AJAX & JSON)

A Bangladesh-focused multi-tier freelancing marketplace web application built for **CSC 3215 · Web Technologies (Fall 2026-27)** using **PHP 8+, MySQL (PDO/MySQLi), MVC Architecture, Sessions & Cookies, AJAX/JSON, HTML5, and CSS3**.

**Four user roles, each with its own module:** Freelancer, Client, Admin, and Moderator, accessible from `index.html`.

---

## 1. User Roles

| Role | Responsibility | Theme | Current Stack |
| :--- | :--- | :--- | :--- |
| **Freelancer** | Registers/logs in, publishes services, browses projects, submits proposals | Blue | PHP MVC + PDO + Sessions/Cookies + AJAX/JSON |
| **Moderator** | Monitors interactions, reviews reports, handles disputes, reviews payments | Teal | PHP MVC + MySQLi + Sessions/Cookies + AJAX |
| **Client** | Posts projects, hires freelancers, simulates payments | Purple | HTML5/CSS3/JS *(pending PHP MVC upgrade)* |
| **Admin** | Manages staff/users, departments/categories, and platform reports | Dark Navy | HTML5/CSS3/JS *(pending PHP MVC upgrade)* |

---

## 2. Folder Structure

```text
WebTech_Project_Fall2026-27_GroupNumber-7-/
│
├── index.html                          # Homepage with role portal links
├── README.md
├── TASKS.md
├── WORK_DISTRIBUTION.md
│
├── Design/
│   ├── Style.css                       # Shared homepage & module theme styles
│   ├── Admin.css
│   └── Moderator.css
│
├── Images/
│   └── logo.png
│
├── JS/
│   ├── Common.js
│   ├── Index.js
│   └── Moderator.js
│
├── Freelancer/                         # [PHP MVC - Complete]
│   ├── Controller/
│   │   ├── BrowseProjectsController.php
│   │   ├── CreateServiceController.php
│   │   ├── FreelancerLoginController.php
│   │   ├── FreelancerRegistrationController.php
│   │   ├── LogoutController.php
│   │   └── SubmitProposalController.php
│   ├── Model/
│   │   ├── activity.php
│   │   ├── db.php
│   │   └── schema.sql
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
├── Moderator/                          # [PHP MVC - Implemented]
│   ├── Controller/
│   │   ├── LogoutController.php
│   │   ├── ManageDisputesController.php
│   │   ├── ModeratorLoginController.php
│   │   ├── ModeratorRegistrationController.php
│   │   ├── ReviewPaymentsController.php
│   │   └── ReviewReportsController.php
│   ├── Model/
│   │   └── db.php
│   └── View/
│       ├── Design/Moderator.css
│       ├── JS/CheckUser.js
│       └── Pages/
│           ├── ManageDisputes.php
│           ├── ModeratorLogin.php
│           ├── ModeratorRegistration.php
│           ├── ReviewPayments.php
│           └── ReviewReports.php
│
├── Client/                             # [HTML/JS - Pending PHP MVC]
│   ├── ClientLogin.html
│   ├── ClientRegistration.html
│   ├── HireFreelancer.html
│   ├── MakePayment.html
│   ├── PostProject.html
│   └── JS/
│
└── Admin/                              # [HTML/JS - Pending PHP MVC]
    ├── AddStaff.html
    ├── AdminLogin.html
    ├── AdminRegistration.html
    ├── GenerateReport.html
    ├── ManageDepartment.html
    └── JS/
```

---

## 3. Final Term Architecture & Features Implemented

### A. MVC Separation of Concerns
- **Model (`Model/`):** Database connection (`PDO` / `MySQLi`) and prepared SQL queries. Views never contain SQL.
- **View (`View/`):** Presentation layer (`Pages/*.php`, `Design/*.css`, and `JS/*.js` strictly for AJAX). All output is escaped with `htmlspecialchars()`.
- **Controller (`Controller/`):** Handles `$_GET`/`$_POST` requests, runs server-side validation, manages sessions/cookies, and passes data to views.

### B. Freelancer Module Features (`Freelancer/`)
| Page | Method | Server-Side Validation & Backend Features |
| :--- | :--- | :--- |
| `FreelancerLogin.php` | `POST` | Email or `FRE-XXXX` ID format check, `password_verify()`, 30-second session lockout after 3 failed attempts, `session_regenerate_id(true)`, `remember_freelancer` `HttpOnly` cookie |
| `FreelancerRegistration.php` | `POST` | 3+ char name, `FILTER_VALIDATE_EMAIL`, BD phone regex (`01[3-9]XXXXXXXX`), 18+ DOB check, password strength + `password_hash()`, duplicate email check, **AJAX + JSON** live email availability check (`CheckEmail.js`) |
| `CreateService.php` | `POST` | Session-protected; title (10–100 chars), category whitelist, description (100+ chars), price > 0, delivery (1–90 days), image upload validated by `finfo` MIME type & 2 MB size limit into `storage/uploads/` |
| `BrowseProjects.php` | `GET` | Session-protected; search, category, `minBudget <= maxBudget`, skill, and deadline filtering with **AJAX + JSON** live table updates (`BrowseProjectsAjax.js`) |
| `SubmitProposal.php` | `POST` | Session-protected; verifies project exists, prevents duplicate proposals (`hasProposed()` + `UNIQUE` DB key), 50+ char cover letter, price within project budget range, 1–90 delivery days, `FILTER_VALIDATE_URL` |
| `Logout.php` | `GET` | Destroys session and redirects to `FreelancerLogin.php` |

### C. Database Schema (`Freelancer/Model/schema.sql`)
Database name: **`skillbridge_bd`**
- `freelancers` — `id`, `freelancer_code` (`FRE-XXXX`), `full_name`, `email`, `phone`, `dob`, `password_hash`, `created_at`
- `services` — `id`, `freelancer_id` (FK), `title`, `category`, `description`, `price`, `delivery_days`, `image_path`, `created_at`
- `projects` — `id`, `title`, `category`, `description`, `required_skills`, `min_budget`, `max_budget`, `deadline`, `status`, `created_at`
- `proposals` — `id`, `project_id` (FK), `freelancer_id` (FK), `cover_letter`, `proposed_price`, `delivery_days`, `portfolio_url`, `created_at`

### D. Security & JSON Logging
- **SQL Injection Prevention:** All dynamic queries use prepared statements (`prepare()` + `execute()`).
- **XSS Prevention:** Output escaped via `htmlspecialchars()` in PHP and `escapeHtml()` in AJAX JS.
- **Password Security:** Hashed with `password_hash(..., PASSWORD_DEFAULT)` (bcrypt).
- **File & JSON Storage:** Registration, service creation, and proposal events are logged to `Freelancer/storage/activity.json`, protected from direct web access by `Freelancer/storage/.htaccess`.

---

## 4. How to Run Locally (XAMPP)

1. Copy the repository folder into your XAMPP `htdocs` directory (e.g., `htdocs/SkillBridge/`).
2. Open **XAMPP Control Panel** (`xampp-control.exe`) and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin` and import `Freelancer/Model/schema.sql` to create `skillbridge_bd` and its tables.
4. Open the application in your browser:
   - Homepage: `http://localhost/SkillBridge/index.html`
   - Freelancer Login: `http://localhost/SkillBridge/Freelancer/View/Pages/FreelancerLogin.php`
   - Freelancer Registration: `http://localhost/SkillBridge/Freelancer/View/Pages/FreelancerRegistration.php`