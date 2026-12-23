# Project Tasks — Final Term (PHP MVC, MySQL, Sessions, AJAX & JSON)

## 1. Shared Setup
- [x] Homepage `index.html` with links to all four role portals
- [x] Update Freelancer portal links in `index.html` and `JS/Index.js` to `Freelancer/View/Pages/FreelancerLogin.php`
- [ ] Update Client and Admin portal links in `index.html` and `JS/Index.js` once converted to PHP MVC
- [ ] Consolidate shared `skillbridge_bd` SQL schema across all four modules

## 2. Freelancer Module (Jami Mohammad Jishan)
- [x] Reorganize `Freelancer/` into `Model/`, `Controller/`, `View/Pages/`, `View/Design/`, `View/JS/`, and `storage/`
- [x] Create `Freelancer/Model/schema.sql` (`freelancers`, `services`, `projects`, `proposals`) and `Freelancer/Model/db.php` (PDO + prepared statements)
- [x] Convert `FreelancerLogin`, `FreelancerRegistration`, `CreateService`, `SubmitProposal` to PHP and create `BrowseProjects.php` + `Logout.php`
- [x] Implement server-side PHP validation across all 5 Freelancer controllers
- [x] Implement PHP sessions (`$_SESSION`), 30s login lockout, and `HttpOnly` `remember_freelancer` cookie
- [x] Add secure image upload (`finfo` MIME check) and JSON activity logging (`Model/activity.php` → `storage/activity.json`)
- [x] Add AJAX + JSON live email availability check (`CheckEmail.js`) and live project filtering (`BrowseProjectsAjax.js`)
- [x] Polish Freelancer Blue theme in `Freelancer/View/Design/Style.css` and verify all PHP files with `php -l`

## 3. Moderator Module (Fatema Abdden)
- [x] Set up `Moderator/Model/db.php` (MySQLi + prepared statements)
- [x] Implement `Moderator/Controller/` controllers and `LogoutController.php`
- [x] Convert Moderator pages to PHP under `Moderator/View/Pages/`
- [x] Add AJAX username availability check (`Moderator/View/JS/CheckUser.js`)
- [ ] Update `index.html` Moderator link to point directly to `Moderator/View/Pages/ModeratorLogin.php`

## 4. Client Module (Lameya Nourin)
- [ ] Reorganize `Client/` into `Model/`, `Controller/`, `View/Pages/`, `View/Design/`, `View/JS/`
- [ ] Add `db.php` and tables/queries for clients, projects, hiring, and payments in `skillbridge_bd`
- [ ] Convert `ClientLogin`, `ClientRegistration`, `PostProject`, `HireFreelancer`, `MakePayment` to PHP with server-side validation
- [ ] Add PHP sessions, cookies, and AJAX/JSON features

## 5. Admin Module (Jubayer Ahamed)
- [ ] Reorganize `Admin/` into `Model/`, `Controller/`, `View/Pages/`, `View/Design/`, `View/JS/`
- [ ] Add `db.php` and tables/queries for admins, staff/users, departments/categories, and reports
- [ ] Convert `AdminLogin`, `AdminRegistration`, `AddStaff`, `ManageDepartment`, `GenerateReport` to PHP with server-side validation
- [ ] Add PHP sessions, cookies, and AJAX/JSON features

## 6. Final Integration & Testing
- [ ] Test end-to-end flow on XAMPP (`Apache` + `MySQL`) across all 4 modules
- [ ] Verify SQL injection protection (prepared statements) and XSS escaping (`htmlspecialchars()`) on every page
- [ ] Verify `storage/.htaccess` blocks direct access to private uploads and JSON logs