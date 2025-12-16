<?php
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());
mysqli_set_charset($con, "utf8mb4");
$request=$_REQUEST;

$start = isset($request['start']) ? $request['start'] : 0;  // Default to 0 if not set
$length = isset($request['length']) ? $request['length'] : 10;  // Default to 10 if not set
$draw = isset($request['draw']) ? $request['draw'] : 1;

$sorting = isset($request['sort_by']) ? $request['sort_by'] : '';


$col =array(
    0   =>  'results_id',
    1   =>  'exam_name',
    2   =>  'description',
    3   =>  'job_location',
    4   =>  'results_url',
    5  =>  'full_name', 
   
);  //create column like table in database  

if($sorting=="recent"){
    $sql="SELECT a.results_id,CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
       ) as created_datetime, a.exam_name, a.description, a.job_location, a.results_url, d.full_name, a.status, a.created_datetime,a.category_id
        FROM tb_results a 
        LEFT JOIN tb_user d ON a.user_id = d.user_id 
        ORDER BY a.created_datetime DESC";
}
elseif($sorting=="old"){
    $sql="SELECT a.results_id,CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
       ) as created_datetime, a.exam_name, a.description, a.job_location, a.results_url, d.full_name, a.status, a.created_datetime,a.category_id
        FROM tb_results a 
        LEFT JOIN tb_user d ON a.user_id = d.user_id 
        ORDER BY a.created_datetime ASC";
    
}
else{
$sql = "SELECT 
    a.results_id,
    CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
    ) AS created_datetime, 
    a.exam_name, 
    a.description, 
    a.job_location, 
    a.results_url, 
    d.full_name, 
    a.status, 
    a.created_datetime AS result_created_datetime,
    a.category_id,
    a.user_id,
    MAX(e.datetime) AS last_chat_datetime
FROM 
    tb_results a 
LEFT JOIN 
    tb_user d ON a.user_id = d.user_id 
LEFT JOIN 
    tb_chat e ON a.results_id = e.job_id AND e.category_id = 7
GROUP BY 
    a.results_id
ORDER BY 
    last_chat_datetime DESC;
";
}

        
    
    //  WHERE a.status != 0"; 

$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

//Search 
$sql ="select a.results_id,a.created_datetime,a.exam_name,a.description,a.job_location,a.results_url,d.full_name,a.status,a.created_datetime
from tb_results a 
LEFT JOIN tb_user d ON a.user_id = d.user_id  where 1=1 ";
if(!empty($request['search']['value'])){
    $sql.=" AND (a.results_id LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.exam_name LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.results_url LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.description LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.job_location LIKE '".$request['search']['value']."%' ";
    $sql.=" OR d.full_name LIKE '".$request['search']['value']."%') ";
}
//$query=mysqli_query($con,$sql);
//$totalData=mysqli_num_rows($query);

//Order
$sql .= "GROUP BY a.results_id ORDER BY a.created_datetime DESC LIMIT ".$start."  ,".$length ;
//print_r($sql); //die;
#$query=mysqli_query($con,$sql);
$totalData=mysqli_num_rows($query);

$data=array();
$id = 0;
while($row=mysqli_fetch_array($query)){
    	   $job_id = $row['results_id'];
	   $user_id=isset($row['user_id']) ? $row['user_id'] : 0;;

// Initialize $chatlist to 0
$chatlist = 0;

// Query to get unread chat count
$chatsql2 = "
    SELECT COUNT(job_id) as count
    FROM tb_chat
    JOIN tb_user ON tb_user.user_id = tb_chat.sender_id
    WHERE job_id = $job_id AND category_id = 7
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
  AND category_id = 7 AND receiver_id!=$user_id
  AND is_read = '0'";

$totalChatResult = mysqli_query($con, $totalChatSql);

if ($totalChatResult) {
    $rowChat4 = mysqli_fetch_assoc($totalChatResult);
    if ($rowChat4) {
        $unread = $rowChat4['total'];
    }
}

	$id = $id+1;
    $subdata=array();
    $subdata[]= $id;//$row[0]; //id
    $subdata[]=$row[1]; 
    $subdata[]=$row[2]; 
    // $subdata[]=$row[3];
    $subdata[]=$row[4]; 
    // $subdata[]=$row[5];
    $subdata[]=$row[6];
$subdata[] = "<a title='chat' class='chat btn btn-primary btn-xs' style='background-color: #17d8e8; border-color: #00adbb;' href='#' data-post_id='" . $row['results_id'] . "' data-category_id='" . $row['category_id'] . "' data-toggle='modal' data-target='#chat_model' role='button'>{$unread}/{$chatlist}</a>";

    

    if($row[7] == 0)
	{
		$subdata[]= "<label class = 'label label-warning'>Pending</label>";
	}else if($row[7] == 1)
	{
		$subdata[]= "<label class = 'label label-success'>Approved</label>";
	}else if($row[7] == 2)
	{
		$subdata[]= "<label class = 'label label-danger'>Rejected</label>";
	}
	/////
	
	if($row[7] == 0)
	{
	$subdata[] = "<a class = 'btn btn-default' title = 'Approve' href = 'approveRejectResults.php?postId=$row[0]&status=1'><i class = 'fa fa-thumbs-up' style = 'color:green;'></i></a>  
	               <a class = 'btn btn-default' title = 'Reject' href = 'approveRejectResults.php?postId=$row[0]&status=2'><i class = 'fa fa-thumbs-down' style = 'color:red;'></i></a>";
	}else if($row[7] == 1)
	{
		$subdata[] = " <a class = 'btn btn-default' title = 'Reject' href = 'approveRejectResults.php?postId=$row[0]&status=2'><i class = 'fa fa-thumbs-down' style = 'color:red;'></i></a>";
	}else if($row[7] == 2)
	{
	$subdata[] = "<a class = 'btn btn-default' title = 'Active' href = 'approveRejectResults.php?postId=$row[0]&status=1'><i class = 'fa fa-thumbs-up' style = 'color:green;'></i></a>";
	//                	            <a class='btn btn-default' title='Delete' href='deleteResults.php?postId={$row['results_id']}'><i class='fa fa-trash' style='color:red;'></i></a>

	}
	      $subdata[]="<a class = 'open-dialog btn btn-primary btn-xl' href = '#' data-id = '$row[0]' data-toggle = 'modal' data-target = '#myModal' role = 'button'><i class='fa fa-eye'></i></a>";

	
    $data[]=$subdata;
}

$json_data=array(
    "draw"              =>  intval($draw),
    "recordsTotal"      =>  intval($totalData),
    "recordsFiltered"   =>  intval($totalFilter),
    "data"              =>  $data
);

echo json_encode($json_data);

?>
