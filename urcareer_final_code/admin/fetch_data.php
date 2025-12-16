<?php
	session_start();
	
	//Included Files
	include("class/admin.php");	
	include("class/dbConnection.php");

	//Retrieving Session Variable
	if(isset($_SESSION["adminId"])) {	
		$adminId = $_SESSION["adminId"];			
	} else {
		$_SESSION['message'] = "Unauthorized access prohibited";
		header('Location:index.php');
		exit(); // Stop execution after redirecting
	}

	//Retrieving Form Fields
	$start_date = isset($_REQUEST['startdate']) ? $_REQUEST['startdate'] : '';
	$end_date = isset($_REQUEST['enddate']) ? $_REQUEST['enddate'] : '';
	

	
	$dbObject = new dbConnection();
	$con = $dbObject->getConnection();

	if($con) {
        $time_filter = '';
        if (!empty($start_date) && !empty($end_date)) {
            // If start date and end date are provided, include data within the date range
            $time_filter = "AND u.created_datetime BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'";
        }
    
		$sql = "SELECT s.state, COUNT(u.user_id) AS user_count
				FROM tb_user u
				JOIN tb_state_list s ON u.state_id = s.state_id
				WHERE 1 $time_filter
				GROUP BY s.state
				ORDER BY s.state";

		$result = mysqli_query($con, $sql);
		$data = array();
		
		if ($result) {
			while ($row = mysqli_fetch_assoc($result)) {
				$data[] = $row;
			}
			// Convert data to JSON
			echo json_encode($data);
		} else {
			echo "Query Error: " . mysqli_error($con);
		}
		mysqli_close($con); // Close connection after use
	} else {
		echo "Connection Error: Unable to connect to the database.";
	}
?>
