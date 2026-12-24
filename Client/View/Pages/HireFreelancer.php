<?php
// Protected page: without a login the page is not shown.
session_set_cookie_params(["path" => "/", "httponly" => true, "samesite" => "Lax"]);
session_start();
header("Cache-Control: no-store"); // the Back button after logout asks the server again
if(!isset($_SESSION["client_id"]))
    {
        header("Location: ClientLogin.php?required=1");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hire Freelancer | SkillBridge BD</title>
    <link rel="stylesheet" href="../Design/Client.css">
    <script src="../JS/Common.js" defer></script>
</head>
<body class="client" data-protected>
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand" href="../../../index.html" aria-label="SkillBridge BD home">
                <span class="brand-mark" aria-hidden="true">SB</span>
                <span class="brand-copy"><strong>SkillBridge BD</strong><small>Bangladesh's freelance marketplace</small></span>
            </a>
            <nav class="topnav" aria-label="Client navigation">
                <a href="ClientDashboard.php">Home</a>
                <a href="PostProject.php">Post Project</a>
                <a href="HireFreelancer.php" class="active" aria-current="page">Hire Freelancer</a>
                <a href="MakePayment.php">Make Payment</a>
                <a href="ClientLogin.php" data-guest>Login</a>
                <a href="ClientRegistration.php" data-guest>Registration</a>
                <span class="client-user" data-member hidden></span>
                <button type="button" class="client-nav-logout" data-member hidden>Logout</button>
            </nav>
        </div>
    </header>

    <main class="client-container">
        <section class="hero">
            <h2 class="page-title">Hire a Freelancer</h2>
        </section>

        <form id="hireForm" novalidate>
            <section class="panel">
                <h3 class="panel-title">Choose a Project and Freelancer</h3>
                <div class="form-field">
                    <label class="row-label" for="hireProject">My Open Project <span aria-hidden="true">*</span></label>
                    <select id="hireProject" name="projectId" required aria-describedby="hireProjectError">
                        <option value="">Select your project</option>
                    </select>
                    <small class="field-error" id="hireProjectError" hidden></small>
                </div>
                <div id="selectedProjectInfo" class="client-selection-info" aria-live="polite" hidden></div>
                <div class="form-field">
                    <label class="row-label" for="hireFreelancer">Freelancer <span aria-hidden="true">*</span></label>
                    <select id="hireFreelancer" name="freelancerId" required aria-describedby="hireFreelancerError">
                        <option value="">Select a freelancer</option>
                    </select>
                    <small class="field-error" id="hireFreelancerError" hidden></small>
                </div>
                <div id="selectedFreelancerInfo" class="client-selection-info" aria-live="polite" hidden></div>
                <div id="relatedProposalInfo" class="client-proposal-info" aria-live="polite" hidden></div>
            </section>

            <section class="panel">
                <h3 class="panel-title">Hiring Agreement</h3>
                <div class="form-field">
                    <label class="row-label" for="agreedPrice">Agreed Price (BDT) <span aria-hidden="true">*</span></label>
                    <input type="number" id="agreedPrice" name="agreedPrice" min="1" step="1" required aria-describedby="agreedPriceError">
                    <small class="field-error" id="agreedPriceError" hidden></small>
                </div>
                <div class="form-field">
                    <label class="row-label" for="deliveryDeadline">Delivery Deadline <span aria-hidden="true">*</span></label>
                    <input type="date" id="deliveryDeadline" name="deliveryDeadline" required aria-describedby="deliveryDeadlineError">
                    <small class="field-error" id="deliveryDeadlineError" hidden></small>
                </div>
                <div class="form-field">
                    <span class="row-label">Agreement <span aria-hidden="true">*</span></span>
                    <label class="client-agreement-label" for="hireAgreement">
                        <input type="checkbox" id="hireAgreement" name="agreement" required>
                        I agree to hire the selected freelancer at the agreed price and deadline.
                    </label>
                    <small class="field-error" id="hireAgreementError" hidden></small>
                </div>
            </section>

            <div class="client-actions">
                <button type="submit" id="confirmHireButton" class="client-primary-btn">Confirm Hiring</button>
            </div>
            <p id="hireResult" class="result-box" role="status" aria-live="polite" hidden></p>
        </form>

        <section class="client-project-list" aria-labelledby="hiresHeading">
            <h3 id="hiresHeading">My Hired Freelancers</h3>
            <div id="myHiresList" aria-live="polite"></div>
        </section>
    </main>


</body>
</html>
