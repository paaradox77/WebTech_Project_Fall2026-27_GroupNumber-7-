<?php
// Protected page: without a login the page is not shown.
session_set_cookie_params(["path" => "/", "httponly" => true, "samesite" => "Lax"]);
session_start();
header("Cache-Control: no-store"); // the Back button after logout asks the server again
if(!isset($_SESSION["client_id"]))
    {
        header("Location: ClientLogin.php?required=1");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Project | SkillBridge BD</title>
    <link rel="stylesheet" href="../Design/Client.css">
    <script src="../JS/Common.js" defer></script>
</head>
<body class="client" data-protected>
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand" href="../../../index.html" aria-label="SkillBridge BD home">
                <span class="brand-mark" aria-hidden="true">SB</span>
                <span class="brand-copy"><strong>SkillBridge BD</strong><small>Bangladesh's freelance marketplace</small></span>
            </a>
            <nav class="topnav" aria-label="Client navigation">
                <a href="ClientDashboard.php">Home</a>
                <a href="PostProject.php" class="active" aria-current="page">Post Project</a>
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
            <h2 class="page-title">Post a New Project</h2>
        </section>

        <form id="postProjectForm" novalidate>
            <section class="panel">
                <h3 class="panel-title">Project Details</h3>
                <div class="form-field">
                    <label class="row-label" for="projectTitle">Project Title <span aria-hidden="true">*</span></label>
                    <input type="text" id="projectTitle" name="projectTitle" required>
                    <small class="field-error" id="projectTitleError" hidden></small>
                </div>
                <div class="form-field">
                    <label class="row-label" for="category">Category <span aria-hidden="true">*</span></label>
                    <select id="category" name="category" required>
                        <option value="">Choose a category</option>
                        <option value="UI/UX Design">UI/UX Design</option>
                        <option value="Web Development">Web Development</option>
                        <option value="Digital Marketing">Digital Marketing</option>
                    </select>
                    <small class="field-error" id="categoryError" hidden></small>
                </div>
                <div class="form-field">
                    <label class="row-label" for="description">Description <span aria-hidden="true">*</span></label>
                    <textarea id="description" name="description" rows="7" required></textarea>
                    <small class="field-error" id="descriptionError" hidden></small>
                </div>
                <div class="form-field">
                    <span class="row-label">Required Skills <span aria-hidden="true">*</span></span>
                    <div id="skillsGroup" class="client-skills" role="group" aria-label="Required skills">
                        <label class="choice"><input type="checkbox" name="skills" value="HTML/CSS"> HTML/CSS</label>
                        <label class="choice"><input type="checkbox" name="skills" value="JavaScript"> JavaScript</label>
                        <label class="choice"><input type="checkbox" name="skills" value="Figma"> Figma</label>
                    </div>
                    <small class="field-error" id="skillsError" hidden></small>
                </div>
            </section>

            <section class="panel">
                <h3 class="panel-title">Budget and Delivery</h3>
                <div class="form-field">
                    <label class="row-label" for="budget">Budget (BDT) <span aria-hidden="true">*</span></label>
                    <input type="number" id="budget" name="budget" min="1" step="1" required>
                    <small class="field-error" id="budgetError" hidden></small>
                </div>
                <div class="form-field">
                    <label class="row-label" for="deadline">Project Deadline <span aria-hidden="true">*</span></label>
                    <input type="date" id="deadline" name="deadline" required>
                    <small class="field-error" id="deadlineError" hidden></small>
                </div>
            </section>

            <div class="client-actions">
                <button type="submit" class="client-primary-btn" id="publishButton">Publish Project</button>
                <button type="button" class="client-secondary-btn" id="cancelEdit" hidden>Cancel Editing</button>
            </div>
            <p id="projectResult" class="result-box" role="status" aria-live="polite" hidden></p>
        </form>

        <section class="client-project-list" aria-labelledby="myProjectsHeading">
            <h3 id="myProjectsHeading">My Published Projects</h3>
            <div id="myProjectsList" aria-live="polite"></div>
        </section>
    </main>


</body>
</html>
