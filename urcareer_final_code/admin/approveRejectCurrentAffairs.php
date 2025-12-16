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
	
	$status = $_REQUEST["status"];
	$postId = $_REQUEST["postId"];
	#print_r($_REQUEST); die;
	if($status == '1') { $message = 'Post Approved Successfully'; } else if($status == '2') { $message = 'Post Rejected Successfully'; } 
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	
	if($con)
	{
		$adminObj = new admin();   
		 
		$updateResult = $adminObj->approverejectCurrentAffairsPost($status,$postId,$con);
		
		if($updateResult)
		{
			$_SESSION['success'] = $message;
			header('Location:current_affairs.php');
		}
		else
		{
			$_SESSION['failure'] = 'Oops! Something Went Wrong';
			header('Location:current_affairs.php');
		}
		
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
	
?>