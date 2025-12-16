<?php
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());

$request=$_REQUEST;

$start = isset($request['start']) ? $request['start'] : 0;  // Default to 0 if not set
$length = isset($request['length']) ? $request['length'] : 10;  // Default to 10 if not set
$draw = isset($request['draw']) ? $request['draw'] : 1;

$col =array(
    0   =>  'govt_job_id',
    1   =>  'job_title',
    2   =>  'job_description',
    3   =>  'category_name',
    4   =>  'sub_category_name',
    5   =>  'job_status',
);  //create column like table in database

$sql="SELECT a.answer_id, a.answer, d.questionnaire_id, d.description, d.display_image, 
       b.category_name, c.sub_category_name, a.created_datetime, u.full_name
FROM tb_answers a
INNER JOIN tb_questionnaire d ON a.post_id = d.questionnaire_id
INNER JOIN tb_category b ON a.category_id = b.category_id
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id
INNER JOIN tb_user u ON a.user_id = u.user_id
ORDER BY a.created_datetime DESC;
"
;
$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

//Search
$sql="SELECT a.answer_id, a.answer, d.questionnaire_id, d.description, d.display_image, 
       b.category_name, c.sub_category_name, a.created_datetime, u.full_name
FROM tb_answers a
INNER JOIN tb_questionnaire d ON a.post_id = d.questionnaire_id
INNER JOIN tb_category b ON a.category_id = b.category_id
INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id
INNER JOIN tb_user u ON a.user_id = u.user_id";
if(!empty($request['search']['value'])){
    $sql.=" AND (a.post_id LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.comment LIKE '".$request['search']['value']."%' ";
    $sql.=" OR d.description LIKE '".$request['search']['value']."%' ";
    $sql.=" OR b.category_name LIKE '".$request['search']['value']."%' ";
    $sql.=" OR c.sub_category_name LIKE '".$request['search']['value']."%' )";
    
}



//Order
//$sql.=" ORDER BY ".$col[$request['order'][0]['column']]."   ".$request['order'][0]['dir']."  LIMIT ".$request['start']."  ,".$request['length']."  ";
$sql .= "GROUP BY a.post_id ORDER BY a.created_datetime DESC LIMIT ".$start."  ,".$length ;
//$query=mysqli_query($con,$sql); //print_r($sql); die;
$totalData=mysqli_num_rows($query);

$data=array();
$id = 0;
while($row=mysqli_fetch_array($query)){
$id = $id+1;
    $subdata=array();
    $subdata[]= $id;//$row[0]; 
    $subdata[]= $row[1]; 
    $subdata[]= $row[3]; 
    if($row[4] != "")
	{
		$subdata[]= "<img src = 'https://urcareer.co.in/api/uploads/questionnaire/$row[4]' width = '100px' height = '70px' alt = 'Post Image'/>"; //id
	}
	else
	{
		$subdata[] = $row[4];
	}
    $subdata[]= $row[5]; 
    $subdata[]= $row[6]; 
    $subdata[]= $row[8]; 
   
	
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
