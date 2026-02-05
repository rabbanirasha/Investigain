<?php include 'header.php';?>
		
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