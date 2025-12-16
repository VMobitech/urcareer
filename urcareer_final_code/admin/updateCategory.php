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
$categoryId = $_REQUEST["id"];
$category_name = $_REQUEST["updatedCategory"];

// Initialize $final_file to null
$final_file = null;

// Check if a new image is uploaded
// if(isset($_FILES['updatedImage']) && $_FILES['updatedImage']['size'] > 0) {
//     $file = $_FILES['updatedImage']['name'];
//     $file_loc = $_FILES['updatedImage']['tmp_name'];
//     $file_size = $_FILES['updatedImage']['size'];
//     $folder = "uploads/";
//     $new_size = $file_size / 1024;
//     $new_file_name = strtolower($file);
//     $final_file = str_replace(' ', '-', $new_file_name);
// }

if (isset($_FILES['updatedImage']) && $_FILES['updatedImage']['size'] > 0) {
    $file = $_FILES['updatedImage']['name'];
    $file_loc = $_FILES['updatedImage']['tmp_name'];
    $file_size = $_FILES['updatedImage']['size'];
    $folder = "uploads/";

    // Check if the uploads folder exists, if not, create it
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $new_size = $file_size / 1024;
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);

    // Move the uploaded file to the desired folder
    if (move_uploaded_file($file_loc, $folder . $final_file)) {
        echo "File uploaded successfully.";
    } else {
        echo "Error uploading file.";
    }
} else {
    echo "No file selected or file size is 0.";
}

//print_r($final_file);die;
$dbObject = new dbConnection();
$con = $dbObject->getConnection();

if($con) {
    $adminObj = new admin();
    
    if ($final_file !== null) {
        $updateResult = $adminObj->updateCategory($categoryId, $category_name, $final_file, $con);
    } else {
        $updateResult = $adminObj->updateCategory($categoryId, $category_name, null, $con);
    }
    
    if($updateResult) {
        $_SESSION['success'] = 'Category Updated Successfully';
        header('Location:categories.php');
    } else {
        $_SESSION['failure'] = 'Oops! Something Went Wrong';
        header('Location:categories.php');
    }
} else {
    echo mysqli_errno()."<br/>".mysqli_error();
}
?>
