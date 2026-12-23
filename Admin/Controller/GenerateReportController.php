<?php
require_once __DIR__."/../Model/db.php";
session_start();

if(!isset($_SESSION["loged_in"]) || !isset($_SESSION["role"]) || $_SESSION["role"] != "admin" || !isset($_SESSION["user_id"]))
    {
        header("Location: AdminLogin.php");
        exit();
    }

function validateReportType($ReportType)
{
    $AllowedTypes = ["Project Activity", "Platform Revenue", "Freelancer Performance", "Client Engagement", "Dispute Resolution"];
    if($ReportType == "")
        {
            return "Please select the report type";
        }
    if(!in_array($ReportType, $AllowedTypes))
        {
            return "Select a valid report type";
        }
    return "";
}

function validateUserType($UserType)
{
    $AllowedTypes = ["All Users", "Freelancers", "Clients", "Platform Staff"];
    if($UserType == "")
        {
            return "Please select the user type";
        }
    if(!in_array($UserType, $AllowedTypes))
        {
            return "Select a valid user type";
        }
    return "";
}

function validateReportDate($Date, $Label)
{
    $pattern = '/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/';
    if($Date == "")
        {
            return "Please enter the " . $Label;
        }
    if(!preg_match($pattern, $Date))
        {
            return "Enter a valid " . $Label;
        }
    $Timestamp = strtotime($Date);
    if($Timestamp === false || date("Y-m-d", $Timestamp) != $Date)
        {
            return "Enter a valid " . $Label;
        }
    $Days = (int) round(($Timestamp - strtotime(date("Y-m-d"))) / 86400);
    if($Days < -1825 || $Days > 0)
        {
            return $Label . " must be within the last 5 years and not in the future";
        }
    return "";
}

function validateReportDateRange($FromDate, $ToDate)
{
    $FromTimestamp = strtotime($FromDate);
    $ToTimestamp = strtotime($ToDate);
    if($ToTimestamp < $FromTimestamp)
        {
            return "To date must be on or after the From date";
        }
    $Days = (int) round(($ToTimestamp - $FromTimestamp) / 86400) + 1;
    if($Days > 366)
        {
            return "The date range cannot exceed 366 days";
        }
    return "";
}

function validateSections($Sections)
{
    $AllowedSections = ["Summary", "Charts", "Detailed Table", "Comments"];
    if(count($Sections) < 2)
        {
            return "Please select at least 2 report sections";
        }
    foreach($Sections as $Section)
        {
            if(!in_array($Section, $AllowedSections))
                {
                    return "Select a valid report section";
                }
        }
    return "";
}

function validateFormat($Format)
{
    $AllowedFormats = ["PDF", "Excel", "CSV"];
    if($Format == "")
        {
            return "Please select the file format";
        }
    if(!in_array($Format, $AllowedFormats))
        {
            return "Select a valid file format";
        }
    return "";
}

function validateFormatSections($Format, $Sections)
{
    if($Format == "CSV" && in_array("Charts", $Sections))
        {
            return "CSV cannot include charts. Choose PDF / Excel or untick Charts";
        }
    return "";
}

function validateSendTo($SendTo)
{
    if($SendTo == "")
        {
            return "Please enter the email";
        }
    if(!filter_var($SendTo, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a valid email address";
        }
    return "";
}

function escapeReportValue($Value)
{
    return htmlspecialchars((string) $Value, ENT_QUOTES, "UTF-8");
}

function getChartCounts($Rows)
{
    $Counts = [];
    if(count($Rows) == 0)
        {
            return $Counts;
        }
    $ChartKey = "";
    foreach(array_keys($Rows[0]) as $Key)
        {
            if(stripos($Key, "status") !== false)
                {
                    $ChartKey = $Key;
                    break;
                }
        }
    if($ChartKey == "")
        {
            $Counts["Records"] = count($Rows);
            return $Counts;
        }
    foreach($Rows as $Row)
        {
            $Value = $Row[$ChartKey];
            if($Value === null || $Value === "")
                {
                    $Value = "Not set";
                }
            if(isset($Counts[$Value]))
                {
                    $Counts[$Value] = $Counts[$Value] + 1;
                }
            else
                {
                    $Counts[$Value] = 1;
                }
        }
    return $Counts;
}

function writeReportFile($AbsolutePath, $Format, $ReportType, $UserType, $FromDate, $ToDate, $SendTo, $Sections, $Rows, $AdminName)
{
    $HasSummary = in_array("Summary", $Sections);
    $HasCharts = in_array("Charts", $Sections);
    $HasDetails = in_array("Detailed Table", $Sections);
    $HasComments = in_array("Comments", $Sections);
    $GeneratedAt = date("Y-m-d H:i:s");

    if($Format == "CSV")
        {
            $handle = fopen($AbsolutePath, "w");
            if($handle === false)
                {
                    return false;
                }
            if($HasSummary)
                {
                    fputcsv($handle, ["Report Type", $ReportType]);
                    fputcsv($handle, ["User Type", $UserType]);
                    fputcsv($handle, ["From Date", $FromDate]);
                    fputcsv($handle, ["To Date", $ToDate]);
                    fputcsv($handle, ["Send To", $SendTo]);
                    fputcsv($handle, ["Total Rows", count($Rows)]);
                    fputcsv($handle, []);
                }
            if($HasDetails)
                {
                    if(count($Rows) > 0)
                        {
                            fputcsv($handle, array_keys($Rows[0]));
                            foreach($Rows as $Row)
                                {
                                    fputcsv($handle, array_values($Row));
                                }
                        }
                    else
                        {
                            fputcsv($handle, ["No records found"]);
                        }
                    fputcsv($handle, []);
                }
            if($HasComments)
                {
                    fputcsv($handle, ["Comments", "Generated by " . $AdminName . " at " . $GeneratedAt]);
                }
            fclose($handle);
            return true;
        }

    $Html = "<!DOCTYPE html><html><head><meta charset='UTF-8'>";
    $Html .= "<title>" . escapeReportValue($ReportType) . " Report</title>";
    $Html .= "<style>";
    $Html .= "body{font-family:Arial,sans-serif;margin:30px;color:#1f2937;}";
    $Html .= "h1,h2{color:#16324f;}table{border-collapse:collapse;width:100%;margin-bottom:20px;}";
    $Html .= "th,td{border:1px solid #cbd5e1;padding:8px;text-align:left;font-size:13px;}";
    $Html .= "th{background:#e8eef5;} .chart-row{display:flex;align-items:center;gap:10px;margin:8px 0;}";
    $Html .= ".chart-label{width:180px;} .chart-track{flex:1;background:#e5e7eb;height:18px;}";
    $Html .= ".chart-bar{height:18px;background:#3b82f6;} .muted{color:#64748b;}";
    $Html .= "@media print{.no-print{display:none;}}";
    $Html .= "</style></head><body>";
    if($Format == "PDF")
        {
            $Html .= "<p class='no-print'><button onclick='window.print()'>Print / Save as PDF</button></p>";
        }
    $Html .= "<h1>" . escapeReportValue($ReportType) . " Report</h1>";

    if($HasSummary)
        {
            $Html .= "<h2>Summary</h2><table>";
            $Html .= "<tr><th>Report Type</th><td>" . escapeReportValue($ReportType) . "</td></tr>";
            $Html .= "<tr><th>User Type</th><td>" . escapeReportValue($UserType) . "</td></tr>";
            $Html .= "<tr><th>From Date</th><td>" . escapeReportValue($FromDate) . "</td></tr>";
            $Html .= "<tr><th>To Date</th><td>" . escapeReportValue($ToDate) . "</td></tr>";
            $Html .= "<tr><th>Send To</th><td>" . escapeReportValue($SendTo) . "</td></tr>";
            $Html .= "<tr><th>Total Rows</th><td>" . count($Rows) . "</td></tr>";
            $Html .= "</table>";
        }

    if($HasCharts)
        {
            $Html .= "<h2>Charts</h2>";
            $Counts = getChartCounts($Rows);
            if(count($Counts) == 0)
                {
                    $Html .= "<p>No records found.</p>";
                }
            else
                {
                    $MaxCount = max($Counts);
                    foreach($Counts as $Label => $Count)
                        {
                            $Width = $MaxCount > 0 ? (int) round(($Count / $MaxCount) * 100) : 0;
                            $Html .= "<div class='chart-row'><span class='chart-label'>" . escapeReportValue($Label) . "</span><div class='chart-track'><div class='chart-bar' style='width:" . $Width . "%'></div></div><strong>" . $Count . "</strong></div>";
                        }
                }
        }

    if($HasDetails)
        {
            $Html .= "<h2>Detailed Table</h2>";
            if(count($Rows) > 0)
                {
                    $Html .= "<table><tr>";
                    foreach(array_keys($Rows[0]) as $Header)
                        {
                            $Html .= "<th>" . escapeReportValue($Header) . "</th>";
                        }
                    $Html .= "</tr>";
                    foreach($Rows as $Row)
                        {
                            $Html .= "<tr>";
                            foreach($Row as $Value)
                                {
                                    $Html .= "<td>" . escapeReportValue($Value) . "</td>";
                                }
                            $Html .= "</tr>";
                        }
                    $Html .= "</table>";
                }
            else
                {
                    $Html .= "<p>No records found.</p>";
                }
        }

    if($HasComments)
        {
            $Html .= "<h2>Comments</h2><p class='muted'>Generated by " . escapeReportValue($AdminName) . " at " . escapeReportValue($GeneratedAt) . ".</p>";
        }

    $Html .= "</body></html>";
    return file_put_contents($AbsolutePath, $Html, LOCK_EX) !== false;
}

if(isset($_GET["download"]))
    {
        $ReportId = (int) $_GET["download"];
        $db = new Database();
        $Report = $db->getReport($ReportId, (int) $_SESSION["user_id"]);
        if($Report && $Report["file_path"] != "" && strpos($Report["file_path"], "storage/reports/") === 0)
            {
                $FilePath = __DIR__ . "/../../" . $Report["file_path"];
                if(is_file($FilePath))
                    {
                        if($Report["format"] == "CSV")
                            {
                                header("Content-Type: text/csv; charset=utf-8");
                                header("Content-Disposition: attachment; filename=\"report.csv\"");
                            }
                        else if($Report["format"] == "Excel")
                            {
                                header("Content-Type: application/vnd.ms-excel; charset=utf-8");
                                header("Content-Disposition: attachment; filename=\"report.xls\"");
                            }
                        else
                            {
                                header("Content-Type: text/html; charset=utf-8");
                                header("Content-Disposition: inline; filename=\"report.html\"");
                            }
                        readfile($FilePath);
                        exit();
                    }
            }
        header("Location: GenerateReport.php");
        exit();
    }

$ReportType = "";
$UserType = "";
$FromDate = "";
$ToDate = "";
$Sections = [];
$Format = "";
$SendTo = "";

$ReportTypeError = "";
$UserTypeError = "";
$FromDateError = "";
$ToDateError = "";
$SectionsError = "";
$FormatError = "";
$SendToError = "";
$ResultMessage = "";
$ResultClass = "";
$GeneratedReportId = 0;

if(isset($_GET["generated"]))
    {
        $db = new Database();
        $GeneratedReport = $db->getReport((int) $_GET["generated"], (int) $_SESSION["user_id"]);
        if($GeneratedReport)
            {
                $GeneratedReportId = (int) $GeneratedReport["id"];
                $ResultMessage = "Report generated successfully.";
                $ResultClass = "success";
            }
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $ReportType = $_POST["reportType"] ?? "";
        $UserType = $_POST["userType"] ?? "";
        $FromDate = $_POST["fromDate"] ?? "";
        $ToDate = $_POST["toDate"] ?? "";
        $Sections = $_POST["sections"] ?? [];
        if(!is_array($Sections))
            {
                $Sections = [];
            }
        $Format = $_POST["format"] ?? "";
        $SendTo = trim($_POST["sendTo"] ?? "");

        $ReportTypeError = validateReportType($ReportType);
        $UserTypeError = validateUserType($UserType);
        $FromDateError = validateReportDate($FromDate, "From date");
        $ToDateError = validateReportDate($ToDate, "To date");
        if($FromDateError == "" && $ToDateError == "")
            {
                $ToDateError = validateReportDateRange($FromDate, $ToDate);
            }
        $SectionsError = validateSections($Sections);
        $FormatError = validateFormat($Format);
        if($FormatError == "")
            {
                $FormatError = validateFormatSections($Format, $Sections);
            }
        $SendToError = validateSendTo($SendTo);

        if($ReportTypeError == "" && $UserTypeError == "" && $FromDateError == "" && $ToDateError == "" && $SectionsError == "" && $FormatError == "" && $SendToError == "")
            {
                $db = new Database();
                if($ReportType == "Project Activity")
                    {
                        $Rows = $db->getProjectActivity($FromDate, $ToDate);
                    }
                else if($ReportType == "Platform Revenue")
                    {
                        $Rows = $db->getPlatformRevenue($FromDate, $ToDate);
                    }
                else if($ReportType == "Freelancer Performance")
                    {
                        $Rows = $db->getFreelancerPerformance($FromDate, $ToDate);
                    }
                else if($ReportType == "Client Engagement")
                    {
                        $Rows = $db->getClientEngagement($FromDate, $ToDate);
                    }
                else
                    {
                        $Rows = $db->getDisputeResolution($FromDate, $ToDate);
                    }

                if($Format == "CSV")
                    {
                        $Extension = "csv";
                    }
                else if($Format == "Excel")
                    {
                        $Extension = "xls";
                    }
                else
                    {
                        $Extension = "html";
                    }

                $ReportDirectory = __DIR__ . "/../../storage/reports";
                if(!is_dir($ReportDirectory))
                    {
                        mkdir($ReportDirectory, 0750, true);
                    }
                $FileName = "report_" . date("Ymd_His") . "_" . bin2hex(random_bytes(4)) . "." . $Extension;
                $RelativePath = "storage/reports/" . $FileName;
                $AbsolutePath = $ReportDirectory . "/" . $FileName;
                $AdminName = $_SESSION["username"];

                if(writeReportFile($AbsolutePath, $Format, $ReportType, $UserType, $FromDate, $ToDate, $SendTo, $Sections, $Rows, $AdminName))
                    {
                        $SectionsJson = json_encode($Sections);
                        $ReportId = $db->saveReport((int) $_SESSION["user_id"], $ReportType, $UserType, $FromDate, $ToDate, $SectionsJson, $Format, $SendTo, $RelativePath);
                        if($ReportId > 0)
                            {
                                header("Location: GenerateReport.php?generated=" . $ReportId);
                                exit();
                            }
                        unlink($AbsolutePath);
                        $ResultMessage = "Report could not be saved.";
                        $ResultClass = "failed";
                    }
                else
                    {
                        $ResultMessage = "Report file could not be created.";
                        $ResultClass = "failed";
                    }
            }
        else
            {
                $ResultMessage = "Please fix the errors and try again.";
                $ResultClass = "failed";
            }
    }
?>
