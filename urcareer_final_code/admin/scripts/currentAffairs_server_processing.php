<?php
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer') or die("connection failed: " . mysqli_connect_errno());
mysqli_set_charset($con, "utf8mb4");
$request = $_REQUEST;
$start = isset($request['start']) ? $request['start'] : 0;  // Default to 0 if not set
$length = isset($request['length']) ? $request['length'] : 10;  // Default to 10 if not set
$draw = isset($request['draw']) ? $request['draw'] : 1;

$sorting = isset($request['sort_by']) ? $request['sort_by'] : '';


$col = array(
    0   =>  'current_affairs_id',
    1   =>  'user_id',
    2   =>  'title',
    3   =>  'description',
    4   =>  'job_location',
    5   =>  'display_image',
    6   =>  'category_id',
    7   =>  'sub_category_id',
    8   =>  'created_datetime',
    9   =>  'status',
);
if($sorting=="recent"){
    $sql="SELECT a.current_affairs_id,CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
       ) as created_datetime,a.title, a.description, a.job_location, a.display_image, c.sub_category_name, d.full_name, a.status,a.category_id
        FROM tb_current_affairs a 
        INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
        LEFT JOIN tb_user d ON a.user_id = d.user_id
        ORDER BY a.created_datetime DESC";
}
elseif($sorting=="old"){
    $sql="SELECT a.current_affairs_id,CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
       ) as created_datetime,a.title, a.description, a.job_location, a.display_image, c.sub_category_name, d.full_name, a.status,a.category_id
        FROM tb_current_affairs a 
        INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
        LEFT JOIN tb_user d ON a.user_id = d.user_id
        ORDER BY a.created_datetime ASC";
}
else{
    

$sql = "SELECT 
    a.current_affairs_id,
    CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
    ) AS created_datetime,
    a.title, 
    a.description, 
    a.job_location, 
    a.display_image, 
    c.sub_category_name, 
    d.full_name, 
    a.status,
    a.category_id,
    a.user_id,
    MAX(e.datetime) AS last_chat_datetime
FROM 
    tb_current_affairs a 
INNER JOIN 
    tb_sub_category c ON a.sub_category_id = c.sub_category_id 
LEFT JOIN 
    tb_user d ON a.user_id = d.user_id
LEFT JOIN 
    tb_chat e ON a.current_affairs_id = e.job_id AND e.category_id = 6
GROUP BY 
    a.current_affairs_id
ORDER BY 
    last_chat_datetime DESC;

    
";
}

$query = mysqli_query($con, $sql);

$data = array();
$id = 0;
while ($row = mysqli_fetch_array($query)) {
    	   $job_id = $row['current_affairs_id'];
	   $user_id=isset($row['user_id']) ? $row['user_id'] : 0;

// Initialize $chatlist to 0
$chatlist = 0;

// Query to get unread chat count
$chatsql2 = "
    SELECT COUNT(job_id) as count
    FROM tb_chat
    JOIN tb_user ON tb_user.user_id = tb_chat.sender_id
    WHERE job_id = $job_id AND category_id = 6
    GROUP BY job_id;
";

$chatResult2 = mysqli_query($con, $chatsql2);

if ($chatResult2) {
    $rowChat2 = mysqli_fetch_assoc($chatResult2);
    if ($rowChat2) {
        $chatlist = $rowChat2['count'];
    }
}

$unread = 0;

// Query to get total unread chat count
$totalChatSql = "
    SELECT COUNT(*) AS total
FROM tb_chat_responses
WHERE job_id = $job_id
  AND category_id = 6 AND receiver_id!=$user_id
  AND is_read = '0'";

$totalChatResult = mysqli_query($con, $totalChatSql);

if ($totalChatResult) {
    $rowChat4 = mysqli_fetch_assoc($totalChatResult);
    if ($rowChat4) {
        $unread = $rowChat4['total'];
    }
}

    
    $id++;
    $subdata = array();
    $subdata[] = $id;
    $subdata[] = $row['created_datetime'];
    
    $subdata[] = $row['title'];
    // $subdata[] = $row['description'];
    $subdata[] = $row['job_location'];

    if (!empty($row['display_image'])) {
        $subdata[] = "<img src='https://urcareer.co.in/api/uploads/current_affairs/{$row['display_image']}' width='100px' height='70px' alt='No Logo'/>";
    } else {
        $subdata[] = $row['display_image'];
    }

    $subdata[] = $row['sub_category_name'];
    $subdata[] = $row['full_name'];
$subdata[] = "<a title='chat' class='chat btn btn-primary btn-xs' style='background-color: #17d8e8; border-color: #00adbb;' href='#' data-post_id='" . $row['current_affairs_id'] . "' data-category_id='" . $row['category_id'] . "' data-toggle='modal' data-target='#chat_model' role='button'>{$unread}/{$chatlist}</a>";


    if ($row['status'] == 0) {
        $subdata[] = "<label class='label label-warning'>Pending</label>";
    } else if ($row['status'] == 1) {
        $subdata[] = "<label class='label label-success'>Approved</label>";
    } else if ($row['status'] == 2) {
        $subdata[] = "<label class='label label-danger'>Rejected</label>";
    }

    if ($row['status'] == 0) {
        $subdata[] = "<a class='btn btn-default' title='Approve' href='approveRejectCurrentAffairs.php?postId={$row['current_affairs_id']}&status=1'><i class='fa fa-thumbs-up' style='color:green;'></i></a>  
                   <a class='btn btn-default' title='Reject' href='approveRejectCurrentAffairs.php?postId={$row['current_affairs_id']}&status=2'><i class='fa fa-thumbs-down' style='color:red;'></i></a>";
    } else if ($row['status'] == 1) {
        $subdata[] = "<a class='btn btn-default' title='Reject' href='approveRejectCurrentAffairs.php?postId={$row['current_affairs_id']}&status=2'><i class='fa fa-thumbs-down' style='color:red;'></i></a>";
    } else if ($row['status'] == 2) {
        $subdata[] = "<a class='btn btn-default' title='Active' href='approveRejectCurrentAffairs.php?postId={$row['current_affairs_id']}&status=1'><i class='fa fa-thumbs-up' style='color:green;'></i></a>  ";

    }
    //                           <a class='btn btn-default' title='Delete' href='deleteCA.php?postId={$row['current_affairs_id']}'><i class='fa fa-trash' style='color:red;'></i></a>
          $subdata[]="<a class = 'open-dialog btn btn-primary btn-xl' href = '#' data-id = '$row[0]' data-toggle = 'modal' data-target = '#myModal' role = 'button'><i class='fa fa-eye'></i></a>";


    $data[] = $subdata;
}

$totalDataSql = "SELECT COUNT(*) as total FROM tb_current_affairs";
$totalDataResult = mysqli_query($con, $totalDataSql);
$totalDataRow = mysqli_fetch_assoc($totalDataResult);
$totalData = $totalDataRow['total'];

$totalFilterSql = $sql;  // Use the same query you are using for fetching data with sorting applied
$totalFilterResult = mysqli_query($con, $totalFilterSql);
$totalFilter = mysqli_num_rows($totalFilterResult);

// Encode the $data array into JSON format
$json_data = array(
    "draw"            => intval($draw),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFilter),
    "data"            => $data
);

echo json_encode($json_data);
