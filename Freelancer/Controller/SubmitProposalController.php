<?php
session_start();
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/../Model/activity.php";

if (!isset($_SESSION["freelancer_id"])) {
    header("Location: FreelancerLogin.php");
    exit;
}

$db = new Database();
$availableProjects = $db->getAllOpenProjects();

$projectId = trim($_GET["projectId"] ?? "");
$coverLetter = "";
$proposedPrice = "";
$deliveryDays = "";
$portfolioUrl = "";

$projectErr = "";
$coverErr = "";
$priceErr = "";
$daysErr = "";
$urlErr = "";
$successMsg = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $projectId = trim($_POST["projectId"] ?? "");
    $coverLetter = trim($_POST["coverLetter"] ?? "");
    $proposedPrice = trim($_POST["proposedPrice"] ?? "");
    $deliveryDays = trim($_POST["deliveryDays"] ?? "");
    $portfolioUrl = trim($_POST["portfolioUrl"] ?? "");

    $selectedProject = null;
    if ($projectId === "" || !ctype_digit($projectId)) {
        $projectErr = "Please select a project.";
    } else {
        $selectedProject = $db->getProjectById((int) $projectId);
        if ($selectedProject === null) {
            $projectErr = "Selected project does not exist.";
        } elseif ($db->hasProposed((int) $projectId, (int) $_SESSION["freelancer_id"])) {
            $projectErr = "You have already submitted a proposal for this project.";
        }
    }

    if (strlen($coverLetter) < 50) {
        $coverErr = "Cover letter must be at least 50 characters.";
    }

    if ($proposedPrice === "" || !is_numeric($proposedPrice) || (float) $proposedPrice <= 0) {
        $priceErr = "Proposed price must be greater than 0.";
    } elseif ($selectedProject !== null) {
        $minB = (float) $selectedProject["min_budget"];
        $maxB = (float) $selectedProject["max_budget"];
        if ((float) $proposedPrice < $minB || (float) $proposedPrice > $maxB) {
            $priceErr = "Proposed price must be between {$minB} and {$maxB} BDT.";
        }
    }

    if ($deliveryDays === "" || !ctype_digit($deliveryDays) || (int) $deliveryDays < 1 || (int) $deliveryDays > 90) {
        $daysErr = "Delivery days must be between 1 and 90.";
    }

    if ($portfolioUrl === "" || !filter_var($portfolioUrl, FILTER_VALIDATE_URL)) {
        $urlErr = "Please enter a valid portfolio URL (e.g., https://example.com).";
    }

    if ($projectErr === "" && $coverErr === "" && $priceErr === "" && $daysErr === "" && $urlErr === "") {
        $ok = $db->submitProposal(
            (int) $projectId,
            (int) $_SESSION["freelancer_id"],
            $coverLetter,
            (float) $proposedPrice,
            (int) $deliveryDays,
            $portfolioUrl
        );

        if ($ok) {
            appendFreelancerActivity([
                "event" => "proposal_submitted",
                "freelancer_id" => (int) $_SESSION["freelancer_id"],
                "project_id" => (int) $projectId,
                "proposed_price" => (float) $proposedPrice,
                "timestamp" => date(DATE_ATOM),
            ]);
            $successMsg = "Proposal submitted successfully!";
            $coverLetter = $proposedPrice = $deliveryDays = $portfolioUrl = "";
        } else {
            $projectErr = "Could not submit proposal. Please try again.";
        }
    }
}
