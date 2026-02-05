<?php
require("dbMainConnection.php");
$sip = database_connection();
$registration = mysqli_query($sip , "SELECT * FROM portfolio,funds,customers WHERE portfolio.FID=funds.FID AND portfolio.CID=customers.CID");
$fund = mysqli_query($sip , "SELECT * FROM funds");

?>

<html>
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
		<title>Admin Panel | SIP</title>
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
	</head>
	<body>
		<nav class="navbar navbar-dark bg-primary">
			<a class="navbar-brand" style="color:white;">Admin Panel for Asset Manager</a>
			<a class="btn btn-outline-danger my-2 my-sm-0" href="login.php">Logout</a>
		</nav>
		<div class="container">
		<form>
		<div>
		<h2>Buy/Sell units for all Customers and update Fund data</h2>
			Fund Name:
			<select name="fnd">
			<?php
			while($item = mysqli_fetch_assoc($fund)){
			?>
			<option><?=$item['MUTUAL_FUND']?></option>
			<?php
			}
			?>
			</select><br>
			Unit Price(NAV):
			<input type="text" name="firstname"><br>
			Face Value:
			<input type="text" name="firstname"><br>
			<br>
			<input type="submit" value="Buy units">
			<input type="submit" value="Sell units">
			<input type="submit" value="Update Data">
		</div>
		<br>
		<br>
		<h2>Registration Details</h2>
		<div>
			Registration No:
			<select name="reg">
			<?php
			while($item = mysqli_fetch_assoc($registration)){
			?>
			<option><?=$item['REG']?></option>
			<?php
			}
			?>
			</select>
			<br>
			<input type="submit" name="search" value="Search"/>
			<br>
			<?php
			if(isset($_POST['search']))
			{
				$regValue = $_POST['reg'];
				$registrationsp = mysqli_query($sip , "SELECT * FROM portfolio,funds,customers WHERE portfolio.FID=funds.FID AND portfolio.CID=customers.CID AND REG='".$regValue."'");
				while($itemz = mysqli_fetch_assoc($registrationsp)){
				?>
				Customer:<?=$itemz['NAME']?><br>
				Mutual Fund:<?=$itemz['MUTUAL_FUND']?><br>
				Units:<?=$itemz['UNITS']?><br>
				Instalment:<?=$itemz['INSTALMENT']?><br>
				Deposit till date:<?=$itemz['DEPOSIT']?><br>
				Added on:<?=$itemz['ADDED_ON']?><br>
				<?php
				}
			}
			?>
		</div>
		<input type="submit" value="Acknowledge">
		<input type="submit" value="Return Dividend">
		
		
		</form>
		</div>
	</body>
	<script defer src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
	<script defer src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
</html>
