# SkillBridge BD — Team Work Distribution (Final Term)

Each team member owns one complete role module (**5 pages + MVC backend + MySQL + Sessions/Cookies + AJAX/JSON**) and coordinates on shared root files.

| Team Member | Role Module | Theme | Status |
| :--- | :--- | :--- | :--- |
| **Jami Mohammad Jishan** | Freelancer | Blue | PHP MVC, PDO, Sessions/Cookies, File Upload, AJAX & JSON Complete |
| **Fatema Abdden** | Moderator | Teal | PHP MVC, MySQLi, Sessions/Cookies & AJAX Implemented |
| **Lameya Nourin** | Client | Purple | Midterm HTML/JS Complete; Pending PHP MVC Conversion |
| **Jubayer Ahamed** | Admin | Dark Navy | Midterm HTML/JS Complete; Pending PHP MVC Conversion |

---

## 1. Jami Mohammad Jishan — Freelancer Module (`Freelancer/`)

**Scope:** Registration, authentication, service publishing, project browsing, and proposal submission.

- **Model:**
  - `Freelancer/Model/db.php` — PDO connection (`skillbridge_bd`) and prepared statements (`emailExists`, `registerFreelancer`, `loginFreelancer`, `createService`, `getProjects`, `getAllOpenProjects`, `getProjectById`, `hasProposed`, `submitProposal`)
  - `Freelancer/Model/schema.sql` — Tables: `freelancers`, `services`, `projects`, `proposals`
  - `Freelancer/Model/activity.php` — JSON activity logger to `storage/activity.json`
- **Controllers:**
  - `FreelancerLoginController.php` — Email/`FRE-XXXX` validation, `password_verify()`, 30s lockout, session & `remember_freelancer` cookie
  - `FreelancerRegistrationController.php` — Server-side validation, 18+ DOB check, `password_hash()`, AJAX+JSON email availability endpoint
  - `CreateServiceController.php` — Session guard, field validation, MIME-checked image upload to `storage/uploads/`
  - `BrowseProjectsController.php` — Session guard, `GET` budget/category/skill/deadline filtering, AJAX+JSON endpoint
  - `SubmitProposalController.php` — Session guard, budget range check, duplicate proposal prevention
  - `LogoutController.php` — Session cleanup and redirect
- **Views & Assets:**
  - `View/Pages/`: `FreelancerLogin.php`, `FreelancerRegistration.php`, `CreateService.php`, `BrowseProjects.php`, `SubmitProposal.php`, `Logout.php`
  - `View/JS/`: `CheckEmail.js`, `BrowseProjectsAjax.js`
  - `View/Design/Style.css` — Freelancer Blue theme

---

## 2. Fatema Abdden — Moderator Module (`Moderator/`)

**Scope:** Moderation login/registration, report reviews, dispute management, and payment complaint reviews.

- **Model:** `Moderator/Model/db.php` (MySQLi connection & prepared statements)
- **Controllers:** `ModeratorLoginController.php`, `ModeratorRegistrationController.php`, `ReviewReportsController.php`, `ManageDisputesController.php`, `ReviewPaymentsController.php`, `LogoutController.php`
- **Views & Assets:**
  - `View/Pages/`: `ModeratorLogin.php`, `ModeratorRegistration.php`, `ReviewReports.php`, `ManageDisputes.php`, `ReviewPayments.php`
  - `View/JS/`: `CheckUser.js`
  - `View/Design/`: `Moderator.css`

---

## 3. Lameya Nourin — Client Module (`Client/`)

**Scope:** Client login/registration, posting projects, hiring freelancers, and simulated payment validation.

- **Current Files:** `ClientLogin.html`, `ClientRegistration.html`, `PostProject.html`, `HireFreelancer.html`, `MakePayment.html`, and `Client/JS/`
- **Final Term Goal:** Convert to PHP MVC (`Model/`, `Controller/`, `View/`), connect to `skillbridge_bd` (`projects`, `hires`, `payments`), add sessions/cookies and AJAX/JSON.

---

## 4. Jubayer Ahamed — Admin Module (`Admin/`)

**Scope:** Admin login/registration, staff/user management, department/category management, and report generation.

- **Current Files:** `AdminLogin.html`, `AdminRegistration.html`, `AddStaff.html`, `ManageDepartment.html`, `GenerateReport.html`, and `Admin/JS/`
- **Final Term Goal:** Convert to PHP MVC (`Model/`, `Controller/`, `View/`), connect to `skillbridge_bd`, add sessions/cookies and AJAX/JSON.

---

## 5. Shared Root Files

| File / Folder | Responsibility |
| :--- | :--- |
| `index.html` | Main landing page linking to all 4 role portals |
| `Design/Style.css` | Shared homepage & role theme CSS |
| `JS/Index.js`, `JS/Common.js` | Homepage navigation & shared scripts |
| `Images/` | Shared logos and assets |