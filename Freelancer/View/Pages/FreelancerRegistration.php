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

        <div class="info-banner">
            <strong>Registration Guidelines:</strong> Choose a unique Freelancer ID (<code>FRE-1234</code>), provide a valid email and Bangladesh phone number, be at least 18 years old, and set a strong password.
        </div>

        <?php if ($successMsg !== ""): ?>
            <p class="success-msg"><?php echo htmlspecialchars($successMsg); ?></p>
        <?php endif; ?>

        <form id="regForm" method="post" action="">
            <div class="form-group">
                <label for="fullName">Full Name:</label>
                <input type="text" id="fullName" name="fullName" placeholder="e.g. Rahim Ahmed" value="<?php echo htmlspecialchars($fullName); ?>">
                <small class="field-hint">Enter at least 3 characters.</small>
                <span id="nameErr" class="error-msg"><?php echo htmlspecialchars($nameErr); ?></span>
            </div>

            <div class="form-group">
                <label for="freelancerId">Freelancer ID:</label>
                <input type="text" id="freelancerId" name="freelancerId" placeholder="e.g. FRE-1005" oninput="checkFreelancerIdAvailability()" value="<?php echo htmlspecialchars($freelancerId); ?>">
                <small class="field-hint">Format: <code>FRE-XXXX</code> (4 digits after <code>FRE-</code>). Used with email to log in.</small>
                <span id="freelancerIdAjaxMsg" class="ajax-msg"></span>
                <span id="idErr" class="error-msg"><?php echo htmlspecialchars($idErr); ?></span>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="e.g. rahim@example.com" onblur="checkEmailAvailability()" value="<?php echo htmlspecialchars($email); ?>">
                <small class="field-hint">Enter a valid, unique email address (e.g., <code>name@example.com</code>).</small>
                <span id="emailAjaxMsg" class="ajax-msg"></span>
                <span id="emailErr" class="error-msg"><?php echo htmlspecialchars($emailErr); ?></span>
            </div>

            <div class="form-group">
                <label for="phone">Bangladesh Phone:</label>
                <input type="text" id="phone" name="phone" placeholder="e.g. 01712345678" value="<?php echo htmlspecialchars($phone); ?>">
                <small class="field-hint">11-digit Bangladesh mobile number starting with <code>013</code>–<code>019</code>.</small>
                <span id="phoneErr" class="error-msg"><?php echo htmlspecialchars($phoneErr); ?></span>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth (18+):</label>
                <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob); ?>">
                <small class="field-hint">You must be at least 18 years old to register.</small>
                <span id="dobErr" class="error-msg"><?php echo htmlspecialchars($dobErr); ?></span>
            </div>

            <div class="form-group">
                <label for="regPass">Password:</label>
                <input type="password" id="regPass" name="regPass" placeholder="At least 6 characters">
                <small class="field-hint">Minimum 6 characters, containing at least 1 letter and 1 number (e.g., <code>Abc123</code>).</small>
                <span id="passErr" class="error-msg"><?php echo htmlspecialchars($passErr); ?></span>
            </div>

            <div class="form-group">
                <label for="confirmPass">Confirm Password:</label>
                <input type="password" id="confirmPass" name="confirmPass" placeholder="Re-enter your password">
                <small class="field-hint">Must match the password entered above.</small>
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
