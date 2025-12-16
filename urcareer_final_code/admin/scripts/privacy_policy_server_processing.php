<?php
$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());
    mysqli_set_charset($con, "utf8mb4");

$request=$_REQUEST;

 

$sql = "select f.id,f.title,f.description
from tb_privacy_policy f";
$query=mysqli_query($con,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;


$data=array();

while($row=mysqli_fetch_array($query)){
	
    $subdata=array();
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
