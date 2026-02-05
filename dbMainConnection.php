<?php 
function database_connection()
{	
	$host = "localhost";
	$username = "root";
	$password = "";
	$database = "sip";

	$sip = mysqli_connect($host, $username, $password, $database);
	return $sip;
}
?>