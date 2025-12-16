<?php
session_start();

// Included Files
include("class/admin.php");    
include("class/dbConnection.php");

// Check Session Variable
if (!isset($_SESSION["adminId"])) {
    $_SESSION['message'] = "Unauthorized access prohibited";
    header('Location: index.php');
    exit();
}

$adminId = $_SESSION["adminId"];

// Retrieve Form Fields
$title = $_REQUEST["title"];
$description = $_REQUEST["privacy"];
$id = $_REQUEST["privacy_id"];

$dbObject = new dbConnection();
$con = $dbObject->getConnection();

if ($con) {
    $adminObj = new admin();
    $updateResult = $adminObj->update_privacy_policy($id, $title, $description, $con, $adminId);
    
    if ($updateResult) {
        echo 'Privacy Policy Updated Successfully';
    } else {
        echo 'Oops! Something Went Wrong';
    }
    header('Location: privacy_policy.php');
    exit();
} else {
    echo mysqli_connect_errno() . "<br/>" . mysqli_connect_error();
}
?>
