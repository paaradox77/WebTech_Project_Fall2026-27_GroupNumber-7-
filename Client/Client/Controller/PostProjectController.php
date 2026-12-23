<?php
// GET  : the logged in client's own projects
// POST : publish a new project, or action=update / action=delete on an Open project
require_once __DIR__ . "/common.php";

// The choices offered by PostProject.php. Add a value here when the page gets a new option.
$allowedCategories = ["UI/UX Design", "Web Development", "Digital Marketing"];
$allowedSkills = ["HTML/CSS", "JavaScript", "Figma"];

$method = onlyMethods(["GET", "POST"]);

$db = new Database();
$client = requireClient($db);

if($method == "GET")
    {
        sendHtml(200, ["ok" => true, "csrf" => getCsrfToken(), "projects" => $db->getProjects($client["id"])]);
    }

checkCsrf();

$Action = postText("action");
$ProjectId = (int) filter_var(postText("projectId"), FILTER_VALIDATE_INT);

if($Action != "" && $Action != "update" && $Action != "delete")
    {
        sendHtml(400, ["ok" => false, "error" => "Unknown action."]);
    }

// Only my own Open project can be changed or removed
if($Action != "" && !$db->findOpenProject($ProjectId, $client["id"]))
    {
        sendHtml(404, ["ok" => false, "error" => "Only your own open projects can be changed."]);
    }

if($Action == "delete")
    {
        // A project with proposals or old orders is closed, so no records are lost
        if($db->projectHasRecords($ProjectId))
            {
                $db->closeProject($ProjectId, $client["id"]);
                sendHtml(200, ["ok" => true, "message" => "Project closed. Its proposals and history are kept."]);
            }
        $db->deleteProject($ProjectId, $client["id"]);
        sendHtml(200, ["ok" => true, "message" => "Project deleted."]);
    }

$Title = trim(postText("projectTitle"));
$Category = trim(postText("category"));
$Description = trim(postText("description"));
$SkillsText = trim(postText("skills"));
$Budget = trim(postText("budget"));
$Deadline = trim(postText("deadline"));

$errors = [];

if($Title == "")
    {
        $errors["projectTitle"] = "Project title is required.";
    }
else if(textLength($Title) < 3 || textLength($Title) > 100)
    {
        $errors["projectTitle"] = "Title must be 3 to 100 characters.";
    }

if($Category == "")
    {
        $errors["category"] = "Please choose a category.";
    }
else if(!in_array($Category, $allowedCategories))
    {
        $errors["category"] = "Choose one of the listed categories.";
    }

if($Description == "")
    {
        $errors["description"] = "Description is required.";
    }
else if(textLength($Description) < 10 || textLength($Description) > 2000)
    {
        $errors["description"] = "Description must be 10 to 2000 characters.";
    }

// skills arrive as one text: "HTML/CSS,Figma"
$skills = [];
if($SkillsText != "")
    {
        $skills = array_unique(explode(",", $SkillsText));
    }
if(count($skills) == 0)
    {
        $errors["skills"] = "Select at least one required skill.";
    }
else
    {
        foreach($skills as $skill)
            {
                if(!in_array($skill, $allowedSkills))
                    {
                        $errors["skills"] = "Choose skills from the list only.";
                    }
            }
    }

$error = validateMoney($Budget, "Budget");
if($error != "") { $errors["budget"] = $error; }

$error = validateFutureDate($Deadline, false);
if($error != "") { $errors["deadline"] = $error; }

if(count($errors) > 0)
    {
        sendHtml(400, ["ok" => false, "errors" => $errors]);
    }

if($Action == "update")
    {
        $db->updateProject($ProjectId, $client["id"], $Title, $Category, $Description, implode(",", $skills), (int) $Budget, $Deadline);
        sendHtml(200, ["ok" => true, "message" => "Project updated."]);
    }

if($db->createProject($client["id"], $Title, $Category, $Description, implode(",", $skills), (int) $Budget, $Deadline))
    {
        sendHtml(201, ["ok" => true, "message" => "Project published successfully."]);
    }

sendHtml(400, ["ok" => false, "error" => "The project could not be saved."]);
?>
