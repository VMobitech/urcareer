<?php
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());

$request=$_REQUEST;

$col =array( 
      0   =>  'institute_id',
    1   =>  'institute_name',
    2   =>  'about_institute',
    3  =>   'courses_offered',
    4   =>  'institute_location',
    5   =>  'display_image',
    6   =>  'sub_category_name',
    7   =>  'job_status',
);  //create column like table in database


$sql = "select a.institute_id,a.institute_name,a.about_institute,a.courses_offered,a.institute_location,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime
from tb_institute a 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
 where a.status = 2 GROUP BY a.institute_id ORDER BY a.created_datetime DESC";
$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

//Search
$sql = "select a.institute_id,a.institute_name,a.about_institute,a.courses_offered,a.institute_location,a.display_image,c.sub_category_name,a.status as job_status,a.created_datetime
from tb_institute a 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
 where a.status = 2 ";
if(!empty($request['search']['value'])){
    $sql.=" AND (a.institute_id LIKE '".$request['search']['value']."%'. ";
    $sql.=" OR a.institute_name LIKE '".$request['search']['value']."%'. ";
    $sql.=" OR a.about_institute LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.courses_offered LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.institute_location LIKE '".$request['search']['value']."%' ";
    $sql.=" OR b.category_name LIKE '".$request['search']['value']."%' ";
    $sql.=" OR c.sub_category_name LIKE '".$request['search']['value']."%' )";
    
}


//Order
//$sql.=" ORDER BY ".$col[$request['order'][0]['column']]."   ".$request['order'][0]['dir']."  LIMIT ".$request['start']."  ,".$request['length']."  ";
$sql .= "GROUP BY a.institute_id ORDER BY a.created_datetime DESC LIMIT ".$request['start']."  ,".$request['length'] ;

//$query=mysqli_query($con,$sql);
$totalData=mysqli_num_rows($query); 
$data=array();
$id = 0;
while($row=mysqli_fetch_array($query)){
	$id = $id+1;
    $subdata=array();
    $subdata[]= $id;//$row[0];
   $subdata[]= $row[1]; 
    
    $subdata[]=$row[2];  
    $subdata[]=$row[3]; 
    $subdata[]=$row[4]; 

    if($row[5] != "")
	{
		$subdata[]= "<img src = 'https://urcareer.co.in/api/uploads/institutions/$row[5]' width = '100px' height = '70px' alt = 'No Logo'/>"; //id
	}
	else
	{
		$subdata[] = $row[5];
	}
    
    
    $subdata[]=$row[6]; 
   
	if($row[7] == 2)
	{
		$subdata[]= "<label class = 'label label-danger'>Rejected</label>";//university
	}
	
	$subdata[] = "<a class = 'btn btn-default' title = 'Approve' href = 'approveInstitutePost.php?postId=$row[0]&page=rejected'><i class = 'fa fa-thumbs-up' style = 'color:green;'></i></a>";
	
   
    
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
