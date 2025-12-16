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
	
	$userId = $_REQUEST["user_id"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	
	if($con)
	{
		$adminObj = new admin();
		$recordSet = $adminObj->getUserDetailsById($userId,$con);
		
		while($row = mysqli_fetch_array($recordSet))
		{
		    //print_r($row['full_name']); die;
			if($row['user_image'] != "")
			{
				echo "<img src = 'https://urcareer.co.in/api/uploads/user_images/$row[user_image]' width = '108px' height = '100px' style = 'display: block;margin-left: auto;margin-right: auto;' class = 'img-circle'/>";
			}
			
        	echo "<h4 style = 'background-color:#ffc107;height:30px;padding-left:5px;padding-top:5px;'>Personal Details</h4>";
			
			echo "<table width = '100%'>";
				echo "<tr>";
					echo "<td width = '40%'><b>Full Name</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[full_name]</td>";
				echo "</tr>";
			
				echo "<tr>";
					echo "<td width = '40%'><b>Gender</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[gender]</td>";
				echo "</tr>";
				echo "<tr>";
					echo "<td width = '40%'><b>Date Of Birth</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[dob]</td>";
				echo "</tr>";
				echo "<tr>";
					echo "<td width = '40%'><b>Email</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[email_id]</td>";
				echo "</tr>";
				echo "<tr>";
					echo "<td width = '40%'><b>Mobile</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[country_code] $row[phone_number]</td>";
				echo "</tr>";
				
				echo "<tr>";
					echo "<td width = '40%'><b>State</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[state]</td>";
				echo "</tr>";
				echo "<tr>";
					echo "<td width = '40%'><b>City</b></td>";
					echo "<td width = '5%'>:</td>";
					echo "<td width = '55%'>$row[city_name]</td>";
				echo "</tr>";
				
				
				
				
			echo "</table>";
			
		}
		
		
		
		
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}

?>