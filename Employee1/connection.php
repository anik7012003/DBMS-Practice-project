<?php
$server_name ="localhost";
$username ="root";
$password ="123456";
$dbname ="employee1";
$conn = mysqli_connect($server_name,$username,$password,$dbname);
if($conn)
{
	//echo "Connection ok";
}
else{
	echo "Connection Faild";
}
?>