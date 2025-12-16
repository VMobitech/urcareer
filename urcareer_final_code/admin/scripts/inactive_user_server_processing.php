<?php
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());

$request=$_REQUEST;

$col =array(
    0   =>  'user_id',
    1   =>  'user_image',
    2   =>  'full_name',
    3   =>  'email_id',
    4   =>  'state',
    5   =>  'city_name',
    6   =>  'status',
);  //create column like table in database  

$sql = "select a.user_id,CONCAT(
        DATE_FORMAT(a.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(a.created_datetime,'%p'))
      ) as created_datetime,a.full_name,CONCAT(a.country_code, ' ', a.phone_number) AS phoneNumber,a.email_id,d.state,e.city_name,a.status
from tb_user a 

LEFT JOIN tb_state_list d ON a.state_id = d.state_id 
LEFT JOIN tb_city_list e ON a.city_id = e.city_id 
where a.status=2 GROUP BY a.user_id ORDER BY a.created_datetime DESC ";
$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

//Search 
$sql ="select a.user_id,a.user_image,a.full_name,CONCAT(a.country_code, ' ', a.phone_number) AS phoneNumber,a.email_id,d.state,e.city_name,a.status,a.created_datetime 
from tb_user a 
LEFT JOIN tb_state_list d ON a.state_id = d.state_id
LEFT JOIN tb_city_list e ON a.city_id = e.city_id  where a.status=2 ";
if(!empty($request['search']['value'])){
    $sql.=" AND (a.user_id LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.full_name LIKE '".$request['search']['value']."%' ";
    
    $sql.=" OR a.email_id LIKE '".$request['search']['value']."%' ";
    $sql.=" OR d.state LIKE '".$request['search']['value']."%' ";
    $sql.=" OR e.city_name LIKE '".$request['search']['value']."%' )";
 
}
//$query=mysqli_query($con,$sql);
//$totalData=mysqli_num_rows($query);

//Order
$sql .= "GROUP BY a.user_id ORDER BY a.created_datetime DESC LIMIT ".$request['start']."  ,".$request['length'] ;
//print_r($sql); //die;
//$query=mysqli_query($con,$sql);
$totalData=mysqli_num_rows($query); //new

//$totalFilter=$totalData; //new
$data=array();
$i = 1; 
while($row=mysqli_fetch_array($query)){

    
	
    $subdata=array();
    $subdata[]= $i++;//$row[0]; //id
// 	if($row[1] != "")
// 	{
// 		$subdata[]= "<img src = 'https://urcareer.co.in/api/uploads/user_images/$row[1]' width = '100px' height = '70px' alt = 'No Logo'/>"; //id
// 	}
// 	else
// 	{
// 		$subdata[] = "<img src = 'https://urcareer.co.in/api/uploads/UserProfile.png' width = '100px' height = '70px' alt = 'No Logo'/>";
// 	}
    
    $subdata[]=$row[1]; 
    $subdata[]=$row[2]; 
    $subdata[]=$row[3]; 
    $subdata[]=$row[4]; 
    $subdata[]=$row[5]; 
    $subdata[]=$row[6]; 
    
   
	if($row[7] == 1)
	{
		$subdata[]= "<label class = 'label label-success'>Active</label>";
	}
	else
	{
		$subdata[]= "<label class = 'label label-danger'>In Active</label>";
	}
    
   	
   	
   	if($row[7] == 1)
	{
	$subdata[] = "<a class = 'open-dialog btn btn-primary btn-xs' href = '#' data-id = '$row[0]' data-toggle = 'modal' data-target = '#myModal' role = 'button'><i class='fa fa-eye'></i></a>
	                <a class = 'btn btn-default' title = 'De-Active' href = 'deactiveuser.php?user_id=$row[0]'><i class = 'fa fa-thumbs-down' style = 'color:red;'></i></a>";
	}
	else
	{
	$subdata[] = "<a class = 'open-dialog btn btn-primary btn-xs' href = '#' data-id = '$row[0]' data-toggle = 'modal' data-target = '#myModal' role = 'button'><i class='fa fa-eye'></i></a> 
	                <a class = 'btn btn-default' title = 'Active' href = 'activeuser.php?user_id=$row[0]'><i class = 'fa fa-thumbs-up' style = 'color:green;'></i></a>";
	}
   	
    
	//create event on click in button edit in cell datatable for display modal dialog           $row[0] is id in table on database
   // $subdata[]="<a class = 'open-dialog btn btn-primary btn-xs' href = '#' data-id = '$row[0]' data-toggle = 'modal' data-target = '#myModal' role = 'button'>View</a>";
    $data[]=$subdata;
}

$json_data=array(
    "draw"              =>  intval($request['draw']),
    "recordsTotal"      =>  intval($totalData),
    "recordsFiltered"   =>  intval($totalFilter),
    "data"              =>  $data
);
//print_r($data);
echo json_encode($json_data);

?>
