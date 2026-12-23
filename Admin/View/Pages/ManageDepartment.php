<?php
include "../../Controller/ManageDepartmentController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Department | SkillBridge BD</title>

    <link rel="icon" href="../../../Images/logo.png" type="image/png">
    <link rel="stylesheet" href="../Design/Admin.css">

    <script src="../../../JS/Common.js" defer></script>
    <script src="../JS/AdminCommon.js" defer></script>
    <script src="../JS/ManageDepartment.js" defer></script>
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
                <a href="AddStaff.php"><span class="nav-icon">03</span> Add Staff</a>
                <a href="ManageDepartment.php" class="active" aria-current="page"><span class="nav-icon">04</span> Manage Department</a>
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
                    <p class="admin-kicker">Admin / Manage Department</p>
                    <h1>Shape the service catalogue</h1>
                    <p class="admin-sub">Create service categories, set typical budgets and connect the right skills.</p>
                </div>
                <span class="admin-chip">Catalogue</span>
            </header>

            <main class="admin-content">
                <div class="admin-grid two">
                    <section class="admin-card">
                        <div class="admin-card-head">
                            <div>
                                <h2>New service category</h2>
                                <p>Category details are validated and saved to the database.</p>
                            </div>
                        </div>

                        <form id="categoryForm" method="post" action="" onsubmit="return validateDepartmentForm()" onreset="resetDepartmentForm()" novalidate>
                            <div class="admin-section">
                                <p class="admin-section-title">Category information</p>

                                <div class="admin-form-grid">
                                    <div class="form-field">
                                        <label for="deptCode">Category Code <span aria-hidden="true">*</span></label>
                                        <input type="text" id="deptCode" name="deptCode" placeholder="e.g. WEB-01"
                                               autocomplete="off" aria-describedby="deptCodeHelp deptCodeError" value="<?php echo htmlspecialchars($DeptCode); ?>">
                                        <small class="hint" id="deptCodeHelp">Three letters, a hyphen and two digits.</small>
                                        <small class="field-error" id="deptCodeError" <?php if($DeptCodeError == "") echo "hidden"; ?>><?php echo htmlspecialchars($DeptCodeError); ?></small>
                                    </div>

                                    <div class="form-field">
                                        <label for="deptName">Category Name <span aria-hidden="true">*</span></label>
                                        <input type="text" id="deptName" name="deptName" placeholder="e.g. Web Development"
                                               maxlength="40" aria-describedby="deptNameError" value="<?php echo htmlspecialchars($DeptName); ?>">
                                        <small class="field-error" id="deptNameError" <?php if($DeptNameError == "") echo "hidden"; ?>><?php echo htmlspecialchars($DeptNameError); ?></small>
                                    </div>
                                </div>

                                <div class="form-field">
                                    <label for="deptLead">Category Lead <span aria-hidden="true">*</span></label>
                                    <input type="text" id="deptLead" name="deptLead" placeholder="e.g. Ayesha Rahman"
                                           autocomplete="off" aria-describedby="deptLeadError" value="<?php echo htmlspecialchars($DeptLead); ?>">
                                    <small class="field-error" id="deptLeadError" <?php if($DeptLeadError == "") echo "hidden"; ?>><?php echo htmlspecialchars($DeptLeadError); ?></small>
                                </div>

                                <div class="admin-form-grid">
                                    <div class="form-field">
                                        <label for="minBudget">Minimum Budget (BDT) <span aria-hidden="true">*</span></label>
                                        <input type="number" id="minBudget" name="minBudget" min="500" max="5000000" step="1"
                                               placeholder="e.g. 5000" aria-describedby="minBudgetError" value="<?php echo htmlspecialchars($MinBudget); ?>">
                                        <small class="field-error" id="minBudgetError" <?php if($MinBudgetError == "") echo "hidden"; ?>><?php echo htmlspecialchars($MinBudgetError); ?></small>
                                    </div>

                                    <div class="form-field">
                                        <label for="maxBudget">Maximum Budget (BDT) <span aria-hidden="true">*</span></label>
                                        <input type="number" id="maxBudget" name="maxBudget" min="500" max="5000000" step="1"
                                               placeholder="e.g. 50000" aria-describedby="maxBudgetError" value="<?php echo htmlspecialchars($MaxBudget); ?>">
                                        <small class="field-error" id="maxBudgetError" <?php if($MaxBudgetError == "") echo "hidden"; ?>><?php echo htmlspecialchars($MaxBudgetError); ?></small>
                                    </div>
                                </div>
                            </div>

                            <div class="admin-section">
                                <p class="admin-section-title">Category settings</p>

                                <div class="form-field">
                                    <label>Category Status <span aria-hidden="true">*</span></label>
                                    <div class="choice-list admin-choice-group" id="categoryStatusGroup" role="group" aria-describedby="categoryStatusError">
                                        <label class="choice"><input type="radio" name="categoryStatus" value="Open" <?php if($CategoryStatus == "Open") echo "checked"; ?>> Open</label>
                                        <label class="choice"><input type="radio" name="categoryStatus" value="Paused" <?php if($CategoryStatus == "Paused") echo "checked"; ?>> Paused</label>
                                    </div>
                                    <small class="field-error" id="categoryStatusError" <?php if($CategoryStatusError == "") echo "hidden"; ?>><?php echo htmlspecialchars($CategoryStatusError); ?></small>
                                </div>

                                <div class="form-field">
                                    <label>Related Skills <span aria-hidden="true">*</span></label>
                                    <div class="choice-list admin-choice-group" id="categorySkillsGroup" role="group" aria-describedby="categorySkillsError">
                                        <label class="choice"><input type="checkbox" name="categorySkills[]" value="HTML/CSS" <?php if(in_array("HTML/CSS", $CategorySkills)) echo "checked"; ?>> HTML/CSS</label>
                                        <label class="choice"><input type="checkbox" name="categorySkills[]" value="JavaScript" <?php if(in_array("JavaScript", $CategorySkills)) echo "checked"; ?>> JavaScript</label>
                                        <label class="choice"><input type="checkbox" name="categorySkills[]" value="Figma" <?php if(in_array("Figma", $CategorySkills)) echo "checked"; ?>> Figma</label>
                                        <label class="choice"><input type="checkbox" name="categorySkills[]" value="UI/UX Design" <?php if(in_array("UI/UX Design", $CategorySkills)) echo "checked"; ?>> UI/UX Design</label>
                                        <label class="choice"><input type="checkbox" name="categorySkills[]" value="Photoshop" <?php if(in_array("Photoshop", $CategorySkills)) echo "checked"; ?>> Photoshop</label>
                                        <label class="choice"><input type="checkbox" name="categorySkills[]" value="SEO" <?php if(in_array("SEO", $CategorySkills)) echo "checked"; ?>> SEO</label>
                                        <label class="choice"><input type="checkbox" name="categorySkills[]" value="Content Writing" <?php if(in_array("Content Writing", $CategorySkills)) echo "checked"; ?>> Content Writing</label>
                                    </div>
                                    <small class="field-error" id="categorySkillsError" <?php if($CategorySkillsError == "") echo "hidden"; ?>><?php echo htmlspecialchars($CategorySkillsError); ?></small>
                                </div>

                                <div class="form-field">
                                    <label for="description">Category Description <span aria-hidden="true">*</span></label>
                                    <textarea id="description" name="description" rows="5"
                                              placeholder="Describe the services and skills covered by this category (20&ndash;200 characters)."
                                              oninput="updateDescCount()"
                                              aria-describedby="descCount descriptionError"><?php echo htmlspecialchars($Description); ?></textarea>

                                    <small class="hint" id="descCount"><?php echo strlen($Description); ?> / 200 characters (minimum 20)</small>
                                    <small class="field-error" id="descriptionError" <?php if($DescriptionError == "") echo "hidden"; ?>><?php echo htmlspecialchars($DescriptionError); ?></small>
                                </div>
                            </div>

                            <div class="admin-actions">
                                <button type="submit" class="admin-primary-btn">Save Category</button>
                                <button type="reset" class="admin-secondary-btn">Clear Form</button>
                            </div>

                            <p id="categoryResult" class="result-box <?php echo htmlspecialchars($ResultClass); ?>" role="status" aria-live="polite" <?php if($ResultMessage == "") echo "hidden"; ?>><?php echo htmlspecialchars($ResultMessage); ?></p>
                        </form>
                    </section>

                    <aside class="admin-card admin-aside">
                        <p class="admin-section-title">Validation checklist</p>
                        <ul class="admin-feature-list">
                            <li>Code must look like <strong>WEB-01</strong>.</li>
                            <li>Name must be 3&ndash;40 characters.</li>
                            <li>Maximum budget cannot be lower than the minimum.</li>
                            <li>Select at least one related skill.</li>
                            <li>Description must be 20&ndash;200 characters.</li>
                        </ul>

                        <div class="admin-divider"></div>

                        <div class="admin-note" style="margin:0;">
                            The saved category and its selected skills are stored in the database.
                        </div>
                    </aside>
                </div>
            </main>

            <footer class="admin-footer">SkillBridge BD &middot; Admin Module &middot; Classroom build</footer>
        </div>
    </div>
</body>
</html>
