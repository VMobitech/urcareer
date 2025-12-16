<?php 
	session_start();
	
	//Include Files
	include("class/dbConnection.php");
	include("class/admin.php");
	
	//Retrieving Session Variable
	
	if(isset($_SESSION["adminId"]))
	{
		
		$adminId = $_SESSION["adminId"];
		
		//echo $adminId;
	}
	else
	{
		$_SESSION['message'] = "Unauthorized access prohibited";
		header('Location:index.php');
	}
//	print_r($_POST); die;
	//Retrieving Form Fields
	$category_id = $_POST["texcategory_id1"];
	$sub_category_id = $_POST["selSubCategory1"];
	$qualification_name= $_POST["texQualification1"];
	
	//Creating dbObject 
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		
		
		$insertResult = $adminObj->insertQualification($category_id,$sub_category_id,$qualification_name,$con);
		
		if($insertResult)
		{
			$_SESSION['success'] = 'Qualification Added Successfully';
			header('Location:qualifications.php');
		}
		else
		{
			$_SESSION['failure'] = 'Oops! Something Went Wrong';
			header('Location:qualifications.php');
		}
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

?>