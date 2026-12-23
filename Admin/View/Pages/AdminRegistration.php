<?php
include "../../Controller/AdminRegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration | SkillBridge BD</title>
    <link rel="icon" href="../../../Images/logo.png" type="image/png">

    <link rel="stylesheet" href="../Design/Admin.css">

    <script src="../../../JS/Common.js" defer></script>
    <script src="../JS/AdminCommon.js" defer></script>
    <script src="../JS/AdminRegistration.js" defer></script>
    <script src="../JS/CheckUser.js" defer></script>
</head>

<body class="admin">
    <div class="admin-app">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="../../../index.html">
                <span class="admin-brand-mark">SB</span>
                <span class="admin-brand-text">
                    <strong>SkillBridge</strong>
                    <small>Admin Control</small>
                </span>
            </a>

            <nav class="admin-nav" aria-label="Admin navigation">
                <p class="admin-nav-label">Workspace</p>
                <a href="AdminLogin.php"><span class="nav-icon">01</span> Login</a>
                <a href="AdminRegistration.php" class="active" aria-current="page"><span class="nav-icon">02</span> Registration</a>
                <a href="AddStaff.php"><span class="nav-icon">03</span> Add Staff</a>
                <a href="ManageDepartment.php"><span class="nav-icon">04</span> Manage Department</a>
                <a href="GenerateReport.php"><span class="nav-icon">05</span> Generate Report</a>
            </nav>

            <div class="admin-sidebar-footer">
                <p>Classroom demo build</p>
                <a href="../../../index.html">&larr; Back to public site</a>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div>
                    <p class="admin-kicker">Admin / Registration</p>
                    <h1>Create an administrator profile</h1>
                    <p class="admin-sub">Set a role, grant permissions and confirm the security checks.</p>
                </div>
                <span class="admin-chip">Admin</span>
            </header>

            <main class="admin-content">
                <div class="admin-grid two">
                    <section class="admin-card">
                        <div class="admin-card-head">
                            <div>
                                <h2>Administrator details</h2>
                                <p>Fields marked <span aria-hidden="true">*</span> are required. Passwords are stored as secure hashes.</p>
                            </div>
                        </div>

                        <form id="adminRegistrationForm" method="post" action="" onsubmit="return validateAdminForm()" onreset="resetAdminForm()" novalidate>
                            <div class="admin-section">
                                <p class="admin-section-title">Identity</p>

                                <div class="admin-form-grid">
                                    <div class="form-field">
                                        <label for="fullName">Full Name <span aria-hidden="true">*</span></label>
                                        <input type="text" id="fullName" name="fullName" autocomplete="name"
                                               placeholder="e.g. Ayesha Rahman" aria-describedby="fullNameError" value="<?php echo htmlspecialchars($FullName); ?>">
                                        <small class="field-error" id="fullNameError" <?php if($FullNameError == "") echo "hidden"; ?>><?php echo htmlspecialchars($FullNameError); ?></small>
                                    </div>

                                    <div class="form-field">
                                        <label for="email">Official Email <span aria-hidden="true">*</span></label>
                                        <input type="email" id="email" name="email" autocomplete="email"
                                               placeholder="e.g. ayesha@skillbridge.bd" aria-describedby="emailError" value="<?php echo htmlspecialchars($Email); ?>">
                                        <small class="field-error" id="emailError" <?php if($EmailError == "") echo "hidden"; ?>><?php echo htmlspecialchars($EmailError); ?></small>
                                    </div>

                                    <div class="form-field">
                                        <label for="adminId">Admin ID <span aria-hidden="true">*</span></label>
                                        <input type="text" id="adminId" name="adminId" placeholder="e.g. ADM-1234"
                                               autocomplete="off" aria-describedby="adminIdError" oninput="CheckUser()" value="<?php echo htmlspecialchars($AdminId); ?>">
                                        <small class="field-error" id="adminIdError" <?php if($AdminIdError == "") echo "hidden"; ?>><?php echo htmlspecialchars($AdminIdError); ?></small>
                                        <small class="hint" id="userresponse" aria-live="polite"></small>
                                    </div>

                                    <div class="form-field">
                                        <label for="adminRole">Admin Role <span aria-hidden="true">*</span></label>
                                        <select id="adminRole" name="adminRole" aria-describedby="adminRoleError">
                                            <option value="">Choose a role</option>
                                            <option value="Platform Admin" <?php if($AdminRole == "Platform Admin") echo "selected"; ?>>Platform Admin</option>
                                            <option value="Operations Admin" <?php if($AdminRole == "Operations Admin") echo "selected"; ?>>Operations Admin</option>
                                            <option value="Trust and Safety Admin" <?php if($AdminRole == "Trust and Safety Admin") echo "selected"; ?>>Trust and Safety Admin</option>
                                        </select>
                                        <small class="field-error" id="adminRoleError" <?php if($AdminRoleError == "") echo "hidden"; ?>><?php echo htmlspecialchars($AdminRoleError); ?></small>
                                    </div>
                                </div>
                            </div>

                            <div class="admin-section">
                                <p class="admin-section-title">Permissions</p>
                                <div class="form-field">
                                    <label>What can this administrator manage? <span aria-hidden="true">*</span></label>
                                    <div class="choice-list admin-choice-group" id="permissionsGroup" role="group" aria-describedby="permissionsError">
                                        <label class="choice"><input type="checkbox" name="permissions[]" value="Freelancers" <?php if(in_array("Freelancers", $Permissions)) echo "checked"; ?>> Freelancers</label>
                                        <label class="choice"><input type="checkbox" name="permissions[]" value="Clients" <?php if(in_array("Clients", $Permissions)) echo "checked"; ?>> Clients</label>
                                        <label class="choice"><input type="checkbox" name="permissions[]" value="Projects" <?php if(in_array("Projects", $Permissions)) echo "checked"; ?>> Projects</label>
                                        <label class="choice"><input type="checkbox" name="permissions[]" value="Payments" <?php if(in_array("Payments", $Permissions)) echo "checked"; ?>> Payments</label>
                                        <label class="choice"><input type="checkbox" name="permissions[]" value="Disputes" <?php if(in_array("Disputes", $Permissions)) echo "checked"; ?>> Disputes</label>
                                        <label class="choice"><input type="checkbox" name="permissions[]" value="Reports" <?php if(in_array("Reports", $Permissions)) echo "checked"; ?>> Reports</label>
                                    </div>

                                    <small class="field-error" id="permissionsError" <?php if($PermissionsError == "") echo "hidden"; ?>><?php echo htmlspecialchars($PermissionsError); ?></small>
                                </div>
                            </div>

                            <div class="admin-section">
                                <p class="admin-section-title">Account security</p>

                                <div class="admin-form-grid">
                                    <div class="form-field">
                                        <label for="password">Password <span aria-hidden="true">*</span></label>
                                        <input type="password" id="password" name="password" autocomplete="new-password"
                                               placeholder="At least 8 characters" aria-describedby="passwordHelp passwordError">
                                        <small class="hint" id="passwordHelp">Use uppercase, lowercase and a number.</small>
                                        <small class="field-error" id="passwordError" <?php if($PasswordError == "") echo "hidden"; ?>><?php echo htmlspecialchars($PasswordError); ?></small>
                                    </div>

                                    <div class="form-field">
                                        <label for="confirmPassword">Confirm Password <span aria-hidden="true">*</span></label>
                                        <input type="password" id="confirmPassword" name="confirmPassword" autocomplete="new-password"
                                               placeholder="Re-enter the password" aria-describedby="confirmPasswordError">
                                        <small class="field-error" id="confirmPasswordError" <?php if($ConfirmPasswordError == "") echo "hidden"; ?>><?php echo htmlspecialchars($ConfirmPasswordError); ?></small>
                                    </div>
                                </div>

                                <div class="form-field">
                                    <label class="choice"><input type="checkbox" id="showPasswords" onchange="toggleAdminPasswords()"> Show passwords</label>
                                </div>

                                <div class="form-field">
                                    <label class="choice" for="terms">
                                        <input type="checkbox" id="terms" name="terms" <?php if($Terms) echo "checked"; ?>>
                                        I understand this is a classroom project and account details are stored locally. <span aria-hidden="true">*</span>
                                    </label>
                                    <small class="field-error" id="termsError" <?php if($TermsError == "") echo "hidden"; ?>><?php echo htmlspecialchars($TermsError); ?></small>
                                </div>
                            </div>

                            <div class="admin-section">
                                <p class="admin-section-title">Security check</p>
                                <div class="form-field">
                                    <label for="captchaAnswer">Solve the CAPTCHA <span aria-hidden="true">*</span></label>
                                    <div class="captcha-box">
                                        <p class="captcha-question" id="captchaQuestion" aria-live="polite"><?php echo htmlspecialchars($CaptchaQuestion); ?></p>
                                        <input type="number" id="captchaAnswer" name="captchaAnswer" inputmode="numeric"
                                               placeholder="Answer" min="2" max="18" step="1" aria-describedby="captchaError" value="<?php echo htmlspecialchars($CaptchaAnswer); ?>">
                                        <button type="button" class="admin-secondary-btn" id="newCaptchaButton" onclick="makeCaptcha()">New question</button>
                                    </div>
                                    <small class="field-error" id="captchaError" <?php if($CaptchaError == "") echo "hidden"; ?>><?php echo htmlspecialchars($CaptchaError); ?></small>
                                </div>
                            </div>

                            <div class="admin-actions">
                                <button type="submit" class="admin-primary-btn">Create Admin Account</button>
                                <button type="reset" class="admin-secondary-btn">Clear Form</button>
                            </div>

                            <p id="registrationResult" class="result-box <?php if($RegistrationError != "") echo "failed"; ?>" role="status" aria-live="polite" <?php if($RegistrationError == "") echo "hidden"; ?>><?php echo htmlspecialchars($RegistrationError); ?></p>
                        </form>
                    </section>

                    <aside class="admin-card admin-aside">
                        <p class="admin-section-title">Registration rules</p>
                        <ul class="admin-feature-list">
                            <li>Admin ID must follow the ADM-1234 pattern.</li>
                            <li>All fields are checked in the browser and on the server.</li>
                            <li>Select at least one permission.</li>
                            <li>Password needs uppercase, lowercase and a number.</li>
                            <li>The math CAPTCHA must be answered correctly.</li>
                        </ul>

                        <div class="admin-divider"></div>

                        <div class="admin-note" style="margin:0;">
                            <strong>Note:</strong> this classroom project stores administrator accounts in the
                            local SkillBridge database. Registration is open for the course demo.
                        </div>

                        <p class="admin-footnote">
                            Already registered? <a href="AdminLogin.php">Go to Admin Login</a>.
                        </p>
                    </aside>
                </div>
            </main>

            <footer class="admin-footer">SkillBridge BD &middot; Admin Module &middot; Classroom build</footer>
        </div>
    </div>
</body>
</html>
