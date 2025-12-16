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
	
	//Retrieving Form Fields
	$courseId = $_POST["texCourseId111"];
	$course_name = $_POST["texCourse111"];
	
	//Creating dbObject 
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		
		
		$updateResult = $adminObj->updateInstituteCoursesOffered($courseId,$course_name,$con);
		
		if($updateResult)
		{
			$_SESSION['success'] = 'Course Updated Successfully';
			header('Location:courses_offered.php');
		}
		else
		{
			$_SESSION['failure'] = 'Oops! Something Went Wrong';
			header('Location:courses_offered.php');
		}
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

?>