<?php
session_start();
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/../Model/activity.php";

if (!isset($_SESSION["freelancer_id"])) {
    header("Location: FreelancerLogin.php");
    exit;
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

$allowedCategories = ["Web Development", "Design", "Digital Marketing", "Content Writing"];

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $title = trim($_POST["title"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $deliveryTime = trim($_POST["deliveryTime"] ?? "");

    if (strlen($title) < 10 || strlen($title) > 100) {
        $titleErr = "Service title must be between 10 and 100 characters.";
    }

    if (!in_array($category, $allowedCategories, true)) {
        $catErr = "Please select a valid category.";
    }

    if (strlen($description) < 100) {
        $descErr = "Description must be at least 100 characters.";
    }

    if ($price === "" || !is_numeric($price) || (float) $price <= 0) {
        $priceErr = "Price must be greater than 0.";
    }

    if ($deliveryTime === "" || !ctype_digit($deliveryTime) || (int) $deliveryTime < 1 || (int) $deliveryTime > 90) {
        $timeErr = "Delivery time must be between 1 and 90 days.";
    }

    $savedImagePath = null;
    if (isset($_FILES["imageFile"]) && ($_FILES["imageFile"]["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES["imageFile"];
        if ($file["error"] !== UPLOAD_ERR_OK || !is_uploaded_file($file["tmp_name"])) {
            $imgErr = "Error uploading image.";
        } elseif ($file["size"] > 2 * 1024 * 1024) {
            $imgErr = "Image size must not exceed 2 MB.";
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file["tmp_name"]);
            $allowedMimes = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp",
            ];
            if (!isset($allowedMimes[$mime])) {
                $imgErr = "Only JPG, PNG, and WEBP images are allowed.";
            } else {
                $uploadDir = __DIR__ . "/../storage/uploads/";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0750, true);
                }
                $newName = bin2hex(random_bytes(16)) . "." . $allowedMimes[$mime];
                if (move_uploaded_file($file["tmp_name"], $uploadDir . $newName)) {
                    $savedImagePath = "storage/uploads/" . $newName;
                } else {
                    $imgErr = "Failed to save uploaded image.";
                }
            }
        }
    }

    if ($titleErr === "" && $catErr === "" && $descErr === "" && $priceErr === "" && $timeErr === "" && $imgErr === "") {
        $db = new Database();
        $ok = $db->createService(
            (int) $_SESSION["freelancer_id"],
            $title,
            $category,
            $description,
            (float) $price,
            (int) $deliveryTime,
            $savedImagePath
        );

        if ($ok) {
            appendFreelancerActivity([
                "event" => "service_created",
                "freelancer_id" => (int) $_SESSION["freelancer_id"],
                "title" => $title,
                "category" => $category,
                "image_path" => $savedImagePath,
                "timestamp" => date(DATE_ATOM),
            ]);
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
