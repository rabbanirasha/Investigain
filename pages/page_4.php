<?php include 'header.php';?>
	<link href="https://fonts.googleapis.com/css?family=Patua+One" rel="stylesheet">
	<style>
	#main-heading {
		text-align: center;
		font-size: 40px;

	}

	#append{
		margin-top: 2em;
	}

	.btn {
		margin-right:4rem;
	}
	</style>
	<body>
	<div class="container">
			<div class="row">
		  <h2 style="color:#00bcd4;font-family: 'Patua One'" id="main-heading">Return Predictor</h2>
		  <div style="background:#fafafa;min-height: 90vh;height: auto !important;height: 90vh;">
				<div class="mdl-grid mdl-cell--2-col" style="margin-top: 5rem">
					
					<form action="" method="">
						<div class="form-group mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
							<label class="mdl-textfield__label" for="principal">Balance of Fund</label>
							<input class="form-control mdl-textfield__input" id="principal" type="text">
						</div>
						<br>
						<div class="form-group mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
							<label class="mdl-textfield__label" for="years">Tenure</label>
							<input class="form-control mdl-textfield__input" id="years" type="text">
						</div>
						<br>
						<div class="form-group mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
							<label class="mdl-textfield__label" for="int-rate">Annual Return Rate</label>
							<input class="form-control mdl-textfield__input" id="int-rate" type="text">
						</div>
					<br>
					<br>
						<div class="calc mdl-grid mdl-cell--12-col" style="text-align:center">
							<div id="button" style="text-align:center; margin-bottom:15px;margin-left:5px;"><button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent mdl-color--amber-700 mdl-color-text--white">Predict</button></div>
							<div id="clear"style="text-align:center; margin-bottom:15px;margin-left:5px;"><button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent mdl-color--amber-700 mdl-color-text--white">Clear</button></div>
						</div>
					<br>
					<br>
						<div>
						<h2  id="append"></h2>
						</div>	
					</form>
				</div>
			</div>
			</div>
		</div>
	
	<script>
	$(document).ready(function(){

	$("#button").click(function(event){
			event.preventDefault();
			var $principal = parseInt($("#principal").val());
			var $years = parseInt($("#years").val());
			var $intrate = parseFloat(($("#int-rate").val())/100);
			var $ansfinal = parseFloat(10*($principal * (Math.pow((1 + $intrate),($years))))).toFixed(2);
			$("<div>").append($ansfinal).appendTo('#append');
			$("<div>").append("taka").appendTo('#append');
		}); 

	$("#clear").click(function(event){
			event.preventDefault();
			$("#append").empty();
	});

	});
	</script>
	</body>
		