<?php
require_once __DIR__."/../Model/db.php";
session_start();

if(!isset($_SESSION["loged_in"]) || !isset($_SESSION["role"]) || $_SESSION["role"] != "admin" || !isset($_SESSION["user_id"]))
    {
        header("Location: AdminLogin.php");
        exit();
    }

function validateCategoryCode($Code)
{
    $pattern = '/^[A-Z]{3}-[0-9]{2}$/';
    if($Code == "")
        {
            return "Please enter the Category code";
        }
    if(!preg_match($pattern, $Code))
        {
            return "Use the format WEB-01";
        }
    return "";
}

function validateCategoryName($Name)
{
    $pattern = '/^[A-Za-z0-9 &\/.-]{3,40}$/';
    if($Name == "")
        {
            return "Please enter the category name";
        }
    if(!preg_match($pattern, $Name))
        {
            return "Use 3 - 40 letters, numbers, spaces or basic punctuation";
        }
    return "";
}

function validateLeadName($Name)
{
    $pattern = "/^[A-Za-z][A-Za-z .'-]{1,49}$/";
    if($Name == "")
        {
            return "Please enter the name";
        }
    if(!preg_match($pattern, $Name))
        {
            return "Use 2 - 50 letters, spaces, apostrophes or hyphens";
        }
    return "";
}

function validateBudget($Budget, $Label)
{
    $pattern = '/^[0-9]+$/';
    if($Budget == "")
        {
            return "Please enter the " . $Label;
        }
    if(!preg_match($pattern, $Budget))
        {
            return $Label . " must be a whole number";
        }
    $Value = (int) $Budget;
    if($Value < 500 || $Value > 5000000)
        {
            return $Label . " must be a whole number between 500 and 5000000";
        }
    return "";
}

function validateMaxBudget($MaxBudget, $MinBudget)
{
    $Error = validateBudget($MaxBudget, "maximum budget");
    if($Error != "")
        {
            return $Error;
        }
    if($MinBudget != "" && preg_match('/^[0-9]+$/', $MinBudget) && (int) $MaxBudget < (int) $MinBudget)
        {
            return "Maximum budget must be greater than or equal to the minimum budget";
        }
    return "";
}

function validateCategoryStatus($Status)
{
    $AllowedStatus = ["Open", "Paused"];
    if($Status == "")
        {
            return "Please select the category status";
        }
    if(!in_array($Status, $AllowedStatus))
        {
            return "Select a valid category status";
        }
    return "";
}

function validateCategorySkills($Skills)
{
    $AllowedSkills = ["HTML/CSS", "JavaScript", "Figma", "UI/UX Design", "Photoshop", "SEO", "Content Writing"];
    if(count($Skills) < 1)
        {
            return "Please select at least 1 related skill";
        }
    foreach($Skills as $Skill)
        {
            if(!in_array($Skill, $AllowedSkills))
                {
                    return "Select a valid related skill";
                }
        }
    return "";
}

function validateDescription($Description)
{
    if($Description == "")
        {
            return "Please enter the Description";
        }
    if(strlen($Description) < 20 || strlen($Description) > 200)
        {
            return "Description must be 20 - 200 characters";
        }
    return "";
}

$DeptCode = "";
$DeptName = "";
$DeptLead = "";
$MinBudget = "";
$MaxBudget = "";
$CategoryStatus = "";
$CategorySkills = [];
$Description = "";

$DeptCodeError = "";
$DeptNameError = "";
$DeptLeadError = "";
$MinBudgetError = "";
$MaxBudgetError = "";
$CategoryStatusError = "";
$CategorySkillsError = "";
$DescriptionError = "";
$ResultMessage = "";
$ResultClass = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $DeptCode = trim($_POST["deptCode"] ?? "");
        $DeptName = trim($_POST["deptName"] ?? "");
        $DeptLead = trim($_POST["deptLead"] ?? "");
        $MinBudget = trim($_POST["minBudget"] ?? "");
        $MaxBudget = trim($_POST["maxBudget"] ?? "");
        $CategoryStatus = $_POST["categoryStatus"] ?? "";
        $CategorySkills = $_POST["categorySkills"] ?? [];
        if(!is_array($CategorySkills))
            {
                $CategorySkills = [];
            }
        $Description = trim($_POST["description"] ?? "");

        $DeptCodeError = validateCategoryCode($DeptCode);
        $DeptNameError = validateCategoryName($DeptName);
        $DeptLeadError = validateLeadName($DeptLead);
        $MinBudgetError = validateBudget($MinBudget, "minimum budget");
        $MaxBudgetError = validateMaxBudget($MaxBudget, $MinBudget);
        $CategoryStatusError = validateCategoryStatus($CategoryStatus);
        $CategorySkillsError = validateCategorySkills($CategorySkills);
        $DescriptionError = validateDescription($Description);

        if($DeptCodeError == "" && $DeptNameError == "" && $DeptLeadError == "" && $MinBudgetError == "" && $MaxBudgetError == "" && $CategoryStatusError == "" && $CategorySkillsError == "" && $DescriptionError == "")
            {
                $DeptCode = strtoupper($DeptCode);
                $db = new Database();
                if($db->categoryCodeExists($DeptCode))
                    {
                        $DeptCodeError = "Category Code Already Exist";
                        $ResultMessage = "Please fix the errors and try again.";
                        $ResultClass = "failed";
                    }
                else if($db->categoryNameExists($DeptName))
                    {
                        $DeptNameError = "Category Name Already Exist";
                        $ResultMessage = "Please fix the errors and try again.";
                        $ResultClass = "failed";
                    }
                else
                    {
                        $SkillRows = $db->getSkills();
                        $SkillMap = [];
                        foreach($SkillRows as $SkillRow)
                            {
                                $SkillMap[$SkillRow["name"]] = (int) $SkillRow["id"];
                            }

                        $SkillsValid = true;
                        foreach($CategorySkills as $SelectedSkill)
                            {
                                if(!isset($SkillMap[$SelectedSkill]))
                                    {
                                        $SkillsValid = false;
                                    }
                            }

                        if(!$SkillsValid)
                            {
                                $CategorySkillsError = "Select a valid related skill";
                                $ResultMessage = "Please fix the errors and try again.";
                                $ResultClass = "failed";
                            }
                        else
                            {
                                $CreatedBy = (int) $_SESSION["user_id"];
                                $StatusValue = strtolower($CategoryStatus);
                                $CategoryId = $db->addCategory($DeptCode, $DeptName, $DeptLead, $Description, (float) $MinBudget, (float) $MaxBudget, $StatusValue, $CreatedBy);
                                if($CategoryId > 0)
                                    {
                                        $SkillsSaved = true;
                                        foreach($CategorySkills as $SelectedSkill)
                                            {
                                                if(!$db->addCategorySkill($CategoryId, $SkillMap[$SelectedSkill]))
                                                    {
                                                        $SkillsSaved = false;
                                                    }
                                            }
                                        if($SkillsSaved)
                                            {
                                                $ResultMessage = "Category saved successfully.";
                                                $ResultClass = "success";
                                                $DeptCode = "";
                                                $DeptName = "";
                                                $DeptLead = "";
                                                $MinBudget = "";
                                                $MaxBudget = "";
                                                $CategoryStatus = "";
                                                $CategorySkills = [];
                                                $Description = "";
                                            }
                                        else
                                            {
                                                $ResultMessage = "Category was saved, but some skills could not be linked.";
                                                $ResultClass = "failed";
                                            }
                                    }
                                else
                                    {
                                        $ResultMessage = "Category could not be saved.";
                                        $ResultClass = "failed";
                                    }
                            }
                    }
            }
        else
            {
                $ResultMessage = "Please fix the errors and try again.";
                $ResultClass = "failed";
            }
    }
?>
