<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

if (!isset($_SESSION["freelancer_id"])) {
    header("Location: FreelancerLogin.php");
    exit;
}

function validateCoverLetter(string $coverLetter): string
{
    if (strlen($coverLetter) < 50) {
        return "Cover letter must be at least 50 characters.";
    }
    return "";
}

function validateProposedPrice(string $price, ?array $selectedProject): string
{
    if ($price === "" || !is_numeric($price) || (float) $price <= 0) {
        return "Proposed price must be greater than 0.";
    }
    if ($selectedProject !== null) {
        $minB = (float) $selectedProject["min_budget"];
        $maxB = (float) $selectedProject["max_budget"];
        if ((float) $price < $minB || (float) $price > $maxB) {
            return "Proposed price must be between {$minB} and {$maxB} BDT.";
        }
    }
    return "";
}

function validateDeliveryDays(string $days): string
{
    if ($days === "" || !ctype_digit($days) || (int) $days < 1 || (int) $days > 90) {
        return "Delivery days must be between 1 and 90.";
    }
    return "";
}

function validatePortfolioUrl(string $url): string
{
    if ($url === "" || !filter_var($url, FILTER_VALIDATE_URL)) {
        return "Please enter a valid portfolio URL (e.g., https://example.com).";
    }
    return "";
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

    $coverErr = validateCoverLetter($coverLetter);
    $priceErr = validateProposedPrice($proposedPrice, $selectedProject);
    $daysErr = validateDeliveryDays($deliveryDays);
    $urlErr = validatePortfolioUrl($portfolioUrl);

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
            $successMsg = "Proposal submitted successfully!";
            $coverLetter = $proposedPrice = $deliveryDays = $portfolioUrl = "";
        } else {
            $projectErr = "Could not submit proposal. Please try again.";
        }
    }
}
