<?php
include "../../Controller/AddStaffController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Platform Staff | SkillBridge BD</title>

    <link rel="icon" href="../../../Images/logo.png" type="image/png">
    <link rel="stylesheet" href="../Design/Admin.css">

    <script src="../../../JS/Common.js" defer></script>
    <script src="../JS/AdminCommon.js" defer></script>
    <script src="../JS/AddStaff.js" defer></script>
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
                <a href="AdminRegistration.php"><span class="nav-icon">02</span> Registration</a>
                <a href="AddStaff.php" class="active" aria-current="page"><span class="nav-icon">03</span> Add Staff</a>
                <a href="ManageDepartment.php"><span class="nav-icon">04</span> Manage Department</a>
                <a href="GenerateReport.php"><span class="nav-icon">05</span> Generate Report</a>
            </nav>

            <div class="admin-sidebar-footer">
                <p>Classroom demo build</p>
                <a href="../../Controller/LogoutController.php">Log Out</a>
                <a href="../../../index.html">&larr; Back to public site</a>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div>
                    <p class="admin-kicker">Admin / Add Staff</p>
                    <h1>Build the platform team</h1>
                    <p class="admin-sub">Add a staff record and keep the selected role aligned with its platform team.</p>
                </div>
                <span class="admin-chip">People</span>
            </header>

            <main class="admin-content">
                <div class="admin-grid two">
                    <section class="admin-card">
                        <div class="admin-card-head">
                            <div>
                                <h2>New staff member</h2>
                                <p>Staff details are validated and saved to the database.</p>
                            </div>
                        </div>

                        <form id="addStaffForm" method="post" action="" onsubmit="return validateAddStaffForm()" onreset="resetAddStaffForm()" novalidate>
                            <div class="admin-section">
                                <p class="admin-section-title">Role and identity</p>

                                <div class="form-field">
                                    <label>Team Role <span aria-hidden="true">*</span></label>
                                    <div class="choice-list admin-choice-group" id="staffRoleGroup" role="group" aria-describedby="staffRoleError">
                                        <label class="choice"><input type="radio" name="staffRole" value="Platform Support Specialist" <?php if($StaffRole == "Platform Support Specialist") echo "checked"; ?>> Platform Support Specialist</label>
                                        <label class="choice"><input type="radio" name="staffRole" value="Trust &amp; Safety Moderator" <?php if($StaffRole == "Trust & Safety Moderator") echo "checked"; ?>> Trust &amp; Safety Moderator</label>
                                        <label class="choice"><input type="radio" name="staffRole" value="Operations Coordinator" <?php if($StaffRole == "Operations Coordinator") echo "checked"; ?>> Operations Coordinator</label>
                                        <label class="choice"><input type="radio" name="staffRole" value="Finance Assistant" <?php if($StaffRole == "Finance Assistant") echo "checked"; ?>> Finance Assistant</label>
                                    </div>
                                    <small class="field-error" id="staffRoleError" <?php if($StaffRoleError == "") echo "hidden"; ?>><?php echo htmlspecialchars($StaffRoleError); ?></small>
                                </div>

                                <div class="admin-form-grid">
                                    <div class="form-field">
                                        <label for="staffName">Full Name <span aria-hidden="true">*</span></label>
                                        <input type="text" id="staffName" name="staffName" autocomplete="name"
                                               placeholder="e.g. Ayesha Rahman" aria-describedby="staffNameError" value="<?php echo htmlspecialchars($StaffName); ?>">
                                        <small class="field-error" id="staffNameError" <?php if($StaffNameError == "") echo "hidden"; ?>><?php echo htmlspecialchars($StaffNameError); ?></small>
                                    </div>

                                    <div class="form-field">
                                        <label for="staffEmail">Email <span aria-hidden="true">*</span></label>
                                        <input type="email" id="staffEmail" name="staffEmail" autocomplete="email"
                                               placeholder="e.g. ayesha@skillbridge.bd" aria-describedby="staffEmailError" value="<?php echo htmlspecialchars($StaffEmail); ?>">
                                        <small class="field-error" id="staffEmailError" <?php if($StaffEmailError == "") echo "hidden"; ?>><?php echo htmlspecialchars($StaffEmailError); ?></small>
                                    </div>
                                </div>

                                <div class="form-field">
                                    <label for="staffPhone">Bangladesh Mobile Number <span aria-hidden="true">*</span></label>
                                    <input type="tel" id="staffPhone" name="staffPhone" autocomplete="tel" inputmode="tel"
                                           placeholder="e.g. 01712345678" aria-describedby="staffPhoneHelp staffPhoneError" value="<?php echo htmlspecialchars($StaffPhone); ?>">
                                    <small class="hint" id="staffPhoneHelp">Use 01XXXXXXXXX or +8801XXXXXXXXX.</small>
                                    <small class="field-error" id="staffPhoneError" <?php if($StaffPhoneError == "") echo "hidden"; ?>><?php echo htmlspecialchars($StaffPhoneError); ?></small>
                                </div>
                            </div>

                            <div class="admin-section">
                                <p class="admin-section-title">Employment details</p>

                                <div class="admin-form-grid">
                                    <div class="form-field">
                                        <label for="department">Platform Team <span aria-hidden="true">*</span></label>
                                        <select id="department" name="department" aria-describedby="departmentError">
                                            <option value="">Choose a team</option>
                                            <option value="Client Support" <?php if($Department == "Client Support") echo "selected"; ?>>Client Support</option>
                                            <option value="Trust & Safety" <?php if($Department == "Trust & Safety") echo "selected"; ?>>Trust &amp; Safety</option>
                                            <option value="Platform Operations" <?php if($Department == "Platform Operations") echo "selected"; ?>>Platform Operations</option>
                                            <option value="Finance" <?php if($Department == "Finance") echo "selected"; ?>>Finance</option>
                                        </select>
                                        <small class="field-error" id="departmentError" <?php if($DepartmentError == "") echo "hidden"; ?>><?php echo htmlspecialchars($DepartmentError); ?></small>
                                    </div>

                                    <div class="form-field">
                                        <label for="employmentType">Employment Type <span aria-hidden="true">*</span></label>
                                        <select id="employmentType" name="employmentType" aria-describedby="employmentTypeError">
                                            <option value="">Choose a type</option>
                                            <option value="Full-time" <?php if($EmploymentType == "Full-time") echo "selected"; ?>>Full-time</option>
                                            <option value="Part-time" <?php if($EmploymentType == "Part-time") echo "selected"; ?>>Part-time</option>
                                            <option value="Contract" <?php if($EmploymentType == "Contract") echo "selected"; ?>>Contract</option>
                                        </select>
                                        <small class="field-error" id="employmentTypeError" <?php if($EmploymentTypeError == "") echo "hidden"; ?>><?php echo htmlspecialchars($EmploymentTypeError); ?></small>
                                    </div>

                                    <div class="form-field">
                                        <label for="startDate">Start Date <span aria-hidden="true">*</span></label>
                                        <input type="date" id="startDate" name="startDate" aria-describedby="startDateHelp startDateError" value="<?php echo htmlspecialchars($StartDate); ?>">
                                        <small class="hint" id="startDateHelp">Within the past 10 years or the next 30 days.</small>
                                        <small class="field-error" id="startDateError" <?php if($StartDateError == "") echo "hidden"; ?>><?php echo htmlspecialchars($StartDateError); ?></small>
                                    </div>

                                    <div class="form-field">
                                        <label for="salary">Monthly Salary (BDT) <span aria-hidden="true">*</span></label>
                                        <input type="number" id="salary" name="salary" min="10000" max="500000" step="1"
                                               placeholder="e.g. 30000" aria-describedby="salaryError" value="<?php echo htmlspecialchars($Salary); ?>">
                                        <small class="field-error" id="salaryError" <?php if($SalaryError == "") echo "hidden"; ?>><?php echo htmlspecialchars($SalaryError); ?></small>
                                    </div>
                                </div>
                            </div>

                            <div class="admin-actions">
                                <button type="submit" class="admin-primary-btn">Add Staff</button>
                                <button type="reset" class="admin-secondary-btn">Clear Form</button>
                            </div>

                            <p id="staffResult" class="result-box <?php echo htmlspecialchars($ResultClass); ?>" role="status" aria-live="polite" <?php if($ResultMessage == "") echo "hidden"; ?>><?php echo htmlspecialchars($ResultMessage); ?></p>
                        </form>
                    </section>

                    <aside class="admin-card admin-aside">
                        <p class="admin-section-title">Role to team mapping</p>

                        <ul class="admin-checklist">
                            <li><span>Support Specialist</span><code>Client Support</code></li>
                            <li><span>Safety Moderator</span><code>Trust &amp; Safety</code></li>
                            <li><span>Operations Coordinator</span><code>Platform Operations</code></li>
                            <li><span>Finance Assistant</span><code>Finance</code></li>
                        </ul>

                        <div class="admin-divider"></div>

                        <p class="admin-section-title">Salary guardrails</p>
                        <ul class="admin-feature-list">
                            <li>Salary must be between 10,000 and 500,000 BDT.</li>
                            <li>Part-time roles cannot exceed 100,000 BDT.</li>
                            <li>Start dates may be up to 10 years back or 30 days ahead.</li>
                        </ul>
                    </aside>
                </div>
            </main>

            <footer class="admin-footer">SkillBridge BD &middot; Admin Module &middot; Classroom build</footer>
        </div>
    </div>
</body>
</html>
