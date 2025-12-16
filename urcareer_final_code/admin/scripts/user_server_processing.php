<?php
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer') or die("connection failed" . mysqli_errno());
mysqli_set_charset($con, "utf8mb4");
$request = $_REQUEST;
// print_r($request);
$col = array(
    0   => 'user_id',
    1   => 'full_name',
    2   => 'email_id',
    3   => 'state',
    4   => 'city_name',
    5   => 'status',
);

// Retrieve start and end dates from the AJAX request
$startDate = isset($request['startDate']) ? $request['startDate'] : '';
$endDate = isset($request['endDate']) ? $request['endDate'] : '';
$draw = isset($request['draw']) ? $request['draw'] : 1;


$time_filter = ''; // Initialize $time_filter variable

if (!empty($startDate) && !empty($endDate)) {
    $time_filter = "a.created_datetime BETWEEN STR_TO_DATE('$startDate 00:00:00', '%Y-%m-%d %H:%i:%s') AND STR_TO_DATE('$endDate 23:59:59', '%Y-%m-%d %H:%i:%s')";
}

// Initial query
$sql = "SELECT a.user_id, CONCAT(
        DATE_FORMAT(a.created_datetime, '%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime, '%p'))
      ) as created_datetime, a.full_name, CONCAT(a.country_code, ' ', a.phone_number) AS phoneNumber, a.email_id, d.state, e.city_name, a.status, a.created_datetime 
FROM tb_user a 
LEFT JOIN tb_state_list d ON a.state_id = d.state_id 
LEFT JOIN tb_city_list e ON a.city_id = e.city_id ";

if (!empty($time_filter)) {
    $sql .= "WHERE $time_filter ";
}

$sql .= "GROUP BY a.user_id ORDER BY a.created_datetime DESC";

// Print the final query
// echo $sql;

// Execute the query
$query = mysqli_query($con, $sql);

// Get the number of rows
$totalData = mysqli_num_rows($query);
$totalFilter = $totalData;

if (!empty($startDate) && !empty($endDate)) {
    $time_filter = "a.created_datetime BETWEEN STR_TO_DATE('$startDate 00:00:00', '%Y-%m-%d %H:%i:%s') AND STR_TO_DATE('$endDate 23:59:59', '%Y-%m-%d %H:%i:%s')";
}

// Initial query
$sql = "SELECT a.user_id, CONCAT(
        DATE_FORMAT(a.created_datetime, '%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime, '%p'))
      ) as created_datetime, a.full_name, CONCAT(a.country_code, ' ', a.phone_number) AS phoneNumber,a.device_type, a.email_id, d.state, e.city_name, a.status, a.created_datetime 
FROM tb_user a 
LEFT JOIN tb_state_list d ON a.state_id = d.state_id 
LEFT JOIN tb_city_list e ON a.city_id = e.city_id ";

if (!empty($time_filter)) {
    $sql .= "WHERE $time_filter ";
}

$sql .= "GROUP BY a.user_id ORDER BY a.created_datetime DESC";

// Print the final query
// echo $sql;

// Execute the query
$query = mysqli_query($con, $sql);

// Get the number of rows
$totalData = mysqli_num_rows($query);

$data = array();
$i = 1;
while ($row = mysqli_fetch_array($query)) {
    $subdata = array();
    $subdata[] = $i++; // $row[0]; //id
    $subdata[] = $row[1];
    $subdata[] = $row['full_name'];
    $subdata[] = $row['phoneNumber'];
    $subdata[] = $row['device_type'];
    $subdata[] = $row['state'];
    $subdata[] = $row['city_name'];
    
    if ($row['status'] == 1) {
        $subdata[] = "<label class='label label-success'>Active</label>";
    } else {
        $subdata[] = "<label class='label label-danger'>Inactive</label>";
    }

    if ($row['status'] == 1) {
        $subdata[] = "<a class='open-dialog btn btn-primary btn-xs' href='#' data-id='$row[0]' data-toggle='modal' data-target='#myModal' role='button'><i class='fa fa-eye'></i></a>
                      <a class='btn btn-default' title='De-Active' href='deactiveuser.php?user_id=$row[0]'><i class='fa fa-thumbs-down' style='color:red;'></i></a>";
    } else {
        $subdata[] = "<a class='open-dialog btn btn-primary btn-xs' href='#' data-id='$row[0]' data-toggle='modal' data-target='#myModal' role='button'><i class='fa fa-eye'></i></a> 
                      <a class='btn btn-default' title='Active' href='activeuser.php?user_id=$row[0]'><i class='fa fa-thumbs-up' style='color:green;'></i></a>
                      <a class='btn btn-default' title='Delete' href='deleteUser.php?userId={$row[0]}'><i class='fa fa-trash' style='color:red;'></i></a>";
    }
    
    $data[] = $subdata;
}

$json_data = array(
    "draw"              => intval($draw),
    "recordsTotal"      => intval($totalData),
    "recordsFiltered"   => intval($totalFilter),
    "data"              => $data
);

echo json_encode($json_data);
?>
