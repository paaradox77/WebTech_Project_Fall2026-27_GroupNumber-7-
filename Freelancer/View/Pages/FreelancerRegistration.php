<?php
include "../../Controller/FreelancerRegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillBridge BD - Freelancer Registration</title>
    <link rel="stylesheet" href="../Design/Style.css">
</head>
<body>
    <nav class="topnav">
        <a href="../../../index.php">Home</a>
        <a href="FreelancerLogin.php">Login</a>
        <a href="FreelancerRegistration.php" class="active">Register</a>
        <a href="CreateService.php">Create Service</a>
        <a href="BrowseProjects.php">Browse Projects</a>
        <a href="SubmitProposal.php">Submit Proposal</a>
    </nav>

    <div class="container">
        <p class="page-kicker">Freelancer Portal</p>
        <h2>Freelancer Registration</h2>
        <?php if ($successMsg !== ""): ?>
            <p class="success-msg"><?php echo htmlspecialchars($successMsg); ?></p>
        <?php endif; ?>

        <form id="regForm" method="post" action="">
            <div class="form-group">
                <label for="fullName">Full Name:</label>
                <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($fullName); ?>">
                <span id="nameErr" class="error-msg"><?php echo htmlspecialchars($nameErr); ?></span>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" onblur="checkEmailAvailability()" value="<?php echo htmlspecialchars($email); ?>">
                <span id="emailAjaxMsg" class="ajax-msg"></span>
                <span id="emailErr" class="error-msg"><?php echo htmlspecialchars($emailErr); ?></span>
            </div>

            <div class="form-group">
                <label for="phone">Bangladesh Phone (+880):</label>
                <input type="text" id="phone" name="phone" placeholder="017xxxxxxxx" value="<?php echo htmlspecialchars($phone); ?>">
                <span id="phoneErr" class="error-msg"><?php echo htmlspecialchars($phoneErr); ?></span>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth (18+):</label>
                <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob); ?>">
                <span id="dobErr" class="error-msg"><?php echo htmlspecialchars($dobErr); ?></span>
            </div>

            <div class="form-group">
                <label for="regPass">Password:</label>
                <input type="password" id="regPass" name="regPass">
                <span id="passErr" class="error-msg"><?php echo htmlspecialchars($passErr); ?></span>
            </div>

            <div class="form-group">
                <label for="confirmPass">Confirm Password:</label>
                <input type="password" id="confirmPass" name="confirmPass">
                <span id="confErr" class="error-msg"><?php echo htmlspecialchars($confErr); ?></span>
            </div>

            <div class="form-group">
                <div class="checkbox-row">
                    <input type="checkbox" id="terms" name="terms" <?php if ($terms) echo "checked"; ?>>
                    <label for="terms">I agree to the terms and conditions</label>
                </div>
                <span id="termsErr" class="error-msg"><?php echo htmlspecialchars($termsErr); ?></span>
            </div>

            <button type="submit">Register</button>
        </form>
    </div>

    <script src="../JS/CheckEmail.js"></script>
</body>
</html>
