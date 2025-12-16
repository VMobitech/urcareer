<?php
    session_start();

    // Included Files
    include("class/admin.php"); 
    include("class/dbConnection.php");

    // Retrieving Session Variable
    if (isset($_SESSION["adminId"])) {
        $adminId = $_SESSION["adminId"];
    } else {
        $_SESSION['message'] = "Unauthorized access prohibited";
        header('Location:index.php');
    }

    // Retrieving Form Fields
    $subCategoryId = $_POST["id"];  // texSubCategoryId11
    $categoryId = $_POST["selCategory111"]; // selCategory111
    $sub_category_name = $_POST["texSubCategory111"];  // texSubCategory11
    $description = $_POST["description"];  // texSubCategory11
    $old_image = $_POST["old_image"];  // texSubCategory11

    $final_file = $old_image; // Default to old image

    if (isset($_FILES['updatedImage']) && $_FILES['updatedImage']['size'] > 0) {
        $file = $_FILES['updatedImage']['name'];
        $file_loc = $_FILES['updatedImage']['tmp_name'];
        // $file_size = $_FILES['updatedImage']['size'];
        $folder = "uploads/";

        // Check if the uploads folder exists, if not, create it
        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }

        // $new_size = $file_size / 1024;
        $new_file_name = strtolower($file);
        $final_file = str_replace(' ', '-', $new_file_name);

        // Move the uploaded file to the desired folder
        if (move_uploaded_file($file_loc, $folder . $final_file)) {
            echo "File uploaded successfully.";
        } else {
            echo "Error uploading file.";
            $final_file = $old_image; // Revert to old image on error
        }
    }

    $dbObject = new dbConnection();
    $con = $dbObject->getConnection();
    if ($con) {
        $adminObj = new admin();
        $updateResult = $adminObj->updateSubCategory($subCategoryId, $sub_category_name, $description, $final_file, $con);

        if ($updateResult) {
            $_SESSION['success'] = 'Sub Category Updated Successfully';
            header('Location:sub_categories.php');
        } else {
            $_SESSION['failure'] = 'Oops! Something Went Wrong';
            header('Location:sub_categories.php');
        }
    } else {
        echo mysqli_errno() . "<br/>" . mysqli_error();
    }
?>