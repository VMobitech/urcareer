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
	$countryId = $_REQUEST["selCountry1"];
	$stateId = $_REQUEST["selState1"];
	$city = $_REQUEST["texCity1"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		
		$check_city = $adminObj->check_city($stateId,$city,$con);
		if($check_city)
		{
		    $_SESSION['failure'] = $city.' already exist, Try another.';
			header('Location:cities.php');
			
		} else { 
		    
		    $insertResult = $adminObj->insertCity($stateId,$city,$con);
		
    		if($insertResult)
    		{
    			$_SESSION['success'] = 'City Added Successfully';
    			header('Location:cities.php');
    		}
    		else
    		{
    			$_SESSION['failure'] = 'Oops! Something Went Wrong';
    			header('Location:cities.php');
    		}
		}

	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

	
	
	

?>