<?php
include "../../Controller/ReviewPaymentsController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <title>SkillBridge BD </title>
        <link rel="stylesheet" href="../Design/Moderator.css">
    </head>

    <body>

        <div class="layout" id="ReviewPages">

            <div class="sidebar">
                <h2> Moderator Portal: </h2>

                <a href="ReviewReports.php" id="BtnReports">Review Reports</a>
                <a href="ManageDisputes.php" id="BtnDisputes">Manage Disputes</a>
                <a href="ReviewPayments.php" id="BtnPayments" style="font-size:18px">Review Payments</a>
                <a href="../../Controller/LogoutController.php" id="BtnLogout">Log Out</a>
            </div>

            <div class="content">

                <div class="notice">
                    Moderators review cases and recommend actions only. They do not transfer money or make real refunds.
                </div>

                <div id="PaymentsSection">
                    <form method="post" action="">
                        <table>
                            <tr>
                                <td> <label for="TransactionId"> Transaction ID: </label> </td>
                                <td>
                                    <select id="TransactionId" name="TransactionId">
                                        <option value=""> -------------  </option>
                                        <?php foreach($payments as $row): ?>
                                            <option value="<?php echo htmlspecialchars($row["id"]); ?>" <?php if($TransactionId == $row["id"]) echo "selected"; ?>>
                                                <?php echo htmlspecialchars($row["id"]); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <p id="TransactionError"> <?php echo $TransactionError ?> </p>
                                </td>
                            </tr>
                            <tr>
                                <td> <label for="PayOrderId"> Order ID: </label> </td>
                                <td> <input type="text" id="PayOrderId" name="PayOrderId" for="PayOrderId" placeholder="Example: ORD-2001" value="<?php echo $PayOrderId ?>"> </td>
                            </tr>
                            <tr>
                                <td> <label for="PayClient"> Client: </label> </td>
                                <td> <input type="text" id="PayClient" name="PayClient" for="PayClient" placeholder="Name of the client" value="<?php echo $PayClient ?>"> </td>
                            </tr>
                            <tr>
                                <td> <label for="PayFreelancer"> Freelancer: </label> </td>
                                <td> <input type="text" id="PayFreelancer" name="PayFreelancer" for="PayFreelancer" placeholder="Name of the freelancer" value="<?php echo $PayFreelancer ?>"> </td>
                            </tr>
                            <tr>
                                <td> <label for="OriginalAmount"> Original Amount: </label> </td>
                                <td> <input type="number" id="OriginalAmount" name="OriginalAmount" for="OriginalAmount" placeholder="Amount paid" value="<?php echo $OriginalAmount ?>">
                                <p id="OriginalError"> <?php echo $OriginalError ?> </p> </td>
                            </tr>
                            <tr>
                                <td> <label for="PaymentStatus"> Payment Status: </label> </td>
                                <td>
                                    <select id="PaymentStatus" name="PaymentStatus">
                                        <option value=""> -------------  </option>
                                        <option value="Completed" <?php if($PaymentStatus == "Completed") echo "selected" ?>> Completed </option>
                                        <option value="Pending" <?php if($PaymentStatus == "Pending") echo "selected" ?>> Pending </option>
                                        <option value="Failed" <?php if($PaymentStatus == "Failed") echo "selected" ?>> Failed </option>
                                        <option value="Refunded" <?php if($PaymentStatus == "Refunded") echo "selected" ?>> Refunded </option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td> <label for="RefundAmount"> Requested Refund: </label> </td>
                                <td> <input type="number" id="RefundAmount" name="RefundAmount" for="RefundAmount" placeholder="Amount the client asks back" value="<?php echo $RefundAmount ?>">
                                <p id="RefundError"> <?php echo $RefundError ?> </p> </td>
                            </tr>
                            <tr>
                                <td> <label for="PaymentDecision"> Decision: </label> </td>
                                <td>
                                    <select id="PaymentDecision" name="PaymentDecision">
                                        <option value=""> -------------  </option>
                                        <option value="Payment Verified" <?php if($PaymentDecision == "Payment Verified") echo "selected" ?>> Payment Verified </option>
                                        <option value="Payment Issue Detected" <?php if($PaymentDecision == "Payment Issue Detected") echo "selected" ?>> Payment Issue Detected </option>
                                        <option value="Refund Recommended" <?php if($PaymentDecision == "Refund Recommended") echo "selected" ?>> Refund Recommended </option>
                                        <option value="Refund Rejected" <?php if($PaymentDecision == "Refund Rejected") echo "selected" ?>> Refund Rejected </option>
                                        <option value="Escalate to Admin" <?php if($PaymentDecision == "Escalate to Admin") echo "selected" ?>> Escalate to Admin </option>
                                    </select>
                                    <p id="PaymentDecisionError"> <?php echo $PaymentDecisionError ?> </p>
                                </td>
                            </tr>
                            <tr>
                                <td> <label for="PaymentNotes"> Investigation Notes: </label> </td>
                                <td> <textarea id="PaymentNotes" name="PaymentNotes" placeholder="What did you check? (give a reason to reject a refund)"><?php echo $PaymentNotes ?></textarea>
                                <p id="PaymentNotesError"> <?php echo $PaymentNotesError ?> </p> </td>
                            </tr>
                        </table>

                        <div class="buttons">
                            <input type="submit" id="PaymentSave" for="PaymentSave" value="SAVE">
                            <a href="ReviewPayments.php" id="PaymentClear" style="display:inline-block; text-decoration:none; text-align:center">CLEAR</a>
                        </div>
                    </form>

                    <p id="PaymentMessage" style="color:green"> <?php echo $PaymentMessage ?> </p>

                    <div class="list">
                        <h3> Payment Complaints </h3>
                        <table>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Order ID</th>
                                <th>Client</th>
                                <th>Freelancer</th>
                                <th>Amount</th>
                                <th>Requested Refund</th>
                                <th>Status</th>
                            </tr>
                            <?php foreach($payments as $idx => $row): ?>
                            <tr>
                                <td><a href="ReviewPayments.php?TransactionId=<?php echo urlencode($row["id"]); ?>"><?php echo htmlspecialchars($row["id"]); ?></a></td>
                                <td><?php echo htmlspecialchars($row["orderId"]); ?></td>
                                <td><?php echo htmlspecialchars($row["client"]); ?></td>
                                <td><?php echo htmlspecialchars($row["freelancer"]); ?></td>
                                <td><?php echo htmlspecialchars($row["amount"]); ?></td>
                                <td><?php echo htmlspecialchars($row["refund"]); ?></td>
                                <td id="TransactionStatus<?php echo (int) $idx; ?>" <?php if($row["complaintStatus"] != "Pending") echo 'style="color:green"' ?>><?php echo htmlspecialchars($row["complaintStatus"]); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </body>
</html>
