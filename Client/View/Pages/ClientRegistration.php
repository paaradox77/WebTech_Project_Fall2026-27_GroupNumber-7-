<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Registration | SkillBridge BD</title>
    <link rel="stylesheet" href="../Design/Client.css">
    <script src="../JS/Common.js" defer></script>
</head>
<body class="client">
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
                <a href="MakePayment.php">Make Payment</a>
                <a href="ClientLogin.php" data-guest>Login</a>
                <a href="ClientRegistration.php" class="active" aria-current="page" data-guest>Registration</a>
                <span class="client-user" data-member hidden></span>
                <button type="button" class="client-nav-logout" data-member hidden>Logout</button>
            </nav>
        </div>
    </header>

    <main class="client-container">
        <section class="hero">
            <h2 class="page-title">Create Your Client Account</h2>
        </section>

        <form id="registrationForm" novalidate>
            <section class="panel">
                <h3 class="panel-title">Client Information</h3>
                <div class="form-field">
                    <label class="row-label" for="fullName">Full Name <span aria-hidden="true">*</span></label>
                    <input type="text" id="fullName" name="fullName" autocomplete="name" required aria-describedby="fullNameError">
                    <small class="field-error" id="fullNameError" hidden></small>
                </div>
                <div class="form-field">
                    <label class="row-label" for="email">Email Address <span aria-hidden="true">*</span></label>
                    <input type="email" id="email" name="email" autocomplete="email" required aria-describedby="emailError">
                    <small class="field-error" id="emailError" hidden></small>
                    <small class="hint" id="emailStatus" role="status"></small>
                </div>
                <div class="form-field">
                    <label class="row-label" for="phone">Mobile Number <span aria-hidden="true">*</span></label>
                    <input type="tel" id="phone" name="phone" autocomplete="tel" inputmode="tel" required aria-describedby="phoneError">
                    <small class="field-error" id="phoneError" hidden></small>
                </div>
                <div class="form-field">
                    <label class="row-label" for="companyName">Company Name (Optional)</label>
                    <input type="text" id="companyName" name="companyName" autocomplete="organization" aria-describedby="companyNameError">
                    <small class="field-error" id="companyNameError" hidden></small>
                </div>
            </section>

            <section class="panel">
                <h3 class="panel-title">Account Information</h3>
                <div class="form-field">
                    <label class="row-label" for="password">Password <span aria-hidden="true">*</span></label>
                    <input type="password" id="password" name="password" autocomplete="new-password" required aria-describedby="passwordError">
                    <small class="field-error" id="passwordError" hidden></small>
                </div>
                <div class="form-field">
                    <label class="row-label" for="confirmPassword">Confirm Password <span aria-hidden="true">*</span></label>
                    <input type="password" id="confirmPassword" name="confirmPassword" autocomplete="new-password" required aria-describedby="confirmPasswordError">
                    <small class="field-error" id="confirmPasswordError" hidden></small>
                </div>
            </section>

            <div class="client-actions">
                <button type="submit" class="client-primary-btn">Create Account</button>
            </div>
            <p id="registrationResult" class="result-box" role="status" aria-live="polite" hidden></p>
        </form>
    </main>


</body>
</html>
