<?php 
	

	//Included Files
	
	include("class/admin.php");	
	include("class/dbConnection.php");

	
	//Retrieving Form Field
	$category_id = $_REQUEST["category_id"];
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	
	if($con)
	{
		$adminObj = new admin();
		
		$recordSet1 = $adminObj->getSubCategoryByCategory($category_id,$con);
		
		echo "<option value = ''>Select Sub-Category</option>";
		while($row1 = mysqli_fetch_array($recordSet1))
		{
			$sub_category_id = $row1["sub_category_id"];
			$sub_category_name = $row1["sub_category_name"];
			
			echo "<option value = '$sub_category_id'>$sub_category_name</option>";
			
		}
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
	
?>