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
	$cityId = $_REQUEST["cityId"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		
		
		$deleteResult = $adminObj->deleteCity($cityId,$con);
		
		if($deleteResult)
		{
			$_SESSION['success'] = 'City Deleted Successfully';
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