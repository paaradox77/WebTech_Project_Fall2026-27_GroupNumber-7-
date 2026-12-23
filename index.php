<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SkillBridge BD connects Bangladeshi freelancers with clients and meaningful work.">
    <title>SkillBridge BD | Freelance Marketplace</title>
    <link rel="stylesheet" href="Design/Style.css">
    <script src="JS/Common.js" defer></script>
    <script src="JS/Index.js" defer></script>
</head>
<body class="home-page">
    <header class="home-header">
        <div class="home-header-inner">
            <a class="home-brand" href="index.php" aria-label="SkillBridge BD home">
                <span class="home-brand-mark" aria-hidden="true">SB</span>
                <span class="home-brand-copy">
                    <strong>SkillBridge BD</strong>
                    <small>Bangladesh's freelance marketplace</small>
                </span>
            </a>
            <nav class="topnav" aria-label="Main navigation">
                <a href="index.php" class="active" aria-current="page">Home</a>
                <a href="Freelancer/View/Pages/FreelancerLogin.php">Freelancer Portal</a>
                <a href="Client/View/Pages/ClientLogin.php">Client Portal</a>
                <a href="Admin/View/Pages/AdminLogin.php">Admin Portal</a>
                <a href="Moderator/View/Pages/ModeratorLogin.php">Moderator Portal</a>
            </nav>
        </div>
    </header>
    <main class="page-shell home-shell">
        <section class="home-hero" aria-labelledby="home-title">
            <p class="home-eyebrow">One marketplace. Every opportunity.</p>
            <h1 id="home-title">Make meaningful work happen.</h1>
            <p>Connect talent with opportunity, grow your business, and keep the marketplace moving.</p>
            <a class="home-hero-link" href="#portals">Explore portals <span aria-hidden="true">↓</span></a>
        </section>

        <section class="portal-section" id="portals" aria-labelledby="portals-title">
            <div class="section-heading">
                <div>
                    <p class="section-kicker">Get started</p>
                    <h2 id="portals-title">Choose your portal</h2>
                </div>
                <p>Pick the space that fits what you need to do.</p>
            </div>
            <div class="user-grid">
                <article class="user-card freelancer">
                    <p class="user-card-kicker">For independent talent</p>
                    <h3>Freelancer</h3>
                    <p>Register, publish services, browse Bangladesh-based projects, and submit proposals.</p>
                    <a class="button" href="Freelancer/View/Pages/FreelancerLogin.php">Open Freelancer Portal</a>
                </article>
                <article class="user-card client">
                    <p class="user-card-kicker">For businesses</p>
                    <h3>Client</h3>
                    <p>Discover local talent and commission work for your business.</p>
                    <a class="button" href="Client/View/Pages/ClientLogin.php">Open Client Portal</a>
                </article>
                <article class="user-card admin">
                    <p class="user-card-kicker">For platform operations</p>
                    <h3>Admin</h3>
                    <p>Manage accounts, marketplace operations, and platform settings.</p>
                    <a class="button" href="Admin/View/Pages/AdminLogin.php">Open Admin Portal</a>
                </article>
                <article class="user-card moderator">
                    <p class="user-card-kicker">For community care</p>
                    <h3>Moderator</h3>
                    <p>Review marketplace content and help keep the community safe.</p>
                    <a class="button" href="Moderator/View/Pages/ModeratorLogin.php">Open Moderator Portal</a>
                </article>
            </div>
        </section>
    </main>
    <footer class="footer home-footer">SkillBridge BD <span>· Made for Bangladesh's freelance community</span></footer>
</body>
</html>
