<?php
session_start();

if(!isset($_SESSION["loged_in"]))
    {
        header("Location: ModeratorLogin.php");
        exit();
    }

$reports = [
    ["id" => "RP-101", "reporter" => "Nadia Islam", "reportedUser" => "Tanvir Ahmed", "category" => "Fake profile", "description" => "The profile photo and name look copied from another person.", "evidence" => "https://example.com/evidence/101"],
    ["id" => "RP-102", "reporter" => "Karim Hossain", "reportedUser" => "Imran Hasan", "category" => "Harassment", "description" => "Sent rude messages after the order was cancelled.", "evidence" => "https://example.com/evidence/102"],
    ["id" => "RP-103", "reporter" => "Sadia Rahman", "reportedUser" => "Mitu Akter", "category" => "Scam", "description" => "Asked to be paid outside the platform.", "evidence" => ""],
    ["id" => "RP-104", "reporter" => "Rahim Uddin", "reportedUser" => "Farhana Yasmin", "category" => "Inappropriate content", "description" => "A product photo was not suitable.", "evidence" => "https://example.com/evidence/104"]
];

if(!isset($_SESSION["ReportStatus"]))
    {
        $_SESSION["ReportStatus"] = ["Pending", "Pending", "Pending", "Pending"];
    }

function findById($List, $Id)
{
    $Position = -1;
    for($i = 0; $i < count($List); $i++)
        {
            if($List[$i]["id"] === $Id)
                {
                    $Position = $i;
                    break;
                }
        }
    return $Position;
}

function validateReportId($ReportId)
{
    if($ReportId == "")
        {
            return "Please select a Report ID";
        }
    return "";
}

function validateEvidenceUrl($EvidenceUrl)
{
    if($EvidenceUrl != "" && !preg_match("/^https?:\/\/[^\s]+\.[^\s]+$/", $EvidenceUrl))
        {
            return "The URL must start with http:// or https://";
        }
    return "";
}

function validateReportDecision($ReportDecision)
{
    if($ReportDecision == "")
        {
            return "Please select a decision";
        }
    return "";
}

function validateReportNotes($ReportNotes, $ReportDecision)
{
    if($ReportNotes == "")
        {
            return "Enter The Moderator notes";
        }
    if($ReportDecision == "Content Restricted" || $ReportDecision == "Content Removed" || $ReportDecision == "Account Suspended")
        {
            if(strlen($ReportNotes) < 10)
                {
                    return "A reason is required for this decision, Atleast 10 Char";
                }
        }
    return "";
}

$ReportId = "";
$Reporter = "";
$ReportedUser = "";
$ReportCategory = "";
$ReportDescription = "";
$EvidenceUrl = "";
$ReportDecision = "";
$ReportNotes = "";

$ReportIdError = "";
$EvidenceError = "";
$ReportDecisionError = "";
$ReportNotesError = "";
$ReportMessage = "";

if(isset($_GET["ReportId"]))
    {
        $Position = findById($reports, $_GET["ReportId"]);
        if($Position != -1)
            {
                $ReportId = $reports[$Position]["id"];
                $Reporter = $reports[$Position]["reporter"];
                $ReportedUser = $reports[$Position]["reportedUser"];
                $ReportCategory = $reports[$Position]["category"];
                $ReportDescription = $reports[$Position]["description"];
                $EvidenceUrl = $reports[$Position]["evidence"];
            }
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $ReportId = trim($_POST["ReportId"] ?? "");
        $Reporter = trim($_POST["Reporter"] ?? "");
        $ReportedUser = trim($_POST["ReportedUser"] ?? "");
        $ReportCategory = trim($_POST["ReportCategory"] ?? "");
        $ReportDescription = trim($_POST["ReportDescription"] ?? "");
        $EvidenceUrl = trim($_POST["EvidenceUrl"] ?? "");
        $ReportDecision = trim($_POST["ReportDecision"] ?? "");
        $ReportNotes = trim($_POST["ReportNotes"] ?? "");

        $ReportIdError = validateReportId($ReportId);
        $EvidenceError = validateEvidenceUrl($EvidenceUrl);
        $ReportDecisionError = validateReportDecision($ReportDecision);
        $ReportNotesError = validateReportNotes($ReportNotes, $ReportDecision);

        if($ReportIdError == "" && $EvidenceError == "" && $ReportDecisionError == "" && $ReportNotesError == "")
            {
                $Status = "Reviewed";
                if($ReportDecision == "Escalate to Admin")
                    {
                        $Status = "Escalated";
                    }
                $Position = findById($reports, $ReportId);
                if($Position != -1)
                    {
                        $_SESSION["ReportStatus"][$Position] = $Status;
                    }
                $ReportMessage = "Decision saved for " . $ReportId . " (a recommendation only)";
            }
    }

$ReportStatus = $_SESSION["ReportStatus"];

?>
