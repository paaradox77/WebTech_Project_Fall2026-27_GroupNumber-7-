<?php
include "../../Controller/FreelancerLoginController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillBridge BD - Freelancer Login</title>
    <link rel="stylesheet" href="../Design/Style.css">
</head>
<body>
    <nav class="topnav">
        <a href="../../index.html">Home</a>
        <a href="FreelancerLogin.php" class="active">Login</a>
        <a href="FreelancerRegistration.php">Register</a>
        <a href="CreateService.php">Create Service</a>
        <a href="BrowseProjects.php">Browse Projects</a>
        <a href="SubmitProposal.php">Submit Proposal</a>
    </nav>

    <div class="container">
        <p class="page-kicker">Freelancer Portal</p>
        <h2>Freelancer Login</h2>
        <?php if ($successMsg !== ""): ?>
            <p class="success-msg"><?php echo htmlspecialchars($successMsg); ?></p>
        <?php endif; ?>

        <form id="loginForm" method="post" action="">
            <div class="form-group">
                <label for="identifier">Email or Freelancer ID:</label>
                <input type="text" id="identifier" name="identifier" placeholder="rahim@example.com or FRE-1001" value="<?php echo htmlspecialchars($identifier); ?>">
                <span id="identifierError" class="error-msg"><?php echo htmlspecialchars($identifierError); ?></span>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password">
                <span id="passwordError" class="error-msg"><?php echo htmlspecialchars($passwordError); ?></span>
            </div>

            <div class="checkbox-row">
                <input type="checkbox" id="remember" name="remember" <?php if ($remember) echo "checked"; ?>>
                <label for="remember">Remember Me</label>
            </div>

            <button type="submit" id="submitBtn">Login</button>
            <?php if ($lockoutMsg !== ""): ?>
                <p id="lockoutMsg" class="error-msg"><?php echo htmlspecialchars($lockoutMsg); ?></p>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
