<?php 
include 'header.php';
require("dbMainConnection.php");
$sip = database_connection();
$fund = mysqli_query($sip , "SELECT * FROM funds");
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Schemes | SIP</title>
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
			<h2 style="color:white;font-family: 'Patua One'">Choose a Fund</h2>
		</div>
		<div class="mdl-grid demo-content mdl-cell--6-col" style="margin-top:20px;">
		<?php
			while($item = mysqli_fetch_assoc($fund)){
			?>
			<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect" onclick="location.href='instalment.php?scheme=<?=$item['FID']?>'" style="margin:5px 5px 5px 5px;width:200px;height:100px;border: 0;box-shadow: none;background:#fff;font-family:'roboto',sans-serif;font-size:20px;color:#00bcd4;"><?=$item['MUTUAL_FUND']?></button>
			<?php
			}
		?>
		</div>
		
	</body>
</html>