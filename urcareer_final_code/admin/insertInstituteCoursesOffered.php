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
	$sub_category_id = $_POST["texsub_category_id1"];
	$texCourse = $_POST["texCourse1"];
	
	//Creating dbObject 
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	if($con)
	{
		$adminObj = new admin();
		$check_institute_course = $adminObj->check_institute_course($sub_category_id,$texCourse,$con);
		if($check_institute_course)
		{
		    $_SESSION['failure'] = $texCourse.' already exist, Try another.';
			header('Location:courses_offered.php');
		} else {
		    
		    $insertResult = $adminObj->insertInstituteCoursesOffered($sub_category_id,$texCourse,$con);
		
    		if($insertResult)
    		{
    			$_SESSION['success'] = 'Course Added Successfully';
    			header('Location:courses_offered.php');
    		}
    		else
    		{
    			$_SESSION['failure'] = 'Oops! Something Went Wrong';
    			header('Location:courses_offered.php');
		    }
		    
		}
		
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

?>