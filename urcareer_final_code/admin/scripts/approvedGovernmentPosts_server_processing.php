


<?php

$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());
    mysqli_set_charset($con, "utf8mb4");

$request=$_REQUEST;
$sorting = isset($request['sort_by']) ? $request['sort_by'] : '';
// print_r($sorting);

$start = isset($request['start']) ? $request['start'] : 0;  // Default to 0 if not set
$length = isset($request['length']) ? $request['length'] : 10;  // Default to 10 if not set
$draw = isset($request['draw']) ? $request['draw'] : 1;


$col =array(
    0   =>  'govt_job_id',
    1   =>  'job_title',
    2   =>  'job_description',
    3   =>  'job_url',
    4   =>  'display_image',
    5   =>  'sub_category_name',
    6   =>  'job_status',
);  //create column like table in database
if($sorting=="recent"){
    $sql="select a.govt_job_id,CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
      ) as created_datetime,a.job_title,a.job_description,a.job_url,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime,a.category_id
from tb_government_jobs a 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
 GROUP BY a.govt_job_id ORDER BY a.created_datetime DESC";
}
elseif($sorting=='old'){
    $sql="select a.govt_job_id,CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
      ) as created_datetime,a.job_title,a.job_description,a.job_url,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime,a.category_id
from tb_government_jobs a 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
 GROUP BY a.govt_job_id ORDER BY a.created_datetime ASC";
}
else{
    $sql = "SELECT 
    a.govt_job_id,
    CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
    ) AS created_datetime,
    a.job_title,
    a.job_description,
    a.job_url,
    a.display_image,
    c.sub_category_name,
    a.status AS job_status,
    MAX(e.datetime) AS last_chat_datetime,
    a.created_datetime AS job_created_datetime,
    a.category_id,
    a.user_id
FROM 
    tb_government_jobs a 
INNER JOIN 
    tb_sub_category c ON a.sub_category_id = c.sub_category_id 
LEFT JOIN 
    tb_user d ON a.user_id = d.user_id
LEFT JOIN 
    tb_chat e ON a.govt_job_id = e.job_id AND e.category_id = 1
GROUP BY 
    a.govt_job_id
ORDER BY 
    last_chat_datetime DESC;

";
    
}


 

$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

//Search

if($sorting=="recent"){
    $sql="select a.govt_job_id,CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
      ) as created_datetime,a.job_title,a.job_description,a.job_url,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime,a.category_id
from tb_government_jobs a 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
 GROUP BY a.govt_job_id ORDER BY a.created_datetime DESC";
}
elseif($sorting=='old'){
    $sql="select a.govt_job_id,CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
      ) as created_datetime,a.job_title,a.job_description,a.job_url,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime,a.category_id
from tb_government_jobs a 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
 GROUP BY a.govt_job_id ORDER BY a.created_datetime ASC";
}
else{
    $sql = "SELECT 
    a.govt_job_id,
    CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
    ) AS created_datetime,
    a.job_title,
    a.job_description,
    a.job_url,
    a.display_image,
    c.sub_category_name,
    a.status AS job_status,
    MAX(e.datetime) AS last_chat_datetime,
    a.created_datetime AS job_created_datetime,
    a.category_id,
    a.user_id
FROM 
    tb_government_jobs a 
INNER JOIN 
    tb_sub_category c ON a.sub_category_id = c.sub_category_id 
LEFT JOIN 
    tb_user d ON a.user_id = d.user_id
LEFT JOIN 
    tb_chat e ON a.govt_job_id = e.job_id AND e.category_id = 1
GROUP BY 
    a.govt_job_id
ORDER BY 
    last_chat_datetime DESC;

";
    
}
if(!empty($request['search']['value'])){
    $sql.=" AND (a.govt_job_id LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.job_title LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.job_description LIKE '".$request['search']['value']."%' )";
    $sql.=" OR a.job_url LIKE '".$request['search']['value']."%' )";
    $sql.=" OR c.sub_category_name LIKE '".$request['search']['value']."%' ";
    
}



//Order
//$sql.=" ORDER BY ".$col[$request['order'][0]['column']]."   ".$request['order'][0]['dir']."  LIMIT ".$request['start']."  ,".$request['length']."  ";
// $sql .= "GROUP BY a.govt_job_id ORDER BY a.created_datetime DESC LIMIT ".$request['start']."  ,".$request['length'] ;
$sql .= "GROUP BY a.govt_job_id ORDER BY a.created_datetime DESC LIMIT $start, $length";

//$query=mysqli_query($con,$sql);
$totalData=mysqli_num_rows($query); 

$data=array();
$id = 0;
while($row=mysqli_fetch_array($query)){
	$id = $id+1;
	   $job_id = $row['govt_job_id'];
	   $user_id=isset($row['user_id']) ? $row['user_id'] : 0;

// Initialize $chatlist to 0
$chatlist = 0;

// Query to get unread chat count
$chatsql2 = "
    SELECT COUNT(job_id) as count
    FROM tb_chat
    JOIN tb_user ON tb_user.user_id = tb_chat.sender_id
    WHERE job_id = $job_id AND category_id = 1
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
  AND category_id = 1 AND receiver_id!=$user_id
  AND is_read = '0'";

$totalChatResult = mysqli_query($con, $totalChatSql);

if ($totalChatResult) {
    $rowChat4 = mysqli_fetch_assoc($totalChatResult);
    if ($rowChat4) {
        $unread = $rowChat4['total'];
    }
}




    
    $subdata=array();
    
    $subdata[]= $id;//$row[0]; //id
    $subdata[]= $row[1]; //id
    $subdata[]= $row[2]; //id
    
    // $subdata[]=$row[4]; //company Type
     //Email
    if($row[5]!=0){
        $subdata[]= "<img src = 'https://urcareer.co.in/api/uploads/government_jobs/$row[5]' width = '100px' height = '70px' alt = 'No Logo'/>";
    }
    else{
        $subdata[]='';
    }
        $subdata[]=$row[6]; //Email
 //$subdata[] = "<a title='chat' class='chat btn waves-effect waves-light btn btn-rounded btn-success btnBg' href='#' data-post_id='" . $row['govt_job_id'] . "' data-toggle='modal' data-target='#chat_model'> Chat</a>";
$subdata[] = "<a title='chat' class='chat btn btn-primary btn-xs' style='background-color: #17d8e8; border-color: #00adbb;' href='#' data-post_id='{$row['govt_job_id']}' data-category_id='{$row['category_id']}' data-toggle='modal' data-target='#chat_model' role='button'>{$unread}/{$chatlist}</a>";


    
   
if($row[7] == 0)
	{
		$subdata[]= "<label class = 'label label-warning' >Pending</label>";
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
	$subdata[] = "<a class = 'btn btn-default' title = 'Reject' href = 'rejectGovernmentPost.php?postId=$row[0]&page=approved'><i class = 'fa fa-thumbs-down' style = 'color:red;'></i></a>  
    <a class = 'btn btn-default' title = 'Approve' href = 'approveGovernmentPost.php?postId=$row[0]&page=rejected'><i class = 'fa fa-thumbs-up' style = 'color:green;'></i></a>
";

	}else if($row[7] == 1)
	{
        $subdata[] = "<a class = 'btn btn-default' title = 'Reject' href = 'rejectGovernmentPost.php?postId=$row[0]&page=approved'><i class = 'fa fa-thumbs-down' style = 'color:red;'></i></a>";
	}else if($row[7] == 2)
	{
        $subdata[] = "<a class = 'btn btn-default' title = 'Approve' href = 'approveGovernmentPost.php?postId=$row[0]&page=rejected'><i class = 'fa fa-thumbs-up' style = 'color:green;'></i></a>
";
	}
                       //   <a class='btn btn-default' title='Delete' href='deleteGovtJob.php?postId={$row['govt_job_id']}'><i class='fa fa-trash' style='color:red;'></i></a>";

    
    $subdata[]="<a class = 'open-dialog btn btn-primary btn-xl' href = '#' data-id = '$row[0]' data-toggle = 'modal' data-target = '#modal-default1' role = 'button'><i class='fa fa-eye'></i></a>";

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
