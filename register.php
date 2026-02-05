<?php
session_start();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Register | SIP</title>
        <link href="https://fonts.googleapis.com/css?family=Acme" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="assets/style.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    </head>
	<body>

		<?php 
		if(!empty($_SESSION)){
                header("Location: logout.php");
                die();
           }

		require("dbMainConnection.php");
		$message = "";

		if (isset($_POST['submit']))
		{	
			$connection = database_connection();
			$name = $_POST['name'];
			$mb = $_POST['mb'];
			$address = $_POST['address'];
			$email = $_POST['email'];
			$pass = $_POST['pass'];
		
			$sql = "INSERT INTO customers (NAME, CONTACT, ADDRESS, EMAIL, PASSWORD) values('$name', '$mb', '$address', '$email', '$pass')";

			$result = mysqli_query($connection , $sql);
			if (!$result) {
				$message = 'Registration failed. Please try again';
			}else {
				$_SESSION["name"] = $name;
                $_SESSION["email"] = $email;
                $_SESSION["contact"] = $mb;
                $_SESSION["address"] = $address;
				$_SESSION["cid"] = mysqli_insert_id($result);
				header("Location: index.php#page1");
			}
		}
		?>
		<div id="fullscreen_bg" class="fullscreen_bg"/>
		<div class="container">

			<form class="form-signup" action="" method="post">

				<div style="color: red; font-size: 14px;text-align:center;"><?php echo $message; ?></div>

				<input type="text" class="form-control" style="margin-bottom: 10px" placeholder="Name" name="name" required="" autofocus="">
				<input type="text" class="form-control" style="margin-bottom: 10px" placeholder="Mobile Number" name="mb" required="" autofocus="">
				<input type="text" class="form-control" style="margin-bottom: 10px" placeholder="Email" name="email" required="" autofocus="">
				<input type="text" class="form-control" style="margin-bottom: 10px" placeholder="Address" name="address" required="" autofocus="">
				<input type="password" class="form-control" style="margin-bottom: 10px" placeholder="Password" name="pass" required="">
				<button class="btn btn-lg btn-primary btn-block" style="max-width: 200px; margin: 0 auto;" name="submit" type="submit">Register</button>
				<div class="direction"><a class="signup-login" href="login.php">Login </a>Instead</div>
                
			</form>
		</div>
	</body>
</html>