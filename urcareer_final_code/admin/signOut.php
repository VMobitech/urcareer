<?php
	session_start();
	
	//Retrieving Session Variable
	
	if(isset($_SESSION["adminId"]))
	{
		$adminId = $_SESSION["adminId"];
			
		unset($_SESSION["adminId"]);
		session_destroy();
		header('Location:index.php?message=Signed%20Out%20Successfully');
			
		
	}
	else
	{
		header('Location:index.php?message=Unauthorized%20Access%20Prohibited');
	}
?>