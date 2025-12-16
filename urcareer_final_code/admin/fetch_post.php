<?php
session_start();

// Included Files
include("class/admin.php");
include("class/dbConnection.php");

// Retrieving Session Variable
if (isset($_SESSION["adminId"])) {
    $adminId = $_SESSION["adminId"];
} else {
    $_SESSION['message'] = "Unauthorized access prohibited";
    header('Location: index.php');
    exit(); // Stop execution after redirecting
}

// Retrieving Form Fields
$start_date = isset($_REQUEST['startdate']) ? $_REQUEST['startdate'] : '';
$end_date = isset($_REQUEST['enddate']) ? $_REQUEST['enddate'] : '';

$dbObject = new dbConnection();
$con = $dbObject->getConnection();

if ($con) {
    $counts = array();

    for ($i = 1; $i < 10; $i++) {
        $category_table = ''; // Initialize $category_table variable
        $time_filter = ''; // Initialize $time_filter variable

        switch ($i) {
            case 1: // Government Jobs
                $category_table = 'tb_government_jobs';
                break;
            case 2: // Private Jobs
                $category_table = 'tb_private_jobs';
                break;
            case 3: // Institution Jobs
                $category_table = 'tb_institute';
                break;
            case 4: // Books
                $category_table = 'tb_books_post';
                break;
            case 5: // Videos
                $category_table = 'tb_videos';
                break;
            case 6: // Current Affairs
                $category_table = 'tb_current_affairs';
                break;
            case 7: // Results
                $category_table = 'tb_results';
                break;
            case 8: // Questionnaire
                $category_table = 'tb_questionnaire';
                break;
            case 9: // Instant Jobs
                $category_table = 'tb_instant_jobs';
                break;
            default:
                // Handle default case
                break;
        }

        // Apply time filter if both start date and end date are provided
        if (!empty($start_date) && !empty($end_date)) {
            $time_filter = "AND $category_table.created_datetime 
                BETWEEN STR_TO_DATE('$start_date 00:00:00', '%Y-%m-%d %H:%i:%s') 
                AND STR_TO_DATE('$end_date 23:59:59', '%Y-%m-%d %H:%i:%s')";
        }

        $sql = "SELECT COUNT(*) AS count, tb_category.category_name  
                FROM $category_table 
                INNER JOIN tb_category ON $category_table.category_id = tb_category.category_id 
                WHERE $category_table.status = 1
                $time_filter
                GROUP BY tb_category.category_name";

       $result = mysqli_query($con, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
    
}
}
       

    // Return the counts for all categories
    echo json_encode($data);
} else {
    echo json_encode(array("error" => "Connection Error: Unable to connect to the database."));
}

mysqli_close($con); // Close connection after use
?>
