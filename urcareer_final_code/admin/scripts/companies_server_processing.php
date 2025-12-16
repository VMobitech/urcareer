<?php
// $con=mysqli_connect('localhost','gigx_gigx','Versatile@123','gigx_gigx')
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());

$request=$_REQUEST;

$col =array(
    0   =>  'company_id',
    1   =>  'image',
    2   =>  'industry_name',
    3   =>  'company_type',
    4   =>  'email',
    5   =>  'country',
    6   =>  'state',
    7   =>  'city'
);  //create column like table in database

$sql = "select a.company_id,a.image,b.industry_name,a.company_type,a.email,c.country_name,d.state,e.city from company a INNER JOIN industry b ON a.industry_id = b.industry_id INNER JOIN countries c ON a.country_id = c.country_id INNER JOIN states d ON a.state_id = d.state_id INNER JOIN cities e ON a.city_id = e.city_id where a.status = 1";
$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;

//Search
$sql ="select a.company_id,a.image,b.industry_name,a.company_type,a.email,c.country_name,d.state,e.city from company a INNER JOIN industry b ON a.industry_id = b.industry_id INNER JOIN countries c ON a.country_id = c.country_id INNER JOIN states d ON a.state_id = d.state_id INNER JOIN cities e ON a.city_id = e.city_id  where 1=1 and a.status=1";
if(!empty($request['search']['value'])){
    $sql.=" AND (a.company_id LIKE '".$request['search']['value']."%' ";
    $sql.=" OR b.industry_name LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.company_type LIKE '".$request['search']['value']."%' ";
    $sql.=" OR a.email LIKE '".$request['search']['value']."%' ";
    $sql.=" OR c.country_name LIKE '".$request['search']['value']."%' ";
    $sql.=" OR d.state LIKE '".$request['search']['value']."%' ";
    $sql.=" OR e.city LIKE '".$request['search']['value']."%' )";
    
}
$query=mysqli_query($con,$sql);
$totalData=mysqli_num_rows($query);

//Order
$sql.=" ORDER BY ".$col[$request['order'][0]['column']]."   ".$request['order'][0]['dir']."  LIMIT ".
    $request['start']."  ,".$request['length']."  ";

$query=mysqli_query($con,$sql);

$data=array();

while($row=mysqli_fetch_array($query)){
	
    $subdata=array();
    $subdata[]= $row[0]; //id
    $subdata[]= "<img src = 'https://gigxglobal.com/company/$row[1]' width = '100px' height = '70px' alt = 'No Logo'/>"; //id
    $subdata[]=$row[2]; //industry  
    $subdata[]=$row[3]; //company Type
    $subdata[]=$row[4]; //Email
    $subdata[]=$row[5]; //Country
    $subdata[]=$row[6]; //State
    $subdata[]=$row[7]; //City
    $subdata[]= "<label class = 'label label-success'>Active</label>";//university
   
    
	//create event on click in button edit in cell datatable for display modal dialog           $row[0] is id in table on database
    $subdata[]="<a class = 'open-dialog btn btn-primary btn-xs' href = '#' data-id = '$row[0]' data-toggle = 'modal' data-target = '#modal-default1'>View</a>";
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
