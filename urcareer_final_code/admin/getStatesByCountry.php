<?php 
	

	//Included Files
	
	include("class/admin.php");	
	include("class/dbConnection.php");

	
	//Retrieving Form Field
	$countryId = $_REQUEST["country_id"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	
	if($con)
	{
		$adminObj = new admin();
		
		$recordSet1 = $adminObj->getStatesByCountry($countryId,$con);
		echo "<option value = ''>Select State</option>";
		while($row1 = mysqli_fetch_array($recordSet1))
		{
			$stateId = $row1["state_id"];
			$state = $row1["state"];
			
			echo "<option value = '$stateId'>$state</option>";
			
		}
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
	
?>