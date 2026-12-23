<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

$isAjax = isset($_GET["ajax"]) && $_GET["ajax"] === "1";

if (!isset($_SESSION["freelancer_id"])) {
    if ($isAjax) {
        http_response_code(401);
        header("Content-Type: text/html; charset=utf-8");
        echo '<p class="error-msg">Session expired. Please log in again.</p>';
        exit;
    }
    header("Location: FreelancerLogin.php");
    exit;
}

function validateBudget(string $value, string $label): string
{
    if ($value !== "" && (!is_numeric($value) || (float) $value < 0)) {
        return "{$label} must be 0 or greater.";
    }
    return "";
}

function renderProjectsHtml(array $projects): string
{
    if (empty($projects)) {
        return '<p class="empty-state">No projects found matching your criteria.</p>';
    }

    $html = '<table class="projects-table">';
    $html .= "<tr><th>Title</th><th>Category</th><th>Budget (BDT)</th><th>Deadline</th><th>Action</th></tr>";
    foreach ($projects as $project) {
        $html .= "<tr>";
        $html .= "<td>" . htmlspecialchars($project["title"]) . "</td>";
        $html .= "<td>" . htmlspecialchars($project["category"]) . "</td>";
        $html .= "<td>" . htmlspecialchars($project["min_budget"] . " - " . $project["max_budget"]) . "</td>";
        $html .= "<td>" . htmlspecialchars($project["deadline"]) . "</td>";
        $html .= '<td><a class="apply-link" href="SubmitProposal.php?projectId=' . (int) $project["id"] . '">Apply</a></td>';
        $html .= "</tr>";
    }
    $html .= "</table>";
    return $html;
}

$search = trim($_GET["search"] ?? "");
$category = trim($_GET["category"] ?? "");
$minBudget = trim($_GET["minBudget"] ?? "");
$maxBudget = trim($_GET["maxBudget"] ?? "");
$skill = trim($_GET["skill"] ?? "");
$deadline = trim($_GET["deadline"] ?? "");

$minErr = validateBudget($minBudget, "Minimum budget");
$maxErr = validateBudget($maxBudget, "Maximum budget");
if ($minErr === "" && $maxErr === "" && $minBudget !== "" && $maxBudget !== "" && (float) $minBudget > (float) $maxBudget) {
    $minErr = "Minimum budget cannot exceed maximum budget.";
}

$db = new Database();
$categories = $db->getCategories();
$projects = ($minErr === "" && $maxErr === "")
    ? $db->getProjects($search, $category, $minBudget, $maxBudget, $skill, $deadline)
    : [];

if ($isAjax) {
    header("Content-Type: text/html; charset=utf-8");
    if ($minErr !== "" || $maxErr !== "") {
        echo '<p class="error-msg">' . htmlspecialchars(trim($minErr . " " . $maxErr)) . "</p>";
        exit;
    }
    echo renderProjectsHtml($projects);
    exit;
}
