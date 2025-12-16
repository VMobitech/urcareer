<?php
session_start();

// Included Files
include("class/admin.php");    
include("class/dbConnection.php");

// Retrieving Session Variable
if(isset($_SESSION["adminId"])) {    
    $adminId = $_SESSION["adminId"];            
} else {
    $_SESSION['message'] = "Unauthorized access prohibited";
    header('Location:index.php');
}

// Retrieving Form Fields
$bannerId = $_REQUEST["id"];
$banner_name = $_REQUEST["updatedbanner"];

// Initialize $final_file to null
$final_file = null;

// Check if a new image is uploaded
if(isset($_FILES['updatedImage']) && $_FILES['updatedImage']['size'] > 0) {
    $file = $_FILES['updatedImage']['name'];
    $file_loc = $_FILES['updatedImage']['tmp_name'];
    $file_size = $_FILES['updatedImage']['size'];
    $folder = "uploads/";
    $new_size = $file_size / 1024;
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);
}

$dbObject = new dbConnection();
$con = $dbObject->getConnection();

if($con) {
    $adminObj = new admin();
    
    if ($final_file !== null) {
        $updateResult = $adminObj->updatebanner($bannerId, $banner_name, $final_file, $con);
    } else {
        $updateResult = $adminObj->updatebanner($bannerId, $banner_name, null, $con);
    }
    
    if($updateResult) {
        $_SESSION['success'] = 'banner Updated Successfully';
        header('Location:banners.php');
    } else {
        $_SESSION['failure'] = 'Oops! Something Went Wrong';
        header('Location:banners.php');
    }
} else {
    echo mysqli_errno()."<br/>".mysqli_error();
}
?>
