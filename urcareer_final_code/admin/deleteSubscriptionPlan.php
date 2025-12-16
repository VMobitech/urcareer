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
	$planId = $_REQUEST["planId"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		
		
		$deleteResult = $adminObj->deleteSubscriptionPlan($planId,$con);
		
		if($deleteResult)
		{
			$_SESSION['success'] = 'Subscription Plan Deleted Successfully';
			header('Location:subscriptionPlans.php');
		}
		else
		{
			$_SESSION['failure'] = 'Oops! Something Went Wrong';
			header('Location:subscriptionPlans.php');
		}
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

	
	
	

?>