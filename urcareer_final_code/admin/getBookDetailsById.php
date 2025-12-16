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
	
	$postId = $_REQUEST["post_id"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	
	if($con)
	{
		$adminObj = new admin();
		$recordSet = $adminObj->getBookDetailsById($postId,$con);
		$imagesSet = $adminObj->getBookImageDetailsById($postId,$con);
		
		echo "<div style='display: inline-flex;'>"; // Start div for images
		
		while ($row = mysqli_fetch_array($imagesSet)) {
		    echo "<img src='https://urcareer.co.in/api/uploads/book_images/{$row['image_name']}' width='108px' height='100px' style='display: block; margin-right: 10px;' class='img-square'/>";
		}
		
		echo "</div>"; // End div for images
		
		while($row = mysqli_fetch_array($recordSet))
		{
			echo "<div>";
		
			if($row['job_status'] == 0)
			{
				echo "<p class='pull-right' style='margin-top:-110px;'><b>Current Status : </b><label class='label label-warning'>Pending</label></p>";
				
			}
			elseif($row['job_status'] == 1)
			{
				echo "<p class='pull-right' style='margin-top:-110px;'><b>Current Status : </b><label class='label label-success'>Approved</label></p>";
				
			}
			elseif($row['job_status'] == 2)
			{
				echo "<p class='pull-right' style='margin-top:-110px;'><b>Current Status : </b><label class='label label-danger'>Rejected</label></p>";
				
			}
			
			echo "<h4 style='background-color:#00AEBB;height:30px;padding-left:5px;padding-top:5px;'>Book Details</h4>";
			
			echo "<table width='100%'>";
			    echo "<tr>";
					echo "<td width='40%'><b>Category</b></td>";
					echo "<td width='5%'>:</td>";
					echo "<td width='55%'>$row[category_name]</td>";
				echo "</tr>";	
				
				echo "<tr>";
					echo "<td width='40%'><b>Book Title</b></td>";
					echo "<td width='5%'>:</td>";
					echo "<td width='55%'>$row[book_title]</td>";
				echo "</tr>";
								echo "<tr>";
					echo "<td width='40%'><b>Description</b></td>";
					echo "<td width='5%'>:</td>";
					echo "<td width='55%'>$row[description]</td>";
				echo "</tr>";
				echo "<tr>";
					echo "<td width='40%'><b>Book Price</b></td>";
					echo "<td width='5%'>:</td>";
					echo "<td width='55%'>$row[book_price]</td>";
				echo "</tr>";

				
		
			 //   echo "<tr>";
				// 	echo "<td colspan='3'><b style='background-color:#ffc107;'>Description</b></td>";
				// echo "</tr>";
				
				// echo "<tr>";
				// 	echo "<td colspan='3'>$row[description]</td>";
				// echo "</tr>";
				
				echo "<tr>";
					echo "<td width='40%'><b>Location</b></td>";
					echo "<td width='5%'>:</td>";
					echo "<td width='55%'>$row[location]</td>";
				echo "</tr>";
				
			echo "</table>";
			
			echo "<h4 style='background-color:#00AEBB;height:30px;padding-left:5px;padding-top:5px;'>User Info</h4>";
			
			echo "<table width='100%'>";
				echo "<tr>";
					echo "<td width='40%'><b>Full Name</b></td>";
					echo "<td width='5%'>:</td>";
					echo "<td width='55%'>$row[full_name]</td>";
				echo "</tr>";
				
				echo "<tr>";
					echo "<td width='40%'><b>Email Id</b></td>";
					echo "<td width='5%'>:</td>";
					echo "<td width='55%'>$row[email_id]</td>";
				echo "</tr>";
				
				echo "<tr>";
					echo "<td width='40%'><b>Phone Number</b></td>";
					echo "<td width='5%'>:</td>";
					echo "<td width='55%'>$row[phone_number]</td>";
				echo "</tr>";
				
			echo "</table>";
			
			echo "</div>";
		}
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
?>
