<?php
session_start();
if (!empty($_SESSION["email"])){
	$email = $_SESSION["email"];
}
if(empty($_SESSION)){
	header("Location: logout.php");
	die();
}
?>