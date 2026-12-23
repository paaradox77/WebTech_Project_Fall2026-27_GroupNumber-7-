<?php
include "../../Controller/GenerateReportController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Report | SkillBridge BD</title>
    <link rel="icon" href="../../../Images/logo.png" type="image/png">
    <link rel="stylesheet" href="../Design/Admin.css">
    <script src="../../../JS/Common.js" defer></script>
    <script src="../JS/AdminCommon.js" defer></script>
    <script src="../JS/GenerateReport.js" defer></script>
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
                <a href="ManageDepartment.php"><span class="nav-icon">04</span> Manage Department</a>
                <a href="GenerateReport.php" class="active" aria-current="page"><span class="nav-icon">05</span> Generate Report</a>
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
                    <p class="admin-kicker">Admin / Generate Report</p>
                    <h1>Turn activity into insight</h1>
                    <p class="admin-sub">Choose a report type and a past date range, then generate the report from database records.</p>
                </div>
                <span class="admin-chip">Analytics</span>
            </header>

            <main class="admin-content">
                <div class="admin-grid two">
                    <section class="admin-card">
                        <div class="admin-card-head">
                            <div>
                                <h2>Report settings</h2>
                                <p>The report file is generated and saved in private storage.</p>
                            </div>
                        </div>

                        <form id="reportForm" method="post" action="" onsubmit="return validateReportForm()" onreset="resetReportForm()" novalidate>
                            <div class="admin-section">
                                <p class="admin-section-title">Scope and dates</p>

                                <div class="admin-form-grid">
                                    <div class="form-field">
                                        <label for="reportType">Report Type <span aria-hidden="true">*</span></label>
                                        <select id="reportType" name="reportType" aria-describedby="reportTypeError">
                                            <option value="">Choose a report</option>
                                            <option value="Project Activity" <?php if($ReportType == "Project Activity") echo "selected"; ?>>Project Activity</option>
                                            <option value="Platform Revenue" <?php if($ReportType == "Platform Revenue") echo "selected"; ?>>Platform Revenue</option>
                                            <option value="Freelancer Performance" <?php if($ReportType == "Freelancer Performance") echo "selected"; ?>>Freelancer Performance</option>
                                            <option value="Client Engagement" <?php if($ReportType == "Client Engagement") echo "selected"; ?>>Client Engagement</option>
                                            <option value="Dispute Resolution" <?php if($ReportType == "Dispute Resolution") echo "selected"; ?>>Dispute Resolution</option>
                                        </select>
                                        <small class="field-error" id="reportTypeError" <?php if($ReportTypeError == "") echo "hidden"; ?>><?php echo htmlspecialchars($ReportTypeError); ?></small>
                                    </div>

                                    <div class="form-field">
                                        <label for="userType">User Type <span aria-hidden="true">*</span></label>
                                        <select id="userType" name="userType" aria-describedby="userTypeError">
                                            <option value="">Choose a user type</option>
                                            <option value="All Users" <?php if($UserType == "All Users") echo "selected"; ?>>All Users</option>
                                            <option value="Freelancers" <?php if($UserType == "Freelancers") echo "selected"; ?>>Freelancers</option>
                                            <option value="Clients" <?php if($UserType == "Clients") echo "selected"; ?>>Clients</option>
                                            <option value="Platform Staff" <?php if($UserType == "Platform Staff") echo "selected"; ?>>Platform Staff</option>
                                        </select>
                                        <small class="field-error" id="userTypeError" <?php if($UserTypeError == "") echo "hidden"; ?>><?php echo htmlspecialchars($UserTypeError); ?></small>
                                    </div>

                                    <div class="form-field">
                                        <label for="fromDate">From Date <span aria-hidden="true">*</span></label>
                                        <input type="date" id="fromDate" name="fromDate" aria-describedby="fromDateError" value="<?php echo htmlspecialchars($FromDate); ?>">
                                        <small class="field-error" id="fromDateError" <?php if($FromDateError == "") echo "hidden"; ?>><?php echo htmlspecialchars($FromDateError); ?></small>
                                    </div>

                                    <div class="form-field">
                                        <label for="toDate">To Date <span aria-hidden="true">*</span></label>
                                        <input type="date" id="toDate" name="toDate" aria-describedby="toDateHelp toDateError" value="<?php echo htmlspecialchars($ToDate); ?>">
                                        <small class="hint" id="toDateHelp">Past dates only; at most 366 days.</small>
                                        <small class="field-error" id="toDateError" <?php if($ToDateError == "") echo "hidden"; ?>><?php echo htmlspecialchars($ToDateError); ?></small>
                                    </div>
                                </div>
                            </div>

                            <div class="admin-section">
                                <p class="admin-section-title">Content and format</p>

                                <div class="form-field">
                                    <label>Include Sections <span aria-hidden="true">*</span> <span class="hint">(select at least two)</span></label>
                                    <div class="choice-list admin-choice-group" id="sectionsGroup" role="group" aria-describedby="sectionsError">
                                        <label class="choice"><input type="checkbox" name="sections[]" value="Summary" <?php if(in_array("Summary", $Sections)) echo "checked"; ?>> Summary</label>
                                        <label class="choice"><input type="checkbox" name="sections[]" value="Charts" <?php if(in_array("Charts", $Sections)) echo "checked"; ?>> Charts</label>
                                        <label class="choice"><input type="checkbox" name="sections[]" value="Detailed Table" <?php if(in_array("Detailed Table", $Sections)) echo "checked"; ?>> Detailed Table</label>
                                        <label class="choice"><input type="checkbox" name="sections[]" value="Comments" <?php if(in_array("Comments", $Sections)) echo "checked"; ?>> Comments</label>
                                    </div>
                                    <small class="field-error" id="sectionsError" <?php if($SectionsError == "") echo "hidden"; ?>><?php echo htmlspecialchars($SectionsError); ?></small>
                                </div>

                                <div class="form-field">
                                    <label>File Format <span aria-hidden="true">*</span></label>
                                    <div class="choice-list admin-choice-group" id="formatGroup" role="group" aria-describedby="formatError">
                                        <label class="choice"><input type="radio" name="format" value="PDF" <?php if($Format == "PDF") echo "checked"; ?>> PDF</label>
                                        <label class="choice"><input type="radio" name="format" value="Excel" <?php if($Format == "Excel") echo "checked"; ?>> Excel</label>
                                        <label class="choice"><input type="radio" name="format" value="CSV" <?php if($Format == "CSV") echo "checked"; ?>> CSV</label>
                                    </div>
                                    <small class="hint">CSV files cannot include charts. PDF opens as a printable report.</small>
                                    <small class="field-error" id="formatError" <?php if($FormatError == "") echo "hidden"; ?>><?php echo htmlspecialchars($FormatError); ?></small>
                                </div>

                                <div class="form-field">
                                    <label for="sendTo">Send Report To <span aria-hidden="true">*</span></label>
                                    <input type="email" id="sendTo" name="sendTo" placeholder="e.g. reports@skillbridge.bd"
                                           autocomplete="email" aria-describedby="sendToError" value="<?php echo htmlspecialchars($SendTo); ?>">
                                    <small class="field-error" id="sendToError" <?php if($SendToError == "") echo "hidden"; ?>><?php echo htmlspecialchars($SendToError); ?></small>
                                </div>
                            </div>

                            <div class="admin-actions">
                                <button type="submit" class="admin-primary-btn">Generate Report</button>
                                <button type="reset" class="admin-secondary-btn">Clear Form</button>
                            </div>

                            <p id="reportResult" class="result-box <?php echo htmlspecialchars($ResultClass); ?>" role="status" aria-live="polite" <?php if($ResultMessage == "") echo "hidden"; ?>>
                                <?php echo htmlspecialchars($ResultMessage); ?>
                                <?php if($GeneratedReportId > 0) { ?>
                                    <a href="../../Controller/GenerateReportController.php?download=<?php echo $GeneratedReportId; ?>" target="_blank">Download Report</a>
                                <?php } ?>
                            </p>
                        </form>
                    </section>

                    <aside class="admin-card admin-aside">
                        <p class="admin-section-title">Report guardrails</p>
                        <ul class="admin-feature-list">
                            <li>Both dates must be in the past.</li>
                            <li>From date cannot be after To date.</li>
                            <li>A report can cover at most 366 days.</li>
                            <li>Choose at least two content sections.</li>
                            <li>CSV exports cannot include charts.</li>
                        </ul>

                        <div class="admin-divider"></div>

                        <div class="admin-note" style="margin:0;">
                            The recipient address is saved with the report record. Email delivery is not performed.
                        </div>
                    </aside>
                </div>
            </main>

            <footer class="admin-footer">SkillBridge BD &middot; Admin Module &middot; Classroom build</footer>
        </div>
    </div>
</body>
</html>
