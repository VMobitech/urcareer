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
    header('Location:index.php');
    exit(); // Stop execution after redirecting
}

// Retrieving Form Fields
$start_date = isset($_REQUEST['startdate']) ? $_REQUEST['startdate'] : '';
$end_date = isset($_REQUEST['enddate']) ? $_REQUEST['enddate'] : '';

$dbObject = new dbConnection();
$con = $dbObject->getConnection();

if ($con) {
    $time_filter = '';
    if (!empty($start_date) && !empty($end_date)) {
        $time_filter = "AND tb_user.created_datetime 
            BETWEEN STR_TO_DATE('$start_date 00:00:00', '%Y-%m-%d %H:%i:%s') 
            AND STR_TO_DATE('$end_date 23:59:59', '%Y-%m-%d %H:%i:%s')";
    }
    $query = "
        SELECT
            CASE
                WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) BETWEEN 0 AND 18 THEN '0-18'
                WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) BETWEEN 19 AND 25 THEN '19-25'
                WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) BETWEEN 26 AND 35 THEN '26-35'
                WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) BETWEEN 36 AND 45 THEN '36-45'
                WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) BETWEEN 46 AND 60 THEN '46-60'
                WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) > 60 THEN '60 and above'
                ELSE 'Invalid DOB'
            END AS age_category,
            gender,
            COUNT(*) AS user_count
        FROM
            tb_user
        WHERE
             dob IS NOT NULL
            $time_filter
        GROUP BY
            age_category,
            gender";

    $result = mysqli_query($con, $query);

    // Initialize an array to store the chart data
    $chartData = array(
        'labels' => array('0-18', '19-25', '26-35', '36-45', '46-60', '60 and above', 'Invalid DOB'),
        'datasets' => array(
            array('label' => 'Male', 'backgroundColor' => '#64B5F6', 'data' => array_fill(0, 7, 0)),
            array('label' => 'Female', 'backgroundColor' => '#FF4081', 'data' => array_fill(0, 7, 0)),
            array('label' => 'Other', 'backgroundColor' => ' #757575', 'data' => array_fill(0, 7, 0))
        )
    );

    // Populate chart data dynamically
    while ($row = mysqli_fetch_assoc($result)) {
        $age_category_index = array_search($row['age_category'], $chartData['labels']);
        if ($age_category_index !== false) {
            switch ($row['gender']) {
                case 'Male':
                    $chartData['datasets'][0]['data'][$age_category_index] = $row['user_count'];
                    break;
                case 'Female':
                    $chartData['datasets'][1]['data'][$age_category_index] = $row['user_count'];
                    break;
                case 'Other':
                    $chartData['datasets'][2]['data'][$age_category_index] = $row['user_count'];
                    break;
            }
        }
    }

    // Return data as JSON
    echo json_encode($chartData);

} else {
    echo "Connection Error: Unable to connect to the database.";
}

mysqli_close($con); // Close connection after use
?>
