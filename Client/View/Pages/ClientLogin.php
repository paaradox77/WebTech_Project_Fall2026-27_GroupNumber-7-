<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Login | SkillBridge BD</title>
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
                <a href="ClientLogin.php" class="active" aria-current="page" data-guest>Login</a>
                <a href="ClientRegistration.php" data-guest>Registration</a>
                <span class="client-user" data-member hidden></span>
                <button type="button" class="client-nav-logout" data-member hidden>Logout</button>
            </nav>
        </div>
    </header>
    <main class="client-container">
        <section class="hero">
            <h2 class="page-title">Client Login</h2>
        </section>
        <form id="loginForm" novalidate>
           
        <section class="panel">
                <div class="form-field">
                    <label class="row-label" for="email">Email Address <span aria-hidden="true">*</span></label>
                    <input type="email" id="email" autocomplete="email" required aria-describedby="emailError">
                    <small id="emailError" class="field-error" hidden></small>
                </div>
                <div class="form-field">
                    <label class="row-label" for="password">Password <span aria-hidden="true">*</span></label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required aria-describedby="passwordError">
                    <small id="passwordError" class="field-error" hidden></small>
                </div>
                <div class="form-field">
                    <label class="client-agreement-label" for="rememberMe">
                        <input type="checkbox" id="rememberMe" name="remember">
                        Remember my email on this computer
                    </label>
                </div>
            </section>
            <div class="client-actions">
                <button type="submit" class="client-primary-btn">Login</button>
                <button type="button" id="logoutButton" class="client-secondary-btn" hidden>Logout</button>
            </div>
        </form>
        <p id="loginMessage" class="client-demo-note" role="status" hidden></p>
    </main>
</body>
</html>
