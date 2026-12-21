<?php
session_start();

if(!isset($_SESSION["loged_in"]))
    {
        header("Location: ModeratorLogin.php");
        exit();
    }

$orders = [
    ["id" => "ORD-2001", "client" => "Nadia Islam", "freelancer" => "Rahim Uddin", "category" => "Late Delivery", "description" => "The work came one week after the agreed date.", "evidence" => "https://example.com/chat/2001"],
    ["id" => "ORD-2002", "client" => "Karim Hossain", "freelancer" => "Sadia Rahman", "category" => "Work Quality", "description" => "The logo does not match the design brief.", "evidence" => "https://example.com/files/2002"],
    ["id" => "ORD-2003", "client" => "Mitu Akter", "freelancer" => "Tanvir Ahmed", "category" => "Incomplete Work", "description" => "Only 3 of the 5 pages were delivered.", "evidence" => ""],
    ["id" => "ORD-2004", "client" => "Farhana Yasmin", "freelancer" => "Imran Hasan", "category" => "Communication Problem", "description" => "The freelancer has not replied for two weeks.", "evidence" => "https://example.com/chat/2004"]
];

if(!isset($_SESSION["DisputeStatus"]))
    {
        $_SESSION["DisputeStatus"] = ["Pending", "Pending", "Pending", "Pending"];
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

function validateOrderId($OrderId)
{
    if($OrderId == "")
        {
            return "Please select an Order ID";
        }
    return "";
}

function validateClient($ClientName)
{
    if($ClientName == "")
        {
            return "Enter the client name";
        }
    return "";
}

function validateFreelancer($FreelancerName)
{
    if($FreelancerName == "")
        {
            return "Enter the freelancer name";
        }
    return "";
}

function validateDisputeCategory($DisputeCategory)
{
    if($DisputeCategory == "")
        {
            return "Please select a dispute category";
        }
    return "";
}

function validateDisputeEvidence($DisputeEvidence, $DisputeDecision)
{
    if($DisputeEvidence == "" && $DisputeDecision == "Request More Evidence")
        {
            return "Evidence URL is required when requesting more evidence";
        }
    if($DisputeEvidence != "" && !preg_match("/^https?:\/\/[^\s]+\.[^\s]+$/", $DisputeEvidence))
        {
            return "The URL must start with http:// or https://";
        }
    return "";
}

function validateDisputeDecision($DisputeDecision)
{
    if($DisputeDecision == "")
        {
            return "Please select a decision";
        }
    return "";
}

function validateDisputeNotes($DisputeNotes)
{
    if(strlen($DisputeNotes) < 10)
        {
            return "Resolution notes Must Be atleast 10 Char";
        }
    return "";
}

$OrderId = "";
$ClientName = "";
$FreelancerName = "";
$DisputeCategory = "";
$DisputeDescription = "";
$DisputeEvidence = "";
$DisputeDecision = "";
$DisputeNotes = "";

$OrderIdError = "";
$ClientError = "";
$FreelancerError = "";
$DisputeCategoryError = "";
$DisputeEvidenceError = "";
$DisputeDecisionError = "";
$DisputeNotesError = "";
$DisputeMessage = "";

if(isset($_GET["OrderId"]))
    {
        $Position = findById($orders, $_GET["OrderId"]);
        if($Position != -1)
            {
                $OrderId = $orders[$Position]["id"];
                $ClientName = $orders[$Position]["client"];
                $FreelancerName = $orders[$Position]["freelancer"];
                $DisputeCategory = $orders[$Position]["category"];
                $DisputeDescription = $orders[$Position]["description"];
                $DisputeEvidence = $orders[$Position]["evidence"];
            }
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $OrderId = trim($_POST["OrderId"] ?? "");
        $ClientName = trim($_POST["ClientName"] ?? "");
        $FreelancerName = trim($_POST["FreelancerName"] ?? "");
        $DisputeCategory = trim($_POST["DisputeCategory"] ?? "");
        $DisputeDescription = trim($_POST["DisputeDescription"] ?? "");
        $DisputeEvidence = trim($_POST["DisputeEvidence"] ?? "");
        $DisputeDecision = trim($_POST["DisputeDecision"] ?? "");
        $DisputeNotes = trim($_POST["DisputeNotes"] ?? "");

        $OrderIdError = validateOrderId($OrderId);
        $ClientError = validateClient($ClientName);
        $FreelancerError = validateFreelancer($FreelancerName);
        $DisputeCategoryError = validateDisputeCategory($DisputeCategory);
        $DisputeEvidenceError = validateDisputeEvidence($DisputeEvidence, $DisputeDecision);
        $DisputeDecisionError = validateDisputeDecision($DisputeDecision);
        $DisputeNotesError = validateDisputeNotes($DisputeNotes);

        if($OrderIdError == "" && $ClientError == "" && $FreelancerError == "" && $DisputeCategoryError == "" && $DisputeEvidenceError == "" && $DisputeDecisionError == "" && $DisputeNotesError == "")
            {
                $Status = "Resolved";
                if($DisputeDecision == "Request More Evidence")
                    {
                        $Status = "Evidence Requested";
                    }
                if($DisputeDecision == "Escalate to Admin")
                    {
                        $Status = "Escalated";
                    }
                $Position = findById($orders, $OrderId);
                if($Position != -1)
                    {
                        $_SESSION["DisputeStatus"][$Position] = $Status;
                    }
                $DisputeMessage = "Decision saved for " . $OrderId . " (a recommendation only)";
            }
    }

$DisputeStatus = $_SESSION["DisputeStatus"];

?>
