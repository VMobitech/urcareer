<?php 
	session_start();
	
	//Include Files
	include("class/dbConnection.php");
	include("class/admin.php");
	
	//Retrieving Session Variable
	
	if(isset($_SESSION["adminId"]))
	{
		
		$adminId = $_SESSION["adminId"];
		
		//echo $adminId;
	}
	else
	{
		$_SESSION['message'] = "Unauthorized access prohibited";
		header('Location:index.php');
	}
	
	//Retrieving Form Fields
	$planId = $_POST["texPlanId111"];
	$planName = $_POST["texPlanName111"];
	$postLimit = $_POST["texPostLimit111"];
	$price = $_POST["texPrice111"];
	
	//Creating dbObject 
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		
		
		$updateResult = $adminObj->updateSubscriptionPlan($planId,$planName,$postLimit,$price,$con);
		
		if($updateResult)
		{
			$_SESSION['success'] = 'Subscription Plan Updated Successfully';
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