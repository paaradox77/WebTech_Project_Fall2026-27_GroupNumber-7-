<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard | SkillBridge BD</title>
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
                <a href="ClientDashboard.php" class="active" aria-current="page">Home</a>
                <a href="PostProject.php">Post Project</a>
                <a href="HireFreelancer.php">Hire Freelancer</a>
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
            <h2 class="page-title" id="homeTitle">Hire freelancers in Bangladesh</h2>
            <p class="client-intro">Post a project, hire a freelancer and pay with bKash or Nagad (simulated).</p>
        </section>
        <div class="client-actions" data-guest>
            <a class="client-link-button" href="ClientLogin.php">Login</a>
            <a class="client-link-button" href="ClientRegistration.php">Create Account</a>
        </div>
        <section id="summary" class="client-summary" aria-live="polite" hidden>
            <a href="PostProject.php"><strong id="openCount">0</strong>Open projects</a>
            <a href="HireFreelancer.php"><strong id="hireCount">0</strong>Active hires</a>
            <a href="MakePayment.php"><strong id="dueCount">0</strong>Payments due</a>
        </section>
        <p id="homeMessage" class="client-attempt-message" role="status" hidden></p>
    </main>
</body>
</html>
