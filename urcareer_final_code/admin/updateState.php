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
	//print_r($_REQUEST);die;
	$stateId = $_REQUEST["texStateId111"];
	//$countryId = $_REQUEST["selCountry111"];
	$state = $_REQUEST["texState111"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		
		
		$updateResult = $adminObj->updateState($stateId,$state,$con);
		
		if($updateResult)
		{
			$_SESSION['success'] = 'State Updated Successfully';
			header('Location:states.php');
		}
		else
		{
			$_SESSION['failure'] = 'Oops! Something Went Wrong';
			header('Location:states.php');
		}
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

	
	
	

?>