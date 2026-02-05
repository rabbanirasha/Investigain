<?php
session_start();
if(!empty($_SESSION)){
	header("Location: logout.php");
	die();
}
require("dbMainConnection.php");
            $connection = database_connection();
            $error = "";
            if (!empty($_POST['submit'])) { 

                $email = $_POST['email'];
                $password = $_POST['password'];            
                $check = "SELECT * FROM customers WHERE EMAIL = '" . $email . "' AND PASSWORD = '" . $password . "'";
                $result = mysqli_query($connection, $check);
                
                if (!empty($result) && mysqli_num_rows($result) > 0){
                    $customers = mysqli_fetch_assoc($result);
                    $_SESSION["name"] = $customers['NAME'];
                    $_SESSION["email"] = $customers['EMAIL'];
                    $_SESSION["contact"] = $customers['CONTACT'];
                    $_SESSION["address"] = $customers['ADDRESS'];
					$_SESSION["cid"] = $customers['CID'];
                    header("Location: index.php");
				}
				else if($email="admin" && $password="northsouth"){
					header("Location: admin.php");
				}
				else $error = "Incorrect credentials";
            }
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Login | SIP</title>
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
		<div id="fullscreen_bg" class="fullscreen_bg"/>
		<div class="container">
			<form class="form-signin" action="" method="post">
				<input type="text" class="form-control" name="email" placeholder="Email address" required="" autofocus="">
				<input type="password" class="form-control" name="password" placeholder="Password" required="">
				<div style="color: red; font-size: 14px;text-align:center;"><?php echo $error; ?></div>
                <button class="btn btn-lg btn-primary btn-block" type="submit" value="submit" name="submit" style="background-color:#f5821f">Login</button>
				<div class="direction">Don't have an account yet? <a class="signup-login" href="register.php">Register</a></div>
			</form>
		</div>
	</body>
</html>