<?php
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());

$request=$_REQUEST;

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

$sql = "select a.private_job_id,a.job_title,a.job_type,a.job_description,q.qualification_name,a.job_location,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime
from tb_private_jobs a 
INNER JOIN tb_qualifications q ON a.qualification_ids = q.qualification_id 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
 where a.status = 2 GROUP BY a.private_job_id ORDER BY a.created_datetime DESC";
$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

//Search
$sql = "select a.private_job_id,a.job_title,a.job_type,a.job_description,q.qualification_name,a.job_location,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime
from tb_private_jobs a 
INNER JOIN tb_qualifications q ON a.qualification_ids = q.qualification_id 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
 where a.status = 2 ";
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
$sql .= "GROUP BY a.private_job_id ORDER BY a.created_datetime DESC LIMIT ".$request['start']."  ,".$request['length'] ;

//$query=mysqli_query($con,$sql);
$totalData=mysqli_num_rows($query); //new
$data=array();

while($row=mysqli_fetch_array($query)){
	
   $subdata=array();
    $subdata[]= $i++;//$row[0]; //id
    $subdata[]= $row[1]; 
    
    $subdata[]=$row[2]; //industry  
    $subdata[]=$row[3]; //company Type
    $subdata[]=$row[4]; 
    $subdata[]=$row[5]; 
 if($row[6]!=0){
        $subdata[]= "<img src = 'https://urcareer.co.in/api/uploads/private_jobs/$row[6]' width = '100px' height = '70px' alt = 'No Logo'/>";
    } else{
        $subdata[]='';
    }  
    $subdata[]=$row[7]; 
   
	if($row[8] == 2)
	{
		$subdata[]= "<label class = 'label label-danger'>Rejected</label>";//university
	}
	
	$subdata[] = "<a class = 'btn btn-default' title = 'Approve' href = 'approvePrivatePost.php?postId=$row[0]&page=rejected'><i class = 'fa fa-thumbs-up' style = 'color:green;'></i></a>";
	
   
    
	//create event on click in button edit in cell datatable for display modal dialog           $row[0] is id in table on database
    $subdata[]="<a class = 'open-dialog btn btn-primary btn-xs' href = '#' data-id = '$row[0]' data-toggle = 'modal' data-target = '#myModal' role = 'button'>View</a>";
    $data[]=$subdata;
}

$json_data=array(
    "draw"              =>  intval($request['draw']),
    "recordsTotal"      =>  intval($totalData),
    "recordsFiltered"   =>  intval($totalFilter),
    "data"              =>  $data
);

echo json_encode($json_data);

?>
