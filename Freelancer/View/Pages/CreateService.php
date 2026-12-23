<?php
include "../../Controller/CreateServiceController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillBridge BD - Create Service</title>
    <link rel="stylesheet" href="../Design/Style.css">
</head>
<body>
    <nav class="topnav">
        <a href="../../index.html">Home</a>
        <a href="FreelancerLogin.php">Login</a>
        <a href="FreelancerRegistration.php">Register</a>
        <a href="CreateService.php" class="active">Create Service</a>
        <a href="BrowseProjects.php">Browse Projects</a>
        <a href="SubmitProposal.php">Submit Proposal</a>
        <a href="Logout.php">Logout</a>
    </nav>

    <div class="container">
        <p class="page-kicker">Freelancer Portal · <?php echo htmlspecialchars($_SESSION["freelancer_name"] . " (" . $_SESSION["freelancer_code"] . ")"); ?></p>
        <h2>Create a New Service</h2>
        <?php if ($successMsg !== ""): ?>
            <p class="success-msg"><?php echo htmlspecialchars($successMsg); ?></p>
        <?php endif; ?>

        <form id="serviceForm" method="post" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Service Title (10-100 characters):</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>">
                <span id="titleErr" class="error-msg"><?php echo htmlspecialchars($titleErr); ?></span>
            </div>

            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category">
                    <option value="">Select Category</option>
                    <option value="Web Development" <?php if ($category === "Web Development") echo "selected"; ?>>Web Development</option>
                    <option value="Design" <?php if ($category === "Design") echo "selected"; ?>>Design</option>
                    <option value="Digital Marketing" <?php if ($category === "Digital Marketing") echo "selected"; ?>>Digital Marketing</option>
                    <option value="Content Writing" <?php if ($category === "Content Writing") echo "selected"; ?>>Content Writing</option>
                </select>
                <span id="catErr" class="error-msg"><?php echo htmlspecialchars($catErr); ?></span>
            </div>

            <div class="form-group">
                <label for="description">Description (100+ characters):</label>
                <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($description); ?></textarea>
                <span id="descErr" class="error-msg"><?php echo htmlspecialchars($descErr); ?></span>
            </div>

            <div class="form-group">
                <label for="price">Price (BDT &gt; 0):</label>
                <input type="number" id="price" name="price" step="0.01" value="<?php echo htmlspecialchars($price); ?>">
                <span id="priceErr" class="error-msg"><?php echo htmlspecialchars($priceErr); ?></span>
            </div>

            <div class="form-group">
                <label for="deliveryTime">Delivery Time (Days):</label>
                <input type="number" id="deliveryTime" name="deliveryTime" value="<?php echo htmlspecialchars($deliveryTime); ?>">
                <span id="timeErr" class="error-msg"><?php echo htmlspecialchars($timeErr); ?></span>
            </div>

            <div class="form-group">
                <label for="imageFile">Upload Image:</label>
                <input type="file" id="imageFile" name="imageFile" accept="image/*">
                <span id="imgErr" class="error-msg"><?php echo htmlspecialchars($imgErr); ?></span>
            </div>

            <button type="submit">Publish Service</button>
        </form>
    </div>
</body>
</html>
