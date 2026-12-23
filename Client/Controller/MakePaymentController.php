<?php
// GET  : my orders that are still waiting for payment
// POST : pay one order (simulated bKash / Nagad payment)
require_once __DIR__ . "/common.php";

$allowedMethods = ["bKash", "Nagad"];

$method = onlyMethods(["GET", "POST"]);

$db = new Database();
$client = requireClient($db);

if($method == "GET")
    {
        sendHtml(200, ["ok" => true, "csrf" => getCsrfToken(), "orders" => $db->getPayableOrders($client["id"]),
                        "transactions" => $db->getTransactions($client["id"])]);
    }

checkCsrf();

$OrderId = (int) filter_var(postText("orderId"), FILTER_VALIDATE_INT);
$PayMethod = trim(postText("method"));
$MobileNumber = trim(postText("mobileNumber"));

$errors = [];

// The order must be mine and unpaid. The amount comes from the database,
// never from the browser.
$order = $db->findPayableOrder($OrderId, $client["id"]);
if(!$order)
    {
        $errors["orderId"] = "Select a project that is waiting for payment.";
    }

if($PayMethod == "")
    {
        $errors["method"] = "Select a payment method.";
    }
else if(!in_array($PayMethod, $allowedMethods))
    {
        $errors["method"] = "Choose bKash or Nagad.";
    }

$error = validatePhone($MobileNumber);
if($error != "") { $errors["mobileNumber"] = $error; }

if(count($errors) > 0)
    {
        sendHtml(400, ["ok" => false, "errors" => $errors]);
    }

// Mark the order paid and save the transaction together
$db->begin();

if(!$db->markOrderPaid($order["id"], $client["id"]) ||
   !$db->createTransaction($order["id"], $client["id"], $order["freelancerId"], $order["amount"], $PayMethod, $MobileNumber))
    {
        $db->rollback();
        sendHtml(400, ["ok" => false, "errors" => ["orderId" => "This order can no longer be paid."]]);
    }

$db->commit();

sendHtml(201, ["ok" => true, "message" => "Payment confirmed."]);
?>
