<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

if (!isset($_SESSION["freelancer_id"])) {
    header("Location: FreelancerLogin.php");
    exit;
}

function validateServiceTitle(string $title): string
{
    if (strlen($title) < 10 || strlen($title) > 100) {
        return "Service title must be between 10 and 100 characters.";
    }
    return "";
}

function validateServiceCategory(string $categoryId, array $categories): string
{
    if ($categoryId === "" || !ctype_digit($categoryId)) {
        return "Please select a valid category.";
    }
    foreach ($categories as $cat) {
        if ((int) $cat["id"] === (int) $categoryId) {
            return "";
        }
    }
    return "Please select a valid category.";
}

function validateServiceDescription(string $description): string
{
    if (strlen($description) < 100) {
        return "Description must be at least 100 characters.";
    }
    return "";
}

function validateServicePrice(string $price): string
{
    if ($price === "" || !is_numeric($price) || (float) $price <= 0) {
        return "Price must be greater than 0.";
    }
    return "";
}

function validateDeliveryTime(string $days): string
{
    if ($days === "" || !ctype_digit($days) || (int) $days < 1 || (int) $days > 90) {
        return "Delivery time must be between 1 and 90 days.";
    }
    return "";
}

function validateServiceImage(?array $file, ?string &$savedPath): string
{
    $savedPath = null;
    if ($file === null || ($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return "";
    }
    if ($file["error"] !== UPLOAD_ERR_OK || !is_uploaded_file($file["tmp_name"])) {
        return "Error uploading image.";
    }
    if ($file["size"] > 2 * 1024 * 1024) {
        return "Image size must not exceed 2 MB.";
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file["tmp_name"]);
    $allowedMimes = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp",
    ];
    if (!isset($allowedMimes[$mime])) {
        return "Only JPG, PNG, and WEBP images are allowed.";
    }

    $uploadDir = __DIR__ . "/../storage/uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0750, true);
    }
    $newName = bin2hex(random_bytes(16)) . "." . $allowedMimes[$mime];
    if (!move_uploaded_file($file["tmp_name"], $uploadDir . $newName)) {
        return "Failed to save uploaded image.";
    }

    $savedPath = "storage/uploads/" . $newName;
    return "";
}

$title = "";
$category = "";
$description = "";
$price = "";
$deliveryTime = "";

$titleErr = "";
$catErr = "";
$descErr = "";
$priceErr = "";
$timeErr = "";
$imgErr = "";
$successMsg = "";

$db = new Database();
$categories = $db->getCategories();

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $title = trim($_POST["title"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $deliveryTime = trim($_POST["deliveryTime"] ?? "");

    $titleErr = validateServiceTitle($title);
    $catErr = validateServiceCategory($category, $categories);
    $descErr = validateServiceDescription($description);
    $priceErr = validateServicePrice($price);
    $timeErr = validateDeliveryTime($deliveryTime);

    $savedImagePath = null;
    if ($titleErr === "" && $catErr === "" && $descErr === "" && $priceErr === "" && $timeErr === "") {
        $imgErr = validateServiceImage($_FILES["imageFile"] ?? null, $savedImagePath);
    }

    if ($titleErr === "" && $catErr === "" && $descErr === "" && $priceErr === "" && $timeErr === "" && $imgErr === "") {
        $ok = $db->createService(
            (int) $_SESSION["freelancer_id"],
            $title,
            (int) $category,
            $description,
            (float) $price,
            (int) $deliveryTime,
            $savedImagePath
        );

        if ($ok) {
            $successMsg = "Service published successfully!";
            $title = $category = $description = $price = $deliveryTime = "";
        } else {
            if ($savedImagePath !== null && file_exists(__DIR__ . "/../" . $savedImagePath)) {
                unlink(__DIR__ . "/../" . $savedImagePath);
            }
            $titleErr = "Could not publish service. Please try again.";
        }
    }
}
