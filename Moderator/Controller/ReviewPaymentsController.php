<?php
session_start();

if(!isset($_SESSION["loged_in"]))
    {
        header("Location: ModeratorLogin.php");
        exit();
    }

$payments = [
    ["id" => "TX-1001", "orderId" => "ORD-2001", "client" => "Nadia Islam", "freelancer" => "Rahim Uddin", "amount" => 1500, "status" => "Completed", "refund" => 1500],
    ["id" => "TX-1002", "orderId" => "ORD-2002", "client" => "Karim Hossain", "freelancer" => "Sadia Rahman", "amount" => 2000, "status" => "Completed", "refund" => 500],
    ["id" => "TX-1003", "orderId" => "ORD-2003", "client" => "Mitu Akter", "freelancer" => "Tanvir Ahmed", "amount" => 800, "status" => "Pending", "refund" => 800],
    ["id" => "TX-1004", "orderId" => "ORD-2004", "client" => "Farhana Yasmin", "freelancer" => "Imran Hasan", "amount" => 1200, "status" => "Failed", "refund" => 1200]
];

if(!isset($_SESSION["TransactionStatus"]))
    {
        $_SESSION["TransactionStatus"] = ["Pending", "Pending", "Pending", "Pending"];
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

function validateTransactionId($TransactionId)
{
    if($TransactionId == "")
        {
            return "Please select a Transaction ID";
        }
    return "";
}

function validateOriginal($OriginalAmount)
{
    if($OriginalAmount == "")
        {
            return "Enter The Original Amount";
        }
    if(!preg_match("/^[0-9]+(\.[0-9]+)?$/", $OriginalAmount) || $OriginalAmount <= 0)
        {
            return "The amount must be more than 0";
        }
    return "";
}

function validateRefund($RefundAmount, $OriginalAmount, $OriginalError)
{
    if($RefundAmount == "")
        {
            return "Enter The Requested Refund";
        }
    if(!preg_match("/^[0-9]+(\.[0-9]+)?$/", $RefundAmount))
        {
            return "The refund cannot be less than 0";
        }
    if($OriginalError == "" && $RefundAmount > $OriginalAmount)
        {
            return "The refund cannot be more than the original amount";
        }
    return "";
}

function validatePaymentDecision($PaymentDecision)
{
    if($PaymentDecision == "")
        {
            return "Please select a decision";
        }
    return "";
}

function validatePaymentNotes($PaymentNotes, $PaymentDecision)
{
    if($PaymentNotes == "")
        {
            return "Enter The Investigation notes";
        }
    if($PaymentDecision == "Refund Rejected" && strlen($PaymentNotes) < 10)
        {
            return "A reason is required to reject a refund, Atleast 10 Char";
        }
    return "";
}

$TransactionId = "";
$PayOrderId = "";
$PayClient = "";
$PayFreelancer = "";
$OriginalAmount = "";
$PaymentStatus = "";
$RefundAmount = "";
$PaymentDecision = "";
$PaymentNotes = "";

$TransactionError = "";
$OriginalError = "";
$RefundError = "";
$PaymentDecisionError = "";
$PaymentNotesError = "";
$PaymentMessage = "";

if(isset($_GET["TransactionId"]))
    {
        $Position = findById($payments, $_GET["TransactionId"]);
        if($Position != -1)
            {
                $TransactionId = $payments[$Position]["id"];
                $PayOrderId = $payments[$Position]["orderId"];
                $PayClient = $payments[$Position]["client"];
                $PayFreelancer = $payments[$Position]["freelancer"];
                $OriginalAmount = $payments[$Position]["amount"];
                $PaymentStatus = $payments[$Position]["status"];
                $RefundAmount = $payments[$Position]["refund"];
            }
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $TransactionId = trim($_POST["TransactionId"] ?? "");
        $PayOrderId = trim($_POST["PayOrderId"] ?? "");
        $PayClient = trim($_POST["PayClient"] ?? "");
        $PayFreelancer = trim($_POST["PayFreelancer"] ?? "");
        $OriginalAmount = trim($_POST["OriginalAmount"] ?? "");
        $PaymentStatus = trim($_POST["PaymentStatus"] ?? "");
        $RefundAmount = trim($_POST["RefundAmount"] ?? "");
        $PaymentDecision = trim($_POST["PaymentDecision"] ?? "");
        $PaymentNotes = trim($_POST["PaymentNotes"] ?? "");

        $TransactionError = validateTransactionId($TransactionId);
        $OriginalError = validateOriginal($OriginalAmount);
        $RefundError = validateRefund($RefundAmount, $OriginalAmount, $OriginalError);
        $PaymentDecisionError = validatePaymentDecision($PaymentDecision);
        $PaymentNotesError = validatePaymentNotes($PaymentNotes, $PaymentDecision);

        if($TransactionError == "" && $OriginalError == "" && $RefundError == "" && $PaymentDecisionError == "" && $PaymentNotesError == "")
            {
                $Status = "Reviewed";
                if($PaymentDecision == "Escalate to Admin")
                    {
                        $Status = "Escalated";
                    }
                $Position = findById($payments, $TransactionId);
                if($Position != -1)
                    {
                        $_SESSION["TransactionStatus"][$Position] = $Status;
                    }
                $PaymentMessage = "Decision saved for " . $TransactionId . ". No money was moved.";
            }
    }

$TransactionStatus = $_SESSION["TransactionStatus"];

?>
