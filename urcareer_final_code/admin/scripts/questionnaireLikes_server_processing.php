<?php
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());

$request=$_REQUEST;

$col =array(
    0   =>  'govt_job_id',
    1   =>  'job_title',
    2   =>  'job_description',
    3   =>  'category_name',
    4   =>  'sub_category_name',
    5   =>  'job_status',
);  //create column like table in database

$sql = "select a.post_id, b.category_name,c.sub_category_name,a.created_time,a.status,u.full_name
from tb_post_likes a 
INNER JOIN tb_category b ON a.category_id = b.category_id 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
INNER JOIN tb_user u ON a.user_id = u.user_id where a.status = 1
  ORDER BY a.created_time DESC";
$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

//Search
$sql = "select a.post_id, b.category_name,c.sub_category_name,a.created_time,a.status,u.full_name
from tb_post_likes a 
INNER JOIN tb_category b ON a.category_id = b.category_id 
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
INNER JOIN tb_user u ON a.user_id = u.user_id where a.status = 1  ";
if(!empty($request['search']['value'])){
    $sql.=" AND (a.post_id LIKE '".$request['search']['value']."%' ";
    $sql.=" OR b.category_name LIKE '".$request['search']['value']."%' ";
    $sql.=" OR c.sub_category_name LIKE '".$request['search']['value']."%' ";
    $sql.=" OR u.full_name LIKE '".$request['search']['value']."%' ) ";
    
}

//Order
$sql .= " ORDER BY a.created_time DESC LIMIT ".$request['start']."  ,".$request['length'] ;
//$query=mysqli_query($con,$sql); //print_r($sql); die;
$totalData=mysqli_num_rows($query);

$data=array();
$id= 0;
while($row=mysqli_fetch_array($query)){
$id = $id+1;
    $subdata=array();
    $subdata[]= $id;//$row[0]; 
    $subdata[]= $row[1]; 
    $subdata[]= $row[2]; 
    if($row[4] == 1)
	{
		$subdata[]= "<i class = 'fa fa-thumbs-up' style = 'color:green;'></i>";
	}
	else
	{
	    $subdata[]= "<i class = 'fa fa-thumbs-down' style = 'color:red;'></i>";
	}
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
