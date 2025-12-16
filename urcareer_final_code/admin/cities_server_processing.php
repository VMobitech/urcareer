<?php
// $con=mysqli_connect('localhost','vmmobi_urcareer','Vmtech@2020','vmmobi_urcareer')
//     or die("connection failed".mysqli_errno());
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());
$request=$_REQUEST;

$col =array(
    0   =>  'city_id',
    1   =>  'state_id',
    2   =>  'state',
    3   =>  'city_name'
);  //create column like table in database 

$sql = "select a.city_id,a.state_id,c.state,a.city_name from tb_city_list a INNER JOIN tb_state_list c ON a.state_id = c.state_id ";

$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

$start = isset($request['start']) ? $request['start'] : 0; 
$length = isset($request['length']) ? $request['length'] : 10;  // Default to 10 if not set
$draw = isset($request['draw']) ? $request['draw'] : 1;

//Search 
$sql = "select a.city_id,a.state_id,c.state,a.city_name from tb_city_list a INNER JOIN tb_state_list c ON a.state_id = c.state_id ";
if(!empty($request['search']['value'])){
    $sql.=" AND (a.city_id LIKE '".$request['search']['value']."%' ";
    $sql.=" OR c.state LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.city_name LIKE '".$request['search']['value']."%' )";
}


//Order
$sql .= "GROUP BY a.city_id ORDER BY a.created_datetime DESC LIMIT ".$start."  ,".$length ;


//$query=mysqli_query($con,$sql); 
//print_r($query); die;
$totalData=mysqli_num_rows($query);
$data=array();

$i =1;
while($row=mysqli_fetch_array($query)){
	
    $subdata=array();
    $subdata[]= $i++;//$row[0]; //id
	//$subdata[]=$row[1]; 
	$subdata[]=$row[2]; 
    $subdata[]=$row[3]; 
    $subdata[]="<a class = 'open-dialog btn btn-primary btn-xs' href = '#' data-id = '$row[0]' data-stateId = '$row[1]'  data-stateName = '$row[2]' data-cityName = '$row[3]' data-toggle = 'modal' data-target = '#modal-default1'>Edit</a>  
                <a onClick=\"javascript: return confirm('Are you sure you want to Delete?');\"  class=' btn btn-danger btn-xs' href = 'deleteCity.php?cityId=$row[0]' >Delete</a>";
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
