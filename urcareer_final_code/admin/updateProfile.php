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
	$name = $_REQUEST["name"];
	$email = $_REQUEST["email"];
	$mobile = $_REQUEST["mobile"];
	//print_r($_REQUEST); die;
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		
		
		$updateResult = $adminObj->updateProfile($name,$email,$mobile,$con,$adminId);
		
		if($updateResult)
		{
			$_SESSION['success'] = 'Profile Updated Successfully';
			header('Location:editProfile.php');
		}
		else
		{
			$_SESSION['failure'] = 'Oops! Something Went Wrong';
			header('Location:editProfile.php');
		}
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

	
	
	

?>