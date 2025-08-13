<?php 

$server = "localhost";
$username = "root";
$password = "";
$db = "db_mini";

$conn = mysqli_connect($server, $username, $password, $db);
if(!$conn)
{
	echo "Error Occured";
	
	}


?>