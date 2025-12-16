<?php 
	session_start();
	
	//Include Files
	include("class/dbConnection.php");
	include("class/admin.php");
	
	//Retrieving Form Fields
	$email = $_POST["email"];
	$password = $_POST["password"];
	$rememberMe = $_POST["remember"];
	
	 //Creating dbObject for dbConnection
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	
	if($con)
	{
		//Creating admin Object
		
		$adminObj = new admin();
		$message = $adminObj->checkAdminDetails($email,$password,$rememberMe,$con);
               
		
		if($message == "correct")
		{
			$adminId = $adminObj->getAdminId($email,$con);
			$_SESSION["adminId"] = $adminId;
// 			header('Location:home.php');
            echo json_encode(array('status'=>200, 'meeasge'=>"Logged in successfully"));
		}
		else
		{
			$_SESSION['message'] = $message;;
// 			header("Location:index.php");
          echo json_encode(array('status'=>400, 'meeasge'=>"Faild to Login"));
		} 
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
?>