<?php
include "../../Controller/ManageDisputesController.php";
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
                <a href="ManageDisputes.php" id="BtnDisputes" style="font-size:18px">Manage Disputes</a>
                <a href="ReviewPayments.php" id="BtnPayments">Review Payments</a>
                <a href="../../Controller/LogoutController.php" id="BtnLogout">Log Out</a>
            </div>

            <div class="content">

                <div class="notice">
                    Moderators review cases and recommend actions only. They do not transfer money or make real refunds.
                </div>

                <div id="DisputesSection">
                    <form method="post" action="">
                        <table>
                            <tr>
                                <td> <label for="OrderId"> Order ID: </label> </td>
                                <td>
                                    <select id="OrderId" name="OrderId">
                                        <option value=""> -------------  </option>
                                        <option value="ORD-2001" <?php if($OrderId == "ORD-2001") echo "selected" ?>> ORD-2001 </option>
                                        <option value="ORD-2002" <?php if($OrderId == "ORD-2002") echo "selected" ?>> ORD-2002 </option>
                                        <option value="ORD-2003" <?php if($OrderId == "ORD-2003") echo "selected" ?>> ORD-2003 </option>
                                        <option value="ORD-2004" <?php if($OrderId == "ORD-2004") echo "selected" ?>> ORD-2004 </option>
                                    </select>
                                    <p id="OrderIdError"> <?php echo $OrderIdError ?> </p>
                                </td>
                            </tr>
                            <tr>
                                <td> <label for="ClientName"> Client Name: </label> </td>
                                <td> <input type="text" id="ClientName" name="ClientName" for="ClientName" placeholder="Name of the client" value="<?php echo $ClientName ?>">
                                <p id="ClientError"> <?php echo $ClientError ?> </p> </td>
                            </tr>
                            <tr>
                                <td> <label for="FreelancerName"> Freelancer Name: </label> </td>
                                <td> <input type="text" id="FreelancerName" name="FreelancerName" for="FreelancerName" placeholder="Name of the freelancer" value="<?php echo $FreelancerName ?>">
                                <p id="FreelancerError"> <?php echo $FreelancerError ?> </p> </td>
                            </tr>
                            <tr>
                                <td> <label for="DisputeCategory"> Dispute Category: </label> </td>
                                <td>
                                    <select id="DisputeCategory" name="DisputeCategory">
                                        <option value=""> -------------  </option>
                                        <option value="Work Quality" <?php if($DisputeCategory == "Work Quality") echo "selected" ?>> Work Quality </option>
                                        <option value="Late Delivery" <?php if($DisputeCategory == "Late Delivery") echo "selected" ?>> Late Delivery </option>
                                        <option value="Incomplete Work" <?php if($DisputeCategory == "Incomplete Work") echo "selected" ?>> Incomplete Work </option>
                                        <option value="Payment Issue" <?php if($DisputeCategory == "Payment Issue") echo "selected" ?>> Payment Issue </option>
                                        <option value="Communication Problem" <?php if($DisputeCategory == "Communication Problem") echo "selected" ?>> Communication Problem </option>
                                        <option value="Order Cancellation" <?php if($DisputeCategory == "Order Cancellation") echo "selected" ?>> Order Cancellation </option>
                                        <option value="Other" <?php if($DisputeCategory == "Other") echo "selected" ?>> Other </option>
                                    </select>
                                    <p id="DisputeCategoryError"> <?php echo $DisputeCategoryError ?> </p>
                                </td>
                            </tr>
                            <tr>
                                <td> <label for="DisputeDescription"> Description: </label> </td>
                                <td> <textarea id="DisputeDescription" name="DisputeDescription" placeholder="What is the dispute about?"><?php echo $DisputeDescription ?></textarea> </td>
                            </tr>
                            <tr>
                                <td> <label for="DisputeEvidence"> Evidence URL: </label> </td>
                                <td> <input type="text" id="DisputeEvidence" name="DisputeEvidence" for="DisputeEvidence" placeholder="https://... (if there is any)" value="<?php echo $DisputeEvidence ?>">
                                <p id="DisputeEvidenceError"> <?php echo $DisputeEvidenceError ?> </p> </td>
                            </tr>
                            <tr>
                                <td> <label for="DisputeDecision"> Decision: </label> </td>
                                <td>
                                    <select id="DisputeDecision" name="DisputeDecision">
                                        <option value=""> -------------  </option>
                                        <option value="Resolve in Client's Favor" <?php if($DisputeDecision == "Resolve in Client's Favor") echo "selected" ?>> Resolve in Client's Favor </option>
                                        <option value="Resolve in Freelancer's Favor" <?php if($DisputeDecision == "Resolve in Freelancer's Favor") echo "selected" ?>> Resolve in Freelancer's Favor </option>
                                        <option value="Request More Evidence" <?php if($DisputeDecision == "Request More Evidence") echo "selected" ?>> Request More Evidence </option>
                                        <option value="Mutual Cancellation" <?php if($DisputeDecision == "Mutual Cancellation") echo "selected" ?>> Mutual Cancellation </option>
                                        <option value="Escalate to Admin" <?php if($DisputeDecision == "Escalate to Admin") echo "selected" ?>> Escalate to Admin </option>
                                    </select>
                                    <p id="DisputeDecisionError"> <?php echo $DisputeDecisionError ?> </p>
                                </td>
                            </tr>
                            <tr>
                                <td> <label for="DisputeNotes"> Resolution Notes: </label> </td>
                                <td> <textarea id="DisputeNotes" name="DisputeNotes" placeholder="Your findings (at least 10 characters)"><?php echo $DisputeNotes ?></textarea>
                                <p id="DisputeNotesError"> <?php echo $DisputeNotesError ?> </p> </td>
                            </tr>
                        </table>

                        <div class="buttons">
                            <input type="submit" id="DisputeSave" for="DisputeSave" value="SAVE">
                            <a href="ManageDisputes.php" id="DisputeClear" style="display:inline-block; text-decoration:none; text-align:center">CLEAR</a>
                        </div>
                    </form>

                    <p id="DisputeMessage" style="color:green"> <?php echo $DisputeMessage ?> </p>

                    <div class="list">
                        <h3> Order Data </h3>
                        <table>
                            <tr>
                                <th>Order ID</th>
                                <th>Client</th>
                                <th>Freelancer</th>
                                <th>Category</th>
                                <th>Evidence</th>
                                <th>Status</th>
                            </tr>
                            <tr>
                                <td><a href="ManageDisputes.php?OrderId=ORD-2001">ORD-2001</a></td>
                                <td>Nadia Islam</td>
                                <td>Rahim Uddin</td>
                                <td>Late Delivery</td>
                                <td><a href="https://example.com/chat/2001" target="_blank">Open</a></td>
                                <td id="DisputeStatus0" <?php if($DisputeStatus[0] != "Pending") echo 'style="color:green"' ?>><?php echo $DisputeStatus[0] ?></td>
                            </tr>
                            <tr>
                                <td><a href="ManageDisputes.php?OrderId=ORD-2002">ORD-2002</a></td>
                                <td>Karim Hossain</td>
                                <td>Sadia Rahman</td>
                                <td>Work Quality</td>
                                <td><a href="https://example.com/files/2002" target="_blank">Open</a></td>
                                <td id="DisputeStatus1" <?php if($DisputeStatus[1] != "Pending") echo 'style="color:green"' ?>><?php echo $DisputeStatus[1] ?></td>
                            </tr>
                            <tr>
                                <td><a href="ManageDisputes.php?OrderId=ORD-2003">ORD-2003</a></td>
                                <td>Mitu Akter</td>
                                <td>Tanvir Ahmed</td>
                                <td>Incomplete Work</td>
                                <td>None</td>
                                <td id="DisputeStatus2" <?php if($DisputeStatus[2] != "Pending") echo 'style="color:green"' ?>><?php echo $DisputeStatus[2] ?></td>
                            </tr>
                            <tr>
                                <td><a href="ManageDisputes.php?OrderId=ORD-2004">ORD-2004</a></td>
                                <td>Farhana Yasmin</td>
                                <td>Imran Hasan</td>
                                <td>Communication Problem</td>
                                <td><a href="https://example.com/chat/2004" target="_blank">Open</a></td>
                                <td id="DisputeStatus3" <?php if($DisputeStatus[3] != "Pending") echo 'style="color:green"' ?>><?php echo $DisputeStatus[3] ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </body>
</html>
