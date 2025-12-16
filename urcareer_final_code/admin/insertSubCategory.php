<?php
    session_start();
    
    //Included Files
    
    include("class/admin.php"); 
    include("class/dbConnection.php");


    //Retrieving Session Variable
    
    if(isset($_SESSION["adminId"]))
    {   
        $adminId = $_SESSION["adminId"];            
    }
    else
    {
        $_SESSION['message'] = "Unauthorized access prohibited";
        header('Location:index.php');
    }
    
    
    //Retrieving Form Fields 
    
    $categoryId = $_POST["selCategory1"];
    $sub_category_name = $_POST["texSubCategory1"];
    $file = $_FILES['addimage']['name'];
    $file_loc = $_FILES['addimage']['tmp_name'];
    $file_size = $_FILES['addimage']['size'];
    $folder = "uploads/";
    $new_size = $file_size / 1024;
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);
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
    if($con)
    {
        $adminObj = new admin();
        //print_r($sub_category_name); die;
        $isExist = $adminObj->checkIsExist($categoryId,$sub_category_name,$con);
    //  print_r($isExist); die;
        if($isExist == 0) {
            
            $insertResult = $adminObj->insertSubCategory($categoryId,$sub_category_name,$final_file,$con);
        
            if($insertResult)
            {
                $_SESSION['success'] = 'Sub category Added Successfully';
                header('Location:sub_categories.php');
                exit;
            }
            else
            {
                $_SESSION['failure'] = 'Oops! Something Went Wrong';
                header('Location:sub_categories.php');
                exit;
            }
        }else {
            
            $_SESSION['failure'] = $sub_category_name.' is already exist, please enter another.';
            header('Location:sub_categories.php');
        }
        
    }
    else
    {
        echo mysqli_errno()."<br/>".mysqli_error();
        exit;
    }

    
?>