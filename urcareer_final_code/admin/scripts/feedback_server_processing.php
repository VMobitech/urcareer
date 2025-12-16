<?php
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());
    mysqli_set_charset($con, "utf8mb4");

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

$sql = "select f.id,f.rating,f.feedback_data,f.description,f.modified_datetime, a.user_id,a.user_image,a.full_name
from tb_user_feedback f
LEFT JOIN tb_user a ON f.user_id = a.user_id ";
$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

//Search 
$sql = "select f.id,f.rating,f.feedback_data,f.description,f.modified_datetime, a.user_id,a.user_image,a.full_name
from tb_user_feedback f
LEFT JOIN tb_user a ON f.user_id = a.user_id ";
if(!empty($request['search']['value'])){
    $sql.=" AND (f.id LIKE '".$request['search']['value']."%' ";
    $sql.=" OR f.rating LIKE '".$request['search']['value']."%' ";
    
    $sql.=" OR f.description LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.full_name LIKE '".$request['search']['value']."%' ";
    
}
$query=mysqli_query($con,$sql);
$totalData=mysqli_num_rows($query);
 //echo"<pre>"; print_r($query); //die;
//Order
//$sql.=" ORDER BY ".$col[$request['order'][0]['column']]."   ".$request['order'][0]['dir']."  LIMIT ".$request['start']."  ,".$request['length']."  ";
$sql .= "GROUP BY f.id ORDER BY f.modified_datetime DESC LIMIT ".$request['start']."  ,".$request['length'] ;

$query=mysqli_query($con,$sql);

$data=array();

while($row=mysqli_fetch_array($query)){
	
    $subdata=array();
    $subdata[]= $row[0];
    $subdata[]= $row[1]; 
    $subdata[]= $row[2]; 
    $subdata[]= $row[3]; 
    $subdata[]= date('d M Y', strtotime($row[4])); 
    //$subdata[]= $row[5]; 
   /* if($row[6] != "")
	{
		$subdata[]= "<img src = 'https://versatilemobitech.mobi/urcareer/api/uploads/user_images/$row[1]' width = '100px' height = '70px' alt = 'No Logo'/>"; //id
	}
	else
	{
		$subdata[] = $row[6];
	}*/
    $subdata[]= $row[7]; 
 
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
