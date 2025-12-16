<?php 
include("class/dbConnection.php");

$dbObject = new dbConnection();

$con = $dbObject->getConnection();

if($con)
{
echo "connection established";
}
else
{
echo "Invalid Credentials";
}

?>