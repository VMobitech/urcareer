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
	//print_r($_REQUEST); die;
	//Retrieving Form Fields
	$cityId = $_REQUEST["hidCityId111"];
	//$stateId = $_REQUEST["selState111"];
	$city = $_REQUEST["texCity111"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		
		
		$updateResult = $adminObj->updateCity($cityId,$city,$con);
		
		if($updateResult)
		{
			$_SESSION['success'] = 'City updated Successfully';
			header('Location:cities.php');
		}
		else
		{
			$_SESSION['failure'] = 'Oops! Something Went Wrong';
			header('Location:cities.php');
		}
		 
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}


?>