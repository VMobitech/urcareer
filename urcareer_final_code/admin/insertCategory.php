<?php
session_start();

//Included Files
include("class/admin.php");
include("class/dbConnection.php");

//Retrieving Session Variable
if(isset($_SESSION["adminId"])) {
    $adminId = $_SESSION["adminId"];
    echo $adminId;
} else {
    $_SESSION['message'] = "Unauthorized access prohibited";
    header('Location:index.php');
    exit; // Make sure to exit after redirecting
}

$category_name = $_POST["texCategory"];
#print_r($category_name);

$file = $_FILES['addimage']['name'];
$file_loc = $_FILES['addimage']['tmp_name'];
$file_size = $_FILES['addimage']['size'];
$folder = "uploads/";
$new_size = $file_size / 1024;
$new_file_name = strtolower($file);
$final_file = str_replace(' ', '-', $new_file_name);
#print_r($final_file);

// Check if file upload encountered any errors
if ($_FILES['addimage']['error'] !== UPLOAD_ERR_OK) {
    echo "File upload failed with error code: " . $_FILES['addimage']['error'];
    exit;
}

// Move the uploaded file to the upload directory
if (move_uploaded_file($file_loc, $folder . $final_file)) {
    echo "File uploaded successfully.";
} else {
    echo "Error moving uploaded file.";
    exit;
}

$dbObject = new dbConnection();
$con = $dbObject->getConnection();
if ($con) {
    $adminObj = new admin();

    $insertResult = $adminObj->insertCategory($category_name, $final_file, $con);

    if ($insertResult) {
        $_SESSION['success'] = 'Category Added Successfully';
        header('Location:categories.php');
        exit;
    } else {
        $_SESSION['failure'] = 'Oops! Something Went Wrong';
        header('Location:categories.php');
        exit;
    }
} else {
    echo mysqli_errno() . "<br/>" . mysqli_error();
    exit;
}
?>