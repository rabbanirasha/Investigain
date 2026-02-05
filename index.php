<?php include 'header.php';?>
<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="A front-end template that helps you build fast, modern mobile web apps.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <title>SIP</title>

    <!-- Add to homescreen for Chrome on Android -->
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="icon" sizes="512x512" href="assets/images/ios-desktop.png">

    <!-- Add to homescreen for Safari on iOS -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="SIP">
    <link rel="apple-touch-icon-precomposed" href="assets/images/ios-desktop.png">

    <!-- Tile icon for Win8 (144x144 + tile color) -->
    <meta name="msapplication-TileImage" content="assets/images/ios-desktop.png">
    <meta name="msapplication-TileColor" content="#3372DF">

    <link rel="shortcut icon" href="assets/images/ios-desktop.png">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:regular,bold,italic,thin,light,bolditalic,black,medium&amp;lang=en">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="mdl/material.min.css">
    <link rel="stylesheet" href="assets/home.css">
	
	<link rel="manifest" href="manifest.json">
    <style>
    #view-source {
      position: fixed;
      display: block;
      right: 0;
      bottom: 0;
      margin-right: 40px;
      margin-bottom: 40px;
      z-index: 900;
    }
    </style>
  </head>
  <body>
    <div class="demo-layout mdl-layout mdl-js-layout mdl-layout--fixed-drawer mdl-layout--fixed-header">
      <header class="demo-header mdl-layout__header mdl-color--grey-100 mdl-color-text--grey-600">
        <div class="mdl-layout__header-row">
          <span class="mdl-layout-title">Systematic Investment Plan</span>
          <div class="mdl-layout-spacer"></div>
        </div>
      </header>
      <div class="demo-drawer mdl-layout__drawer mdl-color--amber-700 mdl-color-text--blue-grey-50">
        <header class="demo-drawer-header">
          <img src="assets/images/propic.jpg" class="demo-avatar">
          <div class="demo-avatar-dropdown">

            <span><?php echo $email; ?></span>

            <div class="mdl-layout-spacer"></div>
            <button id="accbtn" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--icon">
              <i class="material-icons" role="presentation">arrow_drop_down</i>
              <span class="visuallyhidden">Accounts</span>
            </button>
            <ul class="mdl-menu mdl-menu--bottom-right mdl-js-menu mdl-js-ripple-effect" for="accbtn">
              <li class="mdl-menu__item"><a href="logout.php" class="mdl-menu__item">&nbsp;&nbsp;&nbsp;Logout</a></li>
            </ul>
          </div>
        </header>
        <nav class="demo-navigation mdl-navigation mdl-color--white">
          <a class="mdl-navigation__link" href="#page1"><i class="mdl-color-text--blue-grey-400 material-icons" role="presentation">home</i>Home</a>
          <a class="mdl-navigation__link" href="#page2"><i class="mdl-color-text--blue-grey-400 material-icons" role="presentation">account_circle</i>Account</a>
          <a class="mdl-navigation__link" href="#page3"><i class="mdl-color-text--blue-grey-400 material-icons" role="presentation">payment</i>Pay Instalment</a>
          <a class="mdl-navigation__link" href="#page4"><i class="mdl-color-text--blue-grey-400 material-icons" role="presentation">attach_money</i>Return Predictor</a>
          <a class="mdl-navigation__link" href="#page5"><i class="mdl-color-text--blue-grey-400 material-icons" role="presentation">dashboard</i>Portfolio</a>
		  <a class="mdl-navigation__link" href="#page6"><i class="mdl-color-text--blue-grey-400 material-icons" role="presentation">history</i>History</a>

          <div class="mdl-layout-spacer"></div>
          <a class="mdl-navigation__link" href=""><i class="mdl-color-text--blue-grey-400 material-icons" role="presentation">help_outline</i><span class="visuallyhidden">Help</span></a>
        </nav>
      </div>
      <main id="pageContent" class="mdl-layout__content mdl-color--grey-100">
		<div class ="strip">
			<h2 class="mdl-grid demo-content mdl-card__title-text" style="color:white;">Available Balance</h2>
			<h2 class="mdl-grid demo-content" style="color:white;">200000.50</h2><br>
			<h2 class="mdl-grid demo-content mdl-card__title-text" style="color:white;">Total Deposit</h2>
			<h2 class="mdl-grid demo-content" style="color:white;">5000.25</h2>
			
			
		</div>
        <div class="mdl-grid demo-content">
			<div class="demo-charts mdl-color--white mdl-shadow--2dp mdl-cell mdl-cell--12-col mdl-grid">
			<div class="mdl-card__actions mdl-card--colored" style="background-color: #FFF;">
                <a class="mdl-js-ripple-effect mdl-color-text--amber-700"><h5 style="text-align:center;padding-bottom:20px;">ANNUAL RETURN RATE</h1> </a>
				<text></text>
            </div>
			<?php
			require("dbMainConnection.php");
			$sip = database_connection();
			$result = mysqli_query($sip , "SELECT * FROM portfolio,funds WHERE CID=".$_SESSION["cid"]." AND portfolio.FID=funds.FID");
			
			$total=0;
			$tunits=0;
			

			if (!empty($result) && mysqli_num_rows($result) > 0){
				while($item = mysqli_fetch_assoc($result)){
			?>
			<div fill="currentColor" class="demo-chart mdl-cell mdl-cell--4-col mdl-cell--3-col-desktop" style="padding-bottom:10px; text-align:center;">
              <text font-family="Roboto" style="font-size:80px;text-align:center;margin:10px 10px 10px 10px;" fill="#888" text-anchor="middle" dy="0.1"><?=$item['RETURN_RATE']?>%</tspan></text><br>
			  <text font-family="Roboto" style="font-size:20px;text-align:center;margin:10px 10px 10px 10px;" fill="#888" text-anchor="middle" dy="0.1"><?=$item['UNIT_NAV']?> Tk/unit</tspan></text><br>
			  <text font-family="Roboto" style="font-size:20px;text-align:center;margin:10px 10px 10px 10px;" fill="#888" text-anchor="middle" dy="0.1"><?=$item['UNITS']?> units</tspan></text><br>
			  <text font-family="Roboto" style="font-size:20px;text-align:center;margin:10px 10px 10px 10px;" fill="#888" text-anchor="middle" dy="0.1"><?=$item['UNITS']*$item['UNIT_NAV']?> Tk</tspan></text><br>
			  <text font-family="Roboto" style="font-size:20px;text-align:center;margin:10px 10px 10px 10px;" fill="#888" text-anchor="middle" dy="0.1"><?=$item['MUTUAL_FUND']?></tspan></text><br>
            </div>
			<?php
			$tunits=$tunits+$item['UNITS'];
			$total=$total+($item['UNITS']*$item['UNIT_NAV']);
			}
			}else{
				echo "<div style='text-align:center; font-size: 20px; padding: 30px;'>No scheme Added. Please add from the rounded button below</div>";
			}
			?>
			
          </div>
		  
		  <div class="demo-cards mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-grid mdl-grid--no-spacing">
            <div class="demo-updates mdl-card mdl-shadow--2dp mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--12-col-desktop" >
              <div class="mdl-card__title mdl-card--expand mdl-color--teal-300">
                <h2 class="mdl-card__title-text" style="font-size:80px;">1.2</h2>
              </div>
			  <div class="mdl-card__actions mdl-card--border">
                <a class="mdl-js-ripple-effect" style="float:right">YEARS PASSED </a>
              </div>
            </div>
		  </div>
          <div class="demo-cards mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-grid mdl-grid--no-spacing">
            <div class="demo-updates mdl-card mdl-shadow--2dp mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--12-col-desktop">
              <div class="mdl-card__title mdl-card--expand mdl-color--pink-700">
                <h2 class="mdl-card__title-text" style="font-size:80px"><?=$tunits?></h2>
              </div>
			  <div class="mdl-card__actions mdl-card--border">
                <a class="mdl-js-ripple-effect" style="float:right; ">TOTAL NUMBER OF UNITS</a>
              </div>
            </div>
		  </div>
          <div class="demo-cards mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-grid mdl-grid--no-spacing">
            <div class="demo-updates mdl-card mdl-shadow--2dp mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--12-col-desktop">
              <div class="mdl-card__title mdl-card--expand mdl-color--brown-600">
                <h2 class="mdl-card__title-text" style="font-size:80px"><?=$total?></h2>
              </div>
			  <div class="mdl-card__actions mdl-card--border">
                <a class="mdl-js-ripple-effect" style="float:right">TOTAL VALUE OF YOUR PORTFOLIO</a>
              </div>
            </div>
		  </div>
        </div>
      </main>
    </div>
      
      <a href="schemes.php" id="view-source" class="mdl-button mdl-js-button mdl-button--raised mdl-button--fab mdl-js-ripple-effect mdl-button--colored mdl-color--amber-700"><i class="material-icons">add</i></a>
	  <div class="mdl-tooltip" data-mdl-for="view-source">
		<strong>Add scheme</strong>
	  </div>
    <script defer src="mdl/material.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script type="text/javascript" src="script.js"></script>
	<script>
	if ('serviceWorker' in navigator) {
		navigator.serviceWorker.register('service-worker.js');
	}
	</script>
  </body>
</html>
