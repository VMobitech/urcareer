<?php
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());

$request=$_REQUEST;


$sql = "select a.notify_id,a.title,a.body,a.type,b.category_name,c.sub_category_name,a.created_datetime
from tb_user_notifications a 
INNER JOIN tb_category b ON a.category_id = b.category_id 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
 ";
$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

//Search
$sql = "select a.notify_id,a.title,a.body,a.type,b.category_name,c.sub_category_name,a.created_datetime
from tb_user_notifications a 
INNER JOIN tb_category b ON a.category_id = b.category_id 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id   ";
if(!empty($request['search']['value'])){
    $sql.=" AND (a.notify_id LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.title LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.body LIKE '".$request['search']['value']."%' )";
    $sql.=" OR a.type LIKE '".$request['search']['value']."%' )";
    $sql.=" OR b.category_name LIKE '".$request['search']['value']."%' ";
    $sql.=" OR c.sub_category_name LIKE '".$request['search']['value']."%' ";
    
}

//Order
//$sql.=" ORDER BY ".$col[$request['order'][0]['column']]."   ".$request['order'][0]['dir']."  LIMIT ".$request['start']."  ,".$request['length']."  ";
$sql .= "GROUP BY a.notify_id ORDER BY a.created_datetime DESC LIMIT ".$request['start']."  ,".$request['length'] ;
//$query=mysqli_query($con,$sql); //print_r($sql); die;
$totalData=mysqli_num_rows($query);

$data=array();
$id = 0;
while($row=mysqli_fetch_array($query)){
$id = $id+1;
    $subdata=array();
    $subdata[]= $id;//$row[0]; 
    $subdata[]= $row[1]; 
    $subdata[]= $row[2]; 

    if($row[3] == 1)
	{
		$subdata[]= "<span>Like</span>";//university
	}elseif($row[3] == 2)
	{
		$subdata[]= "<span>Comment</span>";//university
	}elseif($row[3] == 3)
	{
		$subdata[]= "<span>Pending/Approved/Rejected</span>";//university
	}
    
    $subdata[]= $row[4]; 
    $subdata[]= $row[5]; 
   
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
