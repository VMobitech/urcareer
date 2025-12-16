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
	$CategoryId = $_REQUEST["CategoryId"];
	$subCategoryId = $_REQUEST["subCategoryId"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		 
	
		 $getResult = $adminObj->getPostCount($CategoryId,$subCategoryId,$con);
		 $QualifysCount = $adminObj->getQualificationSubIdsCount($subCategoryId,$con);
		  
		  // print_r($QualifysCount); die;
    		/*if($getResult == 0 || $QualifysCount == 0)
    		{
    		    $deleteResult = $adminObj->deleteSubCategory($subCategoryId,$con);
    		    if($deleteResult)
        		{
        			$_SESSION['success'] = 'Sub Category Deleted Successfully';
        			header('Location:sub_categories.php');
        		}
        		else
        		{
        			$_SESSION['failure'] = 'Oops! Something Went Wrong';
        			header('Location:sub_categories.php');
        		}
    		}else*/ if($getResult != 0) {
    		    	$_SESSION['failure'] = 'This Sub Category has Posts, you can not delete this Sub Category';
        			header('Location:sub_categories.php');
    		    
    		}else if($QualifysCount != 0) {
    		    
    		    	$_SESSION['failure'] = 'This Sub Category has Qualifications, You can not delete this Directly.';
        			header('Location:sub_categories.php');
    		    
    		}else {
    		    
    		    $deleteResult = $adminObj->deleteSubCategory($subCategoryId,$con);
    		    if($deleteResult)
        		{
        			$_SESSION['success'] = 'Sub Category Deleted Successfully';
        			header('Location:sub_categories.php');
        		}
        		else
        		{
        			$_SESSION['failure'] = 'Oops! Something Went Wrong';
        			header('Location:sub_categories.php');
        		}
    		}
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

	
	
	

?>