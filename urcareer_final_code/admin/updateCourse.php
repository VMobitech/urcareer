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
//	print_r($_POST);
	 
    
	$dbObject = new dbConnection();
	$con = $dbObject->getConnection();
	//Retrieving Form Fields
	$title = $_POST["title"];
	$course_type = $_POST["course_type"];
	$trainer = $_POST["trainer"];
	$trainer_bg = $_POST["trainer_bg"];
	$course_name = $_POST["course_name"];
	$outcomes = $_POST["outcomes"];
	$price = $_POST["price"];
	$tags = $_POST["tags-1"];
	$course_skills = $_POST["course_skills"];
	$short_description = $_POST['short_description'];
	$long_description = $_POST['long_description'];
	$course_id = $_POST['course_id'];

	$post_file = $_FILES["post"]["name"];
	
    if($post_file != '')
    { 
        $file = rand(1000,100000)."-".$_FILES['post']['name'];
        $file_loc = $_FILES['post']['tmp_name'];
         $file_type = $_FILES['post']['type'];
         $folder="../courses/";
         
         /* make file name in lower case */
         $new_file_name = strtolower($file);
         /* make file name in lower case */
         
         $final_file=str_replace(' ','-',$new_file_name);
         move_uploaded_file($file_loc,$folder.$final_file);
         $post = 'courses/'.$final_file;
    }
	
	$countfiles = count($_FILES['course_files']['name']);
    $fileNamesArray = array();
    $referenceId = time();	 // Looping all files
		 for($i=0;$i<$countfiles;$i++)
		 {
			$file_path = basename($_FILES['course_files']['name'][$i]);
			$extension = end(explode(".", $file_path));
		   $filename = $referenceId."-".$i.".".$extension;
		   array_push($fileNamesArray,$filename);
		   //Upload file
		   move_uploaded_file($_FILES['course_files']['tmp_name'][$i],'../courses/course_files/'.$filename);
		 }
		 
		 $fileNames = implode(",",$fileNamesArray);
	
	if($con)
	{
	    if($post_file != '')
		$insertResult = "update `plans` set `title`='".$title."', `course_type`='".$course_type."', `trainer`='".$trainer."', `trainer_background`='".$trainer_bg."', `course_name`='".$course_name."', `post`='".$post."', `outcomes`='".$outcomes."', `price`=$price, `tags`='".$tags."', `course_skills`='".$course_skills."', `short_description`'".$short_description."', `long_description`='".$long_description."', `updated_time`=now() where plan_id=$course_id"; 
		else
		$insertResult = "update `plans` set `title`='".$title."', `course_type`='".$course_type."', `trainer`='".$trainer."', `trainer_background`='".$trainer_bg."', `course_name`='".$course_name."', `outcomes`='".$outcomes."', `price`=$price, `tags`='".$tags."', `course_skills`='".$course_skills."', `short_description`'".$short_description."', `long_description`='".$long_description."', `updated_time`=now() where plan_id=$course_id";
		$rowsAffected = mysqli_query($con,$insertResult);
        if($rowsAffected > 0)
        {
            $last_id = mysqli_insert_id($con);
            $customize_message = $_POST['customize_message'];
            if($fileNames != '')
            {
                $sql = "Update `course_files`set `files`='".$fileNames."' where plan_id=$course_id";
                $rows = mysqli_query($con,$sql);
            }
            if($rows > 0)
            {
                $_SESSION['success'] = 'Course Updated Successfully';
			    header('Location:courses.php');
            }
        }
        else
        {
            $_SESSION['failure'] = 'Oops! Something Went Wrong';
			header('Location:addCourse.php');
        }
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

?>