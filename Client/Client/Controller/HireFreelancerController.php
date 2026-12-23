<?php
// GET  : everything the Hire page needs (open projects, freelancers, proposals, my hires)
// POST : hire a freelancer for one of my open projects, or action=cancel an unpaid hire
require_once __DIR__ . "/common.php";

$method = onlyMethods(["GET", "POST"]);

$db = new Database();
$client = requireClient($db);

if($method == "GET")
    {
        sendHtml(200, [
            "ok" => true,
            "csrf" => getCsrfToken(),
            "projects" => $db->getOpenProjects($client["id"]),
            "freelancers" => $db->getFreelancers(),
            "proposals" => $db->getProposals($client["id"]),
            "hires" => $db->getOrders($client["id"])
        ]);
    }

checkCsrf();

if(postText("action") == "cancel")
    {
        $OrderId = (int) filter_var(postText("orderId"), FILTER_VALIDATE_INT);
        $db->begin();
        if(!$db->cancelOrder($OrderId, $client["id"]))
            {
                $db->rollback();
                sendHtml(400, ["ok" => false, "error" => "Only your own unpaid hire can be cancelled."]);
            }
        $db->commit();
        sendHtml(200, ["ok" => true, "message" => "Hiring cancelled. The project is open again."]);
    }

$ProjectId = (int) filter_var(postText("projectId"), FILTER_VALIDATE_INT);
$FreelancerId = (int) filter_var(postText("freelancerId"), FILTER_VALIDATE_INT);
$AgreedPrice = trim(postText("agreedPrice"));
$Deadline = trim(postText("deliveryDeadline"));
$Agreement = (postText("agreement")) == "1";

$errors = [];

// The project must be mine and still Open
$project = $db->findOpenProject($ProjectId, $client["id"]);
if(!$project)
    {
        $errors["projectId"] = "Select one of your open projects.";
    }

$freelancer = $db->findFreelancer($FreelancerId);
if(!$freelancer)
    {
        $errors["freelancerId"] = "Select an available freelancer.";
    }

$error = validateMoney($AgreedPrice, "Agreed price");
if($error != "") { $errors["agreedPrice"] = $error; }

$error = validateFutureDate($Deadline, true);
if($error != "") { $errors["deliveryDeadline"] = $error; }

if(!$Agreement)
    {
        $errors["agreement"] = "You must agree before confirming the hire.";
    }

if(count($errors) > 0)
    {
        sendHtml(400, ["ok" => false, "errors" => $errors]);
    }

$proposalId = $db->findProposal($ProjectId, $FreelancerId);

// The three writes are one transaction: after an error nothing is half saved
// (MySQL rolls an unfinished transaction back when the connection closes)
$db->begin();

if(!$db->hireOnProject($ProjectId, $client["id"], $FreelancerId))
    {
        $db->rollback();
        sendHtml(400, ["ok" => false, "errors" => ["projectId" => "This project already has a hiring order."]]);
    }

if($db->createOrder($client["id"], $ProjectId, $FreelancerId, $proposalId, (int) $AgreedPrice, $Deadline) == 0)
    {
        $db->rollback();
        sendHtml(400, ["ok" => false, "error" => "The hiring order could not be saved."]);
    }

if($proposalId > 0)
    {
        $db->acceptProposal($proposalId);
    }

$db->commit();

sendHtml(201, ["ok" => true, "message" => "Freelancer hired successfully. Continue to Make Payment when ready."]);
?>
