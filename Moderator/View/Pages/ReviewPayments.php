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
                                        <option value="TX-1001" <?php if($TransactionId == "TX-1001") echo "selected" ?>> TX-1001 </option>
                                        <option value="TX-1002" <?php if($TransactionId == "TX-1002") echo "selected" ?>> TX-1002 </option>
                                        <option value="TX-1003" <?php if($TransactionId == "TX-1003") echo "selected" ?>> TX-1003 </option>
                                        <option value="TX-1004" <?php if($TransactionId == "TX-1004") echo "selected" ?>> TX-1004 </option>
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
                            <tr>
                                <td><a href="ReviewPayments.php?TransactionId=TX-1001">TX-1001</a></td>
                                <td>ORD-2001</td>
                                <td>Nadia Islam</td>
                                <td>Rahim Uddin</td>
                                <td>1500</td>
                                <td>1500</td>
                                <td id="TransactionStatus0" <?php if($TransactionStatus[0] != "Pending") echo 'style="color:green"' ?>><?php echo $TransactionStatus[0] ?></td>
                            </tr>
                            <tr>
                                <td><a href="ReviewPayments.php?TransactionId=TX-1002">TX-1002</a></td>
                                <td>ORD-2002</td>
                                <td>Karim Hossain</td>
                                <td>Sadia Rahman</td>
                                <td>2000</td>
                                <td>500</td>
                                <td id="TransactionStatus1" <?php if($TransactionStatus[1] != "Pending") echo 'style="color:green"' ?>><?php echo $TransactionStatus[1] ?></td>
                            </tr>
                            <tr>
                                <td><a href="ReviewPayments.php?TransactionId=TX-1003">TX-1003</a></td>
                                <td>ORD-2003</td>
                                <td>Mitu Akter</td>
                                <td>Tanvir Ahmed</td>
                                <td>800</td>
                                <td>800</td>
                                <td id="TransactionStatus2" <?php if($TransactionStatus[2] != "Pending") echo 'style="color:green"' ?>><?php echo $TransactionStatus[2] ?></td>
                            </tr>
                            <tr>
                                <td><a href="ReviewPayments.php?TransactionId=TX-1004">TX-1004</a></td>
                                <td>ORD-2004</td>
                                <td>Farhana Yasmin</td>
                                <td>Imran Hasan</td>
                                <td>1200</td>
                                <td>1200</td>
                                <td id="TransactionStatus3" <?php if($TransactionStatus[3] != "Pending") echo 'style="color:green"' ?>><?php echo $TransactionStatus[3] ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </body>
</html>
