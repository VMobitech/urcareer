<?php 
	session_start();
// 	mysqli_set_charset($con, "utf8mb4");  commented by nagender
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
	
	$postId = $_REQUEST["post_id"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	
	if($con)
	{
		$adminObj = new admin();
		$recordSet = $adminObj->getGovernmentDetailsById($postId,$con);
		while($row = mysqli_fetch_array($recordSet))
		{
		
			if($row['job_status'] == 0)
			{
				echo "<p class = 'pull-right'><b>Current Status : </b><label class = 'label label-warning'>Pending</label></p>";
				
			}
			elseif($row['job_status'] == 1)
			{
				echo "<p class = 'pull-right'><b>Current Status : </b><label class = 'label label-success'>Approved</label></p>";
				
			}
			elseif($row['job_status'] == 2)
			{
				echo "<p class = 'pull-right'><b>Current Status : </b><label class = 'label label-danger'>Rejected</label></p>";
				
			}
			if($row['display_image'] != "")
			{
				echo "<img src = 'https://urcareer.co.in/api/uploads/government_jobs/$row[display_image]' width = '108px' height = '100px' style = 'display: block;margin-left: auto;margin-right: auto;' class = 'img-circle'/>";
			}
			
			echo "<h4 style = 'background-color:#00AEBB;height:30px;padding-left:5px;padding-top:5px;'>Government Job Details</h4>";
			
			echo "<table width = '100%'>";
			    echo "<tr>";
					echo "<td width = '40%'><b>Category</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[category_name]</td>";
				echo "</tr>";	
				
				echo "<tr>";
					echo "<td width = '40%'><b>Sub Category</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[sub_category_name]</td>";
				echo "</tr>";
				
				echo "<tr>";
					echo "<td width = '40%'><b>Job Title</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[job_title]</td>";
				echo "</tr>";
				
				echo "<tr>";
					echo "<td width = '40%'><b>Job Description</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[job_description]</td>";
				echo "</tr>";
				
		
			 //   echo "<tr>";
				// 	echo "<td colspan = '3'><b style = 'background-color:#ffc107;'>JOb Description</b></td>";
				// echo "</tr>";
				
				// echo "<tr>";
				// 	echo "<td colspan = '3'>$row[job_description]</td>";
				// echo "</tr>";
				
				
				// echo "<tr>";
				// 	echo "<td width = '40%'><b>No of Vacancies</b></td>";
				// 	echo "<td width = '5%'>:</td>";
				// 	echo "<td width = '55%'>$row[no_of_vacancies]</td>";
				// echo "</tr>";
				
				
				echo "<tr>";
					echo "<td width = '40%'><b>URL</b></td>";
					echo "<td width = '5%'>:</td>";
                    echo "<td width='55%'><a href='$row[job_url]' target='_blank'>$row[job_url]</a></td>";
				echo "</tr>";
				
				
				
				
			
				
				
				
			echo "</table>";
			
			echo "<h4 style = 'background-color:#00AEBB;height:30px;padding-left:5px;padding-top:5px;'>User Info</h4>";
			
			echo "<table width = '100%'>";
				
			
				
				echo "<tr>";
					echo "<td width = '40%'><b>Full Name</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[full_name]</td>";
				echo "</tr>";
				
				echo "<tr>";
					echo "<td width = '40%'><b>Email Id</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[email_id]</td>";
				echo "</tr>";
				
				echo "<tr>";
					echo "<td width = '40%'><b>Phone Number</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[phone_number]</td>";
				echo "</tr>";
				
			echo "</table>";
			
		
			
			
		}
		
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

?>