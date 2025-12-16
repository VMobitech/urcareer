<?php
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());

$request=$_REQUEST;

$col =array(
    0   =>  'govt_job_id',
    1   =>  'job_title',
    2   =>  'job_description',
    3   =>  'job_url',
    4   =>  'display_image',
    5   =>  'sub_category_name',
    6   =>  'job_status',
);  //create column like table in database

$sql = "select a.govt_job_id,a.job_title,a.job_description,a.job_url,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime
from tb_government_jobs a 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
 where a.status = 2 GROUP BY a.govt_job_id ORDER BY a.created_datetime DESC";
$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

//Search
$sql = "select a.govt_job_id,a.job_title,a.job_description,a.job_url,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime
from tb_government_jobs a 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
 where a.status = 2 ";
if(!empty($request['search']['value'])){
    $sql.=" AND (a.govt_job_id LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.job_title LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.job_description LIKE '".$request['search']['value']."%' )";
    $sql.=" OR a.job_url LIKE '".$request['search']['value']."%' )";
    $sql.=" OR c.sub_category_name LIKE '".$request['search']['value']."%' ";
    
}



//Order
//$sql.=" ORDER BY ".$col[$request['order'][0]['column']]."   ".$request['order'][0]['dir']."  LIMIT ".$request['start']."  ,".$request['length']."  ";
$sql .= "GROUP BY a.govt_job_id ORDER BY a.created_datetime DESC LIMIT ".$request['start']."  ,".$request['length'] ;

//$query=mysqli_query($con,$sql);
$totalData=mysqli_num_rows($query); 

$data=array();
$id = 0;
while($row=mysqli_fetch_array($query)){
	$id = $id+1;
    $subdata=array();
    $subdata[]= $id;//$row[0]; //id
    $subdata[]= $row[1]; //id
    
    $subdata[]=$row[2]; //industry  
    $subdata[]=$row[3]; //company Type
     //Email
    if($row[4]!=0){
        $subdata[]= "<img src = 'https://urcareer.co.in/api/uploads/government_jobs/$row[4]' width = '100px' height = '70px' alt = 'No Logo'/>";
    }
    else{
        $subdata[]='';
    }
        $subdata[]=$row[5]; //Email

    
   
	if($row[6] == 2)
	{
		$subdata[]= "<label class = 'label label-danger'>Rejected</label>";//university
	}
	
	$subdata[] = "<a class = 'btn btn-default' title = 'Approve' href = 'approveGovernmentPost.php?postId=$row[0]&page=rejected'><i class = 'fa fa-thumbs-up' style = 'color:green;'></i></a>";
	
   
    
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
