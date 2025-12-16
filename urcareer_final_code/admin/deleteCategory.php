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
	$categoryId = $_REQUEST["categoryId"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		
		
		$deleteResult = $adminObj->deleteCategory($categoryId,$con);
		
		if($deleteResult)
		{
			$_SESSION['success'] = 'Category Deleted Successfully';
			header('Location:categories.php');
		}
		else
		{
			$_SESSION['failure'] = 'Oops! Something Went Wrong';
			header('Location:categories.php');
		}
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

	
	
	

?>