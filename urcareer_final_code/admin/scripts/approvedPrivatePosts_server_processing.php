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
    0   =>  'govt_job_id',
    1   =>  'job_title',
    2   =>  'job_type',
    3   =>  'jobdescription',
    4   =>  'qualification_ids',
    5   =>  'job_location',
    6   =>  'display_image',
    7   =>  'sub_catge_name',
    8   =>   'job_status',
);  
if($sorting=="recent"){
    $sql="select a.private_job_id,CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
       ) as created_datetime,a.job_title,a.job_type,a.job_description,q.qualification_name,a.job_location,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime,a.category_id
from tb_private_jobs a 
INNER JOIN tb_qualifications q ON a.qualification_ids = q.qualification_id 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
  GROUP BY a.private_job_id ORDER BY a.created_datetime DESC";
}
elseif($sorting=="old"){
    $sql="select a.private_job_id,CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
       ) as created_datetime,a.job_title,a.job_type,a.job_description,q.qualification_name,a.job_location,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime,a.category_id
from tb_private_jobs a 
INNER JOIN tb_qualifications q ON a.qualification_ids = q.qualification_id 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
  GROUP BY a.private_job_id ORDER BY a.created_datetime ASC";
    
}
else{
    $sql = "SELECT 
    a.private_job_id,
    CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
    ) AS created_datetime,
    a.job_title,
    a.job_type,
    a.job_description,
    q.qualification_name,
    a.job_location,
    a.display_image,
    c.sub_category_name,
    a.status AS job_status,
    a.created_datetime AS job_created_datetime,
    a.category_id,
    a.user_id,
    MAX(e.datetime) AS last_chat_datetime
FROM 
    tb_private_jobs a 
INNER JOIN 
    tb_qualifications q ON a.qualification_ids = q.qualification_id 
INNER JOIN 
    tb_sub_category c ON a.sub_category_id = c.sub_category_id 
LEFT JOIN 
    tb_chat e ON a.private_job_id = e.job_id AND e.category_id = 2
GROUP BY 
    a.private_job_id
ORDER BY 
    last_chat_datetime DESC;
";

    
}

$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

//Search
if($sorting=="recent"){
    $sql="select a.private_job_id,CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
       ) as created_datetime,a.job_title,a.job_type,a.job_description,q.qualification_name,a.job_location,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime,a.category_id
from tb_private_jobs a 
INNER JOIN tb_qualifications q ON a.qualification_ids = q.qualification_id 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
  GROUP BY a.private_job_id ORDER BY a.created_datetime DESC";
}
elseif($sorting=="old"){
    $sql="select a.private_job_id,CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
       ) as created_datetime,a.job_title,a.job_type,a.job_description,q.qualification_name,a.job_location,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime,a.category_id
from tb_private_jobs a 
INNER JOIN tb_qualifications q ON a.qualification_ids = q.qualification_id 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
  GROUP BY a.private_job_id ORDER BY a.created_datetime ASC";
    
}
else{
    $sql = "SELECT 
    a.private_job_id,
    CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
    ) AS created_datetime,
    a.job_title,
    a.job_type,
    a.job_description,
    q.qualification_name,
    a.job_location,
    a.display_image,
    c.sub_category_name,
    a.status AS job_status,
    a.created_datetime AS job_created_datetime,
    a.category_id,
    a.user_id,
    MAX(e.datetime) AS last_chat_datetime
FROM 
    tb_private_jobs a 
INNER JOIN 
    tb_qualifications q ON a.qualification_ids = q.qualification_id 
INNER JOIN 
    tb_sub_category c ON a.sub_category_id = c.sub_category_id 
LEFT JOIN 
    tb_chat e ON a.private_job_id = e.job_id AND e.category_id = 2
GROUP BY 
    a.private_job_id
ORDER BY 
    last_chat_datetime DESC;
";

    
}
if(!empty($request['search']['value'])){
    $sql.=" AND (a.private_job_id LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.job_title LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.job_description LIKE '".$request['search']['value']."%' )";
    $sql.=" OR a.job_type LIKE '".$request['search']['value']."%' )";
    $sql.=" OR q.qualification_name LIKE '".$request['search']['value']."%' )";
    $sql.=" OR a.job_location LIKE '".$request['search']['value']."%' )";
    $sql.=" OR c.sub_category_name LIKE '".$request['search']['value']."%' ";
    
}



//Order
//$sql.=" ORDER BY ".$col[$request['order'][0]['column']]."   ".$request['order'][0]['dir']."  LIMIT ".$request['start']."  ,".$request['length']."  ";
$sql .= "GROUP BY a.private_job_id ORDER BY a.created_datetime DESC LIMIT ".$start."  ,".$length ;

//$query=mysqli_query($con,$sql);
$totalData=mysqli_num_rows($query); //new

$data=array();
$i = 1; 
while($row=mysqli_fetch_array($query)){
    	   $job_id = $row['private_job_id'];
	   $user_id=isset($row['user_id']) ? $row['user_id'] : 0;

// Initialize $chatlist to 0
$chatlist = 0;

// Query to get unread chat count
$chatsql2 = "
    SELECT COUNT(job_id) as count
    FROM tb_chat
    JOIN tb_user ON tb_user.user_id = tb_chat.sender_id
    WHERE job_id = $job_id AND category_id = 2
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
  AND category_id = 2 AND receiver_id!=$user_id
  AND is_read = '0'";

$totalChatResult = mysqli_query($con, $totalChatSql);

if ($totalChatResult) {
    $rowChat4 = mysqli_fetch_assoc($totalChatResult);
    if ($rowChat4) {
        $unread = $rowChat4['total'];
    }
}

	
    $subdata=array();
    $subdata[]= $i++;//$row[0]; //id
    $subdata[]= $row[1]; 
    
    $subdata[]=$row[2]; //industry  
    $subdata[]=$row[3]; //company Type
    $subdata[]=$row[5]; //company Type
  
    $subdata[]=$row[6]; 
 if($row[7]!=0){
        $subdata[]= "<img src = 'https://urcareer.co.in/api/uploads/private_jobs/$row[7]' width = '100px' height = '70px' alt = 'No Logo'/>";
    } else{
        $subdata[]='';
    }     $subdata[]=$row[8]; 
$subdata[] = "<a title='chat' class='chat btn btn-primary btn-xs' style='background-color: #17d8e8; border-color: #00adbb;' href='#' data-post_id='" . $row['private_job_id'] . "' data-category_id='" . $row['category_id'] . "' data-toggle='modal' data-target='#chat_model' role='button'>{$unread}/{$chatlist}</a>";


if($row[9] == 0)
	{
		$subdata[]= "<label class = 'label label-warning'>Pending</label>";
	}else if($row[9] == 1)
	{
		$subdata[]= "<label class = 'label label-success'>Approved</label>";
	}else if($row[9] == 2)
	{
		$subdata[]= "<label class = 'label label-danger'>Rejected</label>";
	}
	/////
	
	if($row[9] == 0) 
	{
	$subdata[] = "</a>  <a class = 'btn btn-default' title = 'Reject' href = 'rejectPrivatePost.php?postId=$row[0]'><i class = 'fa fa-thumbs-down' style = 'color:red;'></i></a>  
    <a class = 'btn btn-default' title = 'Approve' href = 'approvePrivatePost.php?postId=$row[0]&page=rejected'><i class = 'fa fa-thumbs-up' style = 'color:green;'></i></a>";

	}else if($row[9] == 1)
	{
	$subdata[] = "</a>  <a class = 'btn btn-default' title = 'Reject' href = 'rejectPrivatePost.php?postId=$row[0]'><i class = 'fa fa-thumbs-down' style = 'color:red;'></i></a>";
	}else if($row[9] == 2)
	{
	$subdata[] = "<a class = 'btn btn-default' title = 'Approve' href = 'approvePrivatePost.php?postId=$row[0]&page=rejected'><i class = 'fa fa-thumbs-up' style = 'color:green;'></i></a>";

	
	                      //<a class='btn btn-default' title='Delete' href='deletePvtJob.php?postId={$row['private_job_id']}'><i class='fa fa-trash' style='color:red;'></i></a>
	}
    
	//create event on click in button edit in cell datatable for display modal dialog           $row[0] is id in table on database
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
