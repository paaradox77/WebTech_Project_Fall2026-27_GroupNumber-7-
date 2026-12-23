<?php
include "../../Controller/BrowseProjectsController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillBridge BD - Browse Projects</title>
    <link rel="stylesheet" href="../Design/Style.css">
</head>
<body>
    <nav class="topnav">
        <a href="../../index.html">Home</a>
        <a href="FreelancerLogin.php">Login</a>
        <a href="FreelancerRegistration.php">Register</a>
        <a href="CreateService.php">Create Service</a>
        <a href="BrowseProjects.php" class="active">Browse Projects</a>
        <a href="SubmitProposal.php">Submit Proposal</a>
        <a href="Logout.php">Logout</a>
    </nav>

    <div class="container container-wide">
        <p class="page-kicker">Freelancer Portal</p>
        <h2>Browse Available Projects</h2>

        <form id="filterForm" method="get" action="" onsubmit="filterProjectsAjax(event)">
            <div class="filter-grid">
                <div class="form-group">
                    <label for="search">Search Project:</label>
                    <input type="text" id="search" name="search" placeholder="Search by title or keyword" value="<?php echo htmlspecialchars($search); ?>">
                </div>

                <div class="form-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category">
                        <option value="">All Categories</option>
                        <option value="Web Development" <?php if ($category === "Web Development") echo "selected"; ?>>Web Development</option>
                        <option value="Design" <?php if ($category === "Design") echo "selected"; ?>>Design</option>
                        <option value="Digital Marketing" <?php if ($category === "Digital Marketing") echo "selected"; ?>>Digital Marketing</option>
                        <option value="Content Writing" <?php if ($category === "Content Writing") echo "selected"; ?>>Content Writing</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="minBudget">Minimum Budget (BDT):</label>
                    <input type="number" id="minBudget" name="minBudget" value="<?php echo htmlspecialchars($minBudget); ?>">
                    <span id="minErr" class="error-msg"><?php echo htmlspecialchars($minErr); ?></span>
                </div>

                <div class="form-group">
                    <label for="maxBudget">Maximum Budget (BDT):</label>
                    <input type="number" id="maxBudget" name="maxBudget" value="<?php echo htmlspecialchars($maxBudget); ?>">
                    <span id="maxErr" class="error-msg"><?php echo htmlspecialchars($maxErr); ?></span>
                </div>

                <div class="form-group">
                    <label for="skill">Required Skill:</label>
                    <input type="text" id="skill" name="skill" placeholder="e.g. PHP, MySQL, CSS" value="<?php echo htmlspecialchars($skill); ?>">
                </div>

                <div class="form-group">
                    <label for="deadline">Deadline Before:</label>
                    <input type="date" id="deadline" name="deadline" value="<?php echo htmlspecialchars($deadline); ?>">
                </div>
            </div>

            <button type="submit">Filter Projects</button>
        </form>

        <hr class="section-divider">
        <h3>Matching Projects</h3>
        <div id="projectsResults">
            <?php if (empty($projects)): ?>
                <p class="empty-state">No projects found matching your criteria.</p>
            <?php else: ?>
                <table class="projects-table">
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Budget (BDT)</th>
                        <th>Deadline</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($projects as $project): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($project["title"]); ?></td>
                            <td><?php echo htmlspecialchars($project["category"]); ?></td>
                            <td><?php echo htmlspecialchars($project["min_budget"] . " - " . $project["max_budget"]); ?></td>
                            <td><?php echo htmlspecialchars($project["deadline"]); ?></td>
                            <td><a class="apply-link" href="SubmitProposal.php?projectId=<?php echo (int) $project["id"]; ?>">Apply</a></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <script src="../JS/BrowseProjectsAjax.js"></script>
</body>
</html>
