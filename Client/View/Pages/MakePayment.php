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
    <title>Make Payment | SkillBridge BD</title>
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
                <a href="HireFreelancer.php">Hire Freelancer</a>
                <a href="MakePayment.php" class="active" aria-current="page">Make Payment</a>
                <a href="ClientLogin.php" data-guest>Login</a>
                <a href="ClientRegistration.php" data-guest>Registration</a>
                <span class="client-user" data-member hidden></span>
                <button type="button" class="client-nav-logout" data-member hidden>Logout</button>
            </nav>
        </div>
    </header>
    <main class="client-container">
        <section class="hero">
            <h2 class="page-title">Make Payment</h2>
        </section>
        <form id="paymentForm" novalidate>
            <section class="panel">
                <div class="form-field">
                    <label class="row-label" for="paymentOrder">Project <span aria-hidden="true">*</span></label>
                    <select id="paymentOrder" name="orderId" required>
                        <option value="">Select a project</option>
                    </select>
                    <small class="field-error" id="paymentOrderError" hidden></small>
                </div>
                <div id="paymentOrderDetails" class="client-selection-info" hidden></div>
                <div class="form-field">
                    <label class="row-label" for="paymentAmount">Amount (BDT) <span aria-hidden="true">*</span></label>
                    <input type="number" id="paymentAmount" name="amount" min="1" step="1" required readonly>
                </div>
                <div class="form-field">
                    <label class="row-label" for="paymentMethod">Payment Method <span aria-hidden="true">*</span></label>
                    <select id="paymentMethod" name="method" required>
                        <option value="">Select a payment method</option>
                        <option value="bKash">bKash</option>
                        <option value="Nagad">Nagad</option>
                    </select>
                    <small class="field-error" id="paymentMethodError" hidden></small>
                </div>
                <div class="form-field">
                    <label class="row-label" for="mobilePaymentNumber">Mobile Banking Number <span aria-hidden="true">*</span></label>
                    <input type="tel" id="mobilePaymentNumber" name="mobileNumber" autocomplete="off" required>
                    <small class="field-error" id="mobilePaymentNumberError" hidden></small>
                </div>
            </section>
            <div class="client-actions">
                <button type="submit" id="submitPayment" class="client-primary-btn">Confirm Payment</button>
            </div>
            <p class="result-box" id="paymentResult" role="status" aria-live="polite" hidden></p>
        </form>
        <section class="client-project-list" aria-labelledby="historyHeading">
            <h3 id="historyHeading">Payment History</h3>
            <div id="paymentHistory" aria-live="polite"></div>
        </section>
    </main>
</body>
</html>
