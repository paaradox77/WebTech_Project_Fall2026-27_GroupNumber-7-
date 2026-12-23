<?php
include "../../Controller/AdminLoginController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | SkillBridge BD</title>
    <link rel="icon" href="../../../Images/logo.png" type="image/png">

    <link rel="stylesheet" href="../Design/Admin.css">
    <script src="../../../JS/Common.js" defer></script>
    <script src="../JS/AdminCommon.js" defer></script>
    <script src="../JS/AdminLogin.js" defer></script>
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
                <a href="AdminLogin.php" class="active" aria-current="page"><span class="nav-icon">01</span> Login</a>
                <a href="AdminRegistration.php"><span class="nav-icon">02</span> Registration</a>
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
                    <p class="admin-kicker">Admin / Login</p>
                    <h1>Sign in to the control center</h1>
                    <p class="admin-sub">Manage people, service categories and platform reports from one place.</p>
                </div>
                <span class="admin-chip">Admin</span>
            </header>

            <main class="admin-content">
                <div class="admin-grid two">
                    <section class="admin-card">
                        <div class="admin-card-head">
                            <div>
                                <h2>Secure sign in</h2>
                                <p>This page checks the Admin ID, password and CAPTCHA on the server.</p>
                            </div>
                        </div>

                        <div class="admin-note" role="note">
                            <strong>Server login:</strong> use an Admin ID like <code>ADM-1234</code> and a
                            password with 8+ characters, uppercase, lowercase and a number.
                        </div>

                        <form id="adminLoginForm" method="post" action="" onsubmit="return validateAdminLogin()" onreset="resetAdminLogin()" novalidate>
                            <div class="admin-section">
                                <p class="admin-section-title">Credentials</p>

                                <div class="form-field">
                                    <label for="adminId">Admin ID <span aria-hidden="true">*</span></label>
                                    <input type="text" id="adminId" name="adminId" placeholder="e.g. ADM-1234"
                                           autocomplete="username" aria-describedby="adminIdError" value="<?php echo htmlspecialchars($AdminId); ?>">

                                    <small class="field-error" id="adminIdError" <?php if($AdminIdError == "") echo "hidden"; ?>><?php echo htmlspecialchars($AdminIdError); ?></small>
                                </div>

                                <div class="form-field">
                                    <label for="adminPassword">Password <span aria-hidden="true">*</span></label>
                                    <input type="password" id="adminPassword" name="adminPassword"
                                           autocomplete="current-password" placeholder="Enter your password"
                                           aria-describedby="adminPasswordHelp adminPasswordError">

                                    <small class="hint" id="adminPasswordHelp">At least 8 characters with uppercase, lowercase and a number.</small>
                                    <small class="field-error" id="adminPasswordError" <?php if($PasswordError == "") echo "hidden"; ?>><?php echo htmlspecialchars($PasswordError); ?></small>
                                </div>

                                <div class="form-field">
                                    <label class="choice"><input type="checkbox" id="showPassword" onchange="toggleAdminPassword()"> Show password</label>
                                    <label class="choice"><input type="checkbox" id="rememberMe" name="remember" <?php if($Remember) echo "checked"; ?>> Remember me</label>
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
                                <button type="submit" id="loginButton" class="admin-primary-btn">Login</button>
                                <button type="reset" class="admin-secondary-btn">Clear Form</button>
                            </div>

                            <p id="loginResult" class="result-box <?php echo htmlspecialchars($MessageClass); ?>" role="status" aria-live="polite" <?php if($Message == "") echo "hidden"; ?>><?php echo htmlspecialchars($Message); ?></p>
                        </form>
                    </section>

                    <aside class="admin-card admin-aside">
                        <p class="admin-section-title">Validation rules</p>
                        <ul class="admin-checklist">
                            <li><span>Admin ID</span><code>ADM-1234</code></li>
                            <li><span>Password</span><code>8+ mixed</code></li>
                            <li><span>CAPTCHA</span><code>Math</code></li>
                        </ul>

                        <div class="admin-divider"></div>

                        <p class="admin-section-title">Inside the workspace</p>

                        <ul class="admin-feature-list">
                            <li>Register an administrator profile with permissions.</li>
                            <li>Add platform staff and keep role and team in sync.</li>
                            <li>Create service categories and connect skills.</li>
                            <li>Generate platform reports from database records.</li>
                        </ul>

                        <p class="admin-footnote">
                            New administrator? <a href="AdminRegistration.php">Create an Admin account</a>.
                        </p>
                    </aside>
                </div>
            </main>

            <footer class="admin-footer">SkillBridge BD &middot; Admin Module &middot; Classroom build</footer>
        </div>
    </div>
</body>
</html>
