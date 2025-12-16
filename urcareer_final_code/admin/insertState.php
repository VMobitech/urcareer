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
//	$countryId = $_REQUEST["selCountry1"];
	$state = $_REQUEST["texState1"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		
		$check_state = $adminObj->check_state($state,$con);
		if($check_state)
        {
            $_SESSION['failure'] = $state.' already exist, Try another.';
			header('Location:states.php');
            
        }  else {
            
            $insertResult = $adminObj->insertState($state,$con);
    		
    		if($insertResult)
    		{
    			$_SESSION['success'] = 'State Added Successfully';
    			header('Location:states.php');
    		}
    		else
    		{
    			$_SESSION['failure'] = 'Oops! Something Went Wrong';
    			header('Location:states.php');
    		}
    		
        } 		

	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

	
	
	

?>