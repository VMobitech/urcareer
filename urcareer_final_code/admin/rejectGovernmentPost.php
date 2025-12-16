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
	
	$postId = $_REQUEST["postId"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	
	if($con)
	{
		$adminObj = new admin();
		
		$updateResult = $adminObj->rejectGovernmentPost($postId,$con);
		
		if($updateResult)
		{
			if(isset($_REQUEST['page']))
			{
				$_SESSION['success'] = 'Post Rejected Successfully';
				header('Location:approvedGovernmentPosts.php');
			}
			else
			{
				$_SESSION['success'] = 'post Rejected Successfully';
				header('Location:pendingGovernmentPosts.php');
			}
			
		}
		else
		{
			if(isset($_REQUEST['page']))
			{
				$_SESSION['failure'] = 'Oops! Something Went Wrong';
				header('Location:approvedGovernmentPosts.php');
			}
			else
			{
				$_SESSION['failure'] = 'Oops! Something Went Wrong';
				header('Location:approvedGovernmentPosts.php');
			}
			
		}
		
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
	
?>