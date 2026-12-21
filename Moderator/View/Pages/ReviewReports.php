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
                                        <option value="RP-101" <?php if($ReportId == "RP-101") echo "selected" ?>> RP-101 </option>
                                        <option value="RP-102" <?php if($ReportId == "RP-102") echo "selected" ?>> RP-102 </option>
                                        <option value="RP-103" <?php if($ReportId == "RP-103") echo "selected" ?>> RP-103 </option>
                                        <option value="RP-104" <?php if($ReportId == "RP-104") echo "selected" ?>> RP-104 </option>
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
                            <tr>
                                <td><a href="ReviewReports.php?ReportId=RP-101">RP-101</a></td>
                                <td>Nadia Islam</td>
                                <td>Tanvir Ahmed</td>
                                <td>Fake profile</td>
                                <td><a href="https://example.com/evidence/101" target="_blank">Open</a></td>
                                <td id="ReportStatus0" <?php if($ReportStatus[0] != "Pending") echo 'style="color:green"' ?>><?php echo $ReportStatus[0] ?></td>
                            </tr>
                            <tr>
                                <td><a href="ReviewReports.php?ReportId=RP-102">RP-102</a></td>
                                <td>Karim Hossain</td>
                                <td>Imran Hasan</td>
                                <td>Harassment</td>
                                <td><a href="https://example.com/evidence/102" target="_blank">Open</a></td>
                                <td id="ReportStatus1" <?php if($ReportStatus[1] != "Pending") echo 'style="color:green"' ?>><?php echo $ReportStatus[1] ?></td>
                            </tr>
                            <tr>
                                <td><a href="ReviewReports.php?ReportId=RP-103">RP-103</a></td>
                                <td>Sadia Rahman</td>
                                <td>Mitu Akter</td>
                                <td>Scam</td>
                                <td>None</td>
                                <td id="ReportStatus2" <?php if($ReportStatus[2] != "Pending") echo 'style="color:green"' ?>><?php echo $ReportStatus[2] ?></td>
                            </tr>
                            <tr>
                                <td><a href="ReviewReports.php?ReportId=RP-104">RP-104</a></td>
                                <td>Rahim Uddin</td>
                                <td>Farhana Yasmin</td>
                                <td>Inappropriate content</td>
                                <td><a href="https://example.com/evidence/104" target="_blank">Open</a></td>
                                <td id="ReportStatus3" <?php if($ReportStatus[3] != "Pending") echo 'style="color:green"' ?>><?php echo $ReportStatus[3] ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </body>
</html>
