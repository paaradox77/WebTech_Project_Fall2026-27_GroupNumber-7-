<?php
include "../../Controller/ReviewReportsController.php";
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

                <a href="ReviewReports.php" id="BtnReports" style="font-size:18px">Review Reports</a>
                <a href="ManageDisputes.php" id="BtnDisputes">Manage Disputes</a>
                <a href="ReviewPayments.php" id="BtnPayments">Review Payments</a>
                <a href="../../Controller/LogoutController.php" id="BtnLogout">Log Out</a>
            </div>

            <div class="content">

                <div class="notice">
                    Moderators review cases and recommend actions only. They do not transfer money or make real refunds.
                </div>

                <div id="ReportsSection">
                    <form method="post" action="">
                        <table>
                            <tr>
                                <td> <label for="ReportId"> Report ID: </label> </td>
                                <td>
                                    <select id="ReportId" name="ReportId">
                                        <option value=""> -------------  </option>
                                        <?php foreach($reports as $row): ?>
                                            <option value="<?php echo htmlspecialchars($row["id"]); ?>" <?php if($ReportId == $row["id"]) echo "selected"; ?>>
                                                <?php echo htmlspecialchars($row["id"]); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <p id="ReportIdError"> <?php echo $ReportIdError ?> </p>
                                </td>
                            </tr>
                            <tr>
                                <td> <label for="Reporter"> Reporter: </label> </td>
                                <td> <input type="text" id="Reporter" name="Reporter" for="Reporter" placeholder="Who sent the report" value="<?php echo $Reporter ?>"> </td>
                            </tr>
                            <tr>
                                <td> <label for="ReportedUser"> Reported User: </label> </td>
                                <td> <input type="text" id="ReportedUser" name="ReportedUser" for="ReportedUser" placeholder="Who was reported" value="<?php echo $ReportedUser ?>"> </td>
                            </tr>
                            <tr>
                                <td> <label for="ReportCategory"> Report Category: </label> </td>
                                <td>
                                    <select id="ReportCategory" name="ReportCategory">
                                        <option value=""> -------------  </option>
                                        <option value="Fake profile" <?php if($ReportCategory == "Fake profile") echo "selected" ?>> Fake profile </option>
                                        <option value="Harassment" <?php if($ReportCategory == "Harassment") echo "selected" ?>> Harassment </option>
                                        <option value="Scam" <?php if($ReportCategory == "Scam") echo "selected" ?>> Scam </option>
                                        <option value="Inappropriate content" <?php if($ReportCategory == "Inappropriate content") echo "selected" ?>> Inappropriate content </option>
                                        <option value="Other" <?php if($ReportCategory == "Other") echo "selected" ?>> Other </option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td> <label for="ReportDescription"> Description: </label> </td>
                                <td> <textarea id="ReportDescription" name="ReportDescription" placeholder="What happened?"><?php echo $ReportDescription ?></textarea> </td>
                            </tr>
                            <tr>
                                <td> <label for="EvidenceUrl"> Evidence URL: </label> </td>
                                <td> <input type="text" id="EvidenceUrl" name="EvidenceUrl" for="EvidenceUrl" placeholder="https://... (if there is any)" value="<?php echo $EvidenceUrl ?>">
                                <p id="EvidenceError"> <?php echo $EvidenceError ?> </p> </td>
                            </tr>
                            <tr>
                                <td> <label for="ReportDecision"> Decision: </label> </td>
                                <td>
                                    <select id="ReportDecision" name="ReportDecision">
                                        <option value=""> -------------  </option>
                                        <option value="No Violation" <?php if($ReportDecision == "No Violation") echo "selected" ?>> No Violation </option>
                                        <option value="Warning Issued" <?php if($ReportDecision == "Warning Issued") echo "selected" ?>> Warning Issued </option>
                                        <option value="Content Restricted" <?php if($ReportDecision == "Content Restricted") echo "selected" ?>> Content Restricted </option>
                                        <option value="Content Removed" <?php if($ReportDecision == "Content Removed") echo "selected" ?>> Content Removed </option>
                                        <option value="Account Suspended" <?php if($ReportDecision == "Account Suspended") echo "selected" ?>> Account Suspended </option>
                                        <option value="Escalate to Admin" <?php if($ReportDecision == "Escalate to Admin") echo "selected" ?>> Escalate to Admin </option>
                                    </select>
                                    <p id="ReportDecisionError"> <?php echo $ReportDecisionError ?> </p>
                                </td>
                            </tr>
                            <tr>
                                <td> <label for="ReportNotes"> Moderator Notes: </label> </td>
                                <td> <textarea id="ReportNotes" name="ReportNotes" placeholder="Your notes (give a reason for restrictive decisions)"><?php echo $ReportNotes ?></textarea>
                                <p id="ReportNotesError"> <?php echo $ReportNotesError ?> </p> </td>
                            </tr>
                        </table>

                        <div class="buttons">
                            <input type="submit" id="ReportSave" for="ReportSave" value="SAVE">
                            <a href="ReviewReports.php" id="ReportClear" style="display:inline-block; text-decoration:none; text-align:center">CLEAR</a>
                        </div>
                    </form>

                    <p id="ReportMessage" style="color:green"> <?php echo $ReportMessage ?> </p>

                    <div class="list">
                        <h3> Submitted Reports </h3>
                        <table>
                            <tr>
                                <th>Report ID</th>
                                <th>Reporter</th>
                                <th>Reported User</th>
                                <th>Category</th>
                                <th>Evidence</th>
                                <th>Status</th>
                            </tr>
                            <?php foreach($reports as $idx => $row): ?>
                            <tr>
                                <td><a href="ReviewReports.php?ReportId=<?php echo urlencode($row["id"]); ?>"><?php echo htmlspecialchars($row["id"]); ?></a></td>
                                <td><?php echo htmlspecialchars($row["reporter"]); ?></td>
                                <td><?php echo htmlspecialchars($row["reportedUser"]); ?></td>
                                <td><?php echo htmlspecialchars($row["category"]); ?></td>
                                <td><?php echo $row["evidence"] !== "" ? '<a href="' . htmlspecialchars($row["evidence"]) . '" target="_blank">Open</a>' : 'None'; ?></td>
                                <td id="ReportStatus<?php echo (int) $idx; ?>" <?php if($row["status"] != "Pending") echo 'style="color:green"' ?>><?php echo htmlspecialchars($row["status"]); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </body>
</html>
