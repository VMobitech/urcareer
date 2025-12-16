<?php 
	session_start();
	
	//Included Files
	
	include("class/admin.php");	
	include("class/dbConnection.php");


	//Retrieving Session Variable
	
	if(isset($_SESSION["adminId"]))
	{
		
		$adminId = $_SESSION["adminId"];
		
		//echo $adminId;
	}
	else
	{
		header('Location:index.php?message=Unauthorized%20Access%20Prohobited');
	}
	
	//Retrieving Form Fields
	$currentPassword = $_REQUEST["pasCurrentPassword1"]; 
	$newPassword = sha1($_REQUEST["pasConfirmPassword1"]);
	
	//Creating dbObject 
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		
		$recordSet = $adminObj->getAdminDetails($adminId,$con);
		while($row = mysqli_fetch_array($recordSet))
		{
			$dbPassword = $row["password"];
			
			//echo $dbPassword;
		}
		 if($dbPassword == sha1($currentPassword))
		{
			$passwordResult = $adminObj->setPassword($adminId,$newPassword,$con);
			
			if($passwordResult)
			{
				$_SESSION['success'] = 'Password Updated Successfully';
				header('Location:changePassword.php');
			}
			else
			{
				$_SESSION['failure'] = 'Oops! Something Went Wrong';
				header('Location:changePassword.php');
			}
		} 
		else
		{
			$_SESSION['failure'] = 'Invalid Current Password';
			header('Location:changePassword.php');
		}
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
	

?>