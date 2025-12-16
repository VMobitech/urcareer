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

$sql = "select f.id,CONCAT(
        DATE_FORMAT(f.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(f.created_datetime,'%p'))
    ) AS created_datetime,f.subject,f.message,a.full_name,a.email_id,a.phone_number
from contact_us f
LEFT JOIN tb_user a ON f.user_id = a.user_id ";
$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

//Search 
$sql = "select f.id,CONCAT(
        DATE_FORMAT(f.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(f.created_datetime,'%p'))
    ) AS created_datetime,f.subject,f.message,a.full_name,a.email_id,a.phone_number
from contact_us f
LEFT JOIN tb_user a ON f.user_id = a.user_id ";
if(!empty($request['search']['value'])){
    $sql.=" AND (f.subject LIKE '".$request['search']['value']."%' ";
    $sql.=" OR f.message LIKE '".$request['search']['value']."%' ";
    
    $sql.=" OR a.full_name LIKE '".$request['search']['value']."%' ";
    
}
$query=mysqli_query($con,$sql);
$totalData=mysqli_num_rows($query);
 //echo"<pre>"; print_r($query); //die;
//Order
//$sql.=" ORDER BY ".$col[$request['order'][0]['column']]."   ".$request['order'][0]['dir']."  LIMIT ".$request['start']."  ,".$request['length']."  ";
$sql .= "GROUP BY f.id ORDER BY f.created_datetime DESC LIMIT ".$request['start']."  ,".$request['length'] ;

$query=mysqli_query($con,$sql);

$data=array();
$id=0;
while($row=mysqli_fetch_array($query)){
		$id = $id+1;

    $subdata=array();
        $subdata[]= $id;//$row[0]; //id

    $subdata[]= $row[1]; 
    $subdata[]= $row[2]; 
    $subdata[]= $row[3]; 
    $subdata[]= $row[4]; 
    $subdata[]= $row[5];
    $subdata[]= $row[6];

 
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
