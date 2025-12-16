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
		
		$updateResult = $adminObj->rejectInstitutePost($postId,$con);
		
		if($updateResult)
		{
			if(isset($_REQUEST['page']))
			{
			    //print_r($_REQUEST['page']); die;
				$_SESSION['success'] = 'Post Rejected Successfully';
				header('Location:approvedinstitutePosts.php');
			}
			else
			{
				$_SESSION['success'] = 'Post Rejected Successfully';
				header('Location:pendinginstitutePosts.php');
			}
			
		}
		else
		{
			if(isset($_REQUEST['page']))
			{
				$_SESSION['failure'] = 'Oops! Something Went Wrong';
				header('Location:approvedinstitutePosts.php');
			}
			else
			{
				$_SESSION['failure'] = 'Oops! Something Went Wrong';
				header('Location:approvedinstitutePosts.php');
			}
			
		}
		
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
	
?>