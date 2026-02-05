<?php 
include 'header.php';
require("dbMainConnection.php");
$connection = database_connection();

if (isset($_POST['submit'])){
	$address = $_POST['slider'];
	$sql = "INSERT INTO portfolio (REG, FID, CID, UNITS, TENURE, INSTALMENT, DEPOSIT, ADDED_ON) VALUES (NULL, '".$_GET["scheme"]."', '".$_SESSION["cid"]."', '32', NULL, NULL, '10', CURRENT_TIMESTAMP) ";
	$done = mysqli_query($connection, $sql);
	if (!$done) {
		$error = "Connection error. Please try again";
	} else {
		header("Location: index.php");
	}
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Instalment | SIP</title>
		<link href="https://fonts.googleapis.com/css?family=Acme" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="assets/style.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<script src="mdl/material.min.js"></script>
		<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.3.2/jquery.min.js"></script>
		<link rel="stylesheet" href="mdl/material.min.css">
		<link href="https://fonts.googleapis.com/css?family=Patua+One" rel="stylesheet">
		
    </head>
	<body style="background:#00bcd4;">
		<div style="text-align: center;">
			<h2 style="color:white;font-family: 'Patua One'">Choose Monthly Instalment Amount</h2>
		</div>
		<div style="background:#fafafa;min-height: 90vh;height: auto !important;height: 90vh;">
		<div class="mdl-cell--4-col" style="padding-top:70px;margin: 0 auto;">
			<input class="mdl-slider mdl-js-slider" type="range" min="1000" max="10000" step="1000" tabindex="0" name="slider" id="slider" oninput = "showMessage(this.value)" onchange = "showMessage(this.value)">
			<h5 id="message" style="text-align:center;color:#999999;">6000</h5>
			<h6 id="message" style="text-align:center;color:#999999;">(Drag Slider to Select)</h5>
			<div style="text-align:center; margin-top:50px;"><button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent mdl-color--cyan-600 mdl-color-text--white">Add Scheme</button></div>
		</div>
		</div>
	<script>
         function showMessage(value) {
            document.getElementById("message").innerHTML  =  value;
         }	  
      </script>
	</script>
	</body>
</html>