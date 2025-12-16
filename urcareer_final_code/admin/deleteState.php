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
	$stateId = $_REQUEST["stateId"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		
		$getResult = $adminObj->getUserCountByStateId($stateId,$con);
		   
		    
		if($getResult == 0)
		{
    		$deleteResult = $adminObj->deleteState($stateId,$con);
    		
    		if($deleteResult)
    		{
    			$_SESSION['success'] = 'State Deleted Successfully';
    			header('Location:states.php');
    		}
    		else
    		{
    			$_SESSION['failure'] = 'Oops! Something Went Wrong';
    			header('Location:states.php');
    		}
    		
		}else {
    		    	$_SESSION['failure'] = 'This State has Users, you can not delete this State';
        			header('Location:states.php');
    		    
    		}
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

	
	
	

?>