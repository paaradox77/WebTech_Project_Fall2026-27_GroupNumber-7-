<?php
include "../../Controller/SubmitProposalController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillBridge BD - Submit Proposal</title>
    <link rel="stylesheet" href="../Design/Style.css">
</head>
<body>
    <nav class="topnav">
        <a href="../../../index.php">Home</a>
        <a href="FreelancerLogin.php">Login</a>
        <a href="FreelancerRegistration.php">Register</a>
        <a href="CreateService.php">Create Service</a>
        <a href="BrowseProjects.php">Browse Projects</a>
        <a href="SubmitProposal.php" class="active">Submit Proposal</a>
        <a href="Logout.php">Logout</a>
    </nav>

    <div class="container">
        <p class="page-kicker">Freelancer Portal · <?php echo htmlspecialchars($_SESSION["freelancer_name"] . " (" . $_SESSION["freelancer_code"] . ")"); ?></p>
        <h2>Submit Project Proposal</h2>
        <?php if ($successMsg !== ""): ?>
            <p class="success-msg"><?php echo htmlspecialchars($successMsg); ?></p>
        <?php endif; ?>

        <form id="proposalForm" method="post" action="">
            <div class="form-group">
                <label for="projectId">Select Project:</label>
                <select id="projectId" name="projectId">
                    <option value="">-- Choose a Project --</option>
                    <?php foreach ($availableProjects as $proj): ?>
                        <option value="<?php echo (int) $proj["id"]; ?>" <?php if ((string) $projectId === (string) $proj["id"]) echo "selected"; ?>>
                            <?php echo htmlspecialchars($proj["title"] . " (" . $proj["min_budget"] . "-" . $proj["max_budget"] . " BDT)"); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span id="projectErr" class="error-msg"><?php echo htmlspecialchars($projectErr); ?></span>
            </div>

            <div class="form-group">
                <label for="coverLetter">Cover Letter (50+ characters):</label>
                <textarea id="coverLetter" name="coverLetter" rows="5"><?php echo htmlspecialchars($coverLetter); ?></textarea>
                <span id="coverErr" class="error-msg"><?php echo htmlspecialchars($coverErr); ?></span>
            </div>

            <div class="form-group">
                <label for="proposedPrice">Proposed Price (BDT):</label>
                <input type="number" id="proposedPrice" name="proposedPrice" step="0.01" value="<?php echo htmlspecialchars($proposedPrice); ?>">
                <span id="priceErr" class="error-msg"><?php echo htmlspecialchars($priceErr); ?></span>
            </div>

            <div class="form-group">
                <label for="deliveryDays">Delivery Days (1 - 90):</label>
                <input type="number" id="deliveryDays" name="deliveryDays" value="<?php echo htmlspecialchars($deliveryDays); ?>">
                <span id="daysErr" class="error-msg"><?php echo htmlspecialchars($daysErr); ?></span>
            </div>

            <div class="form-group">
                <label for="portfolioUrl">Portfolio URL:</label>
                <input type="url" id="portfolioUrl" name="portfolioUrl" placeholder="https://example.com" value="<?php echo htmlspecialchars($portfolioUrl); ?>">
                <span id="urlErr" class="error-msg"><?php echo htmlspecialchars($urlErr); ?></span>
            </div>

            <button type="submit">Submit Proposal</button>
        </form>
    </div>
</body>
</html>
