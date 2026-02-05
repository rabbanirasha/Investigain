<?php include 'header.php';?>

<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
.accordion {
    font-family: 'roboto',sans-serif;
	background-color: #00bcd4;
    color: #fff;
    cursor: pointer;
    padding: 18px;
    width: 100%;
    text-align: left;
    outline: none;
    font-size: 17px;
    transition: 0.4s;
	box-shadow: none;
	border: 0;
	box-shadow: none;
	border-radius: 0px;
}

.active, .accordion:hover {
    background-color: #00aabf;
}

.panel {
    padding: 0 18px;
    background-color: white;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.2s ease-out;
	width:100%;
}
</style>

<body>

<div class="mdl-grid demo-content mdl-cell--6-col" style="margin-top:20px;">
	<?php
	require("dbMainConnection.php");
	$sip = database_connection();
	$result = mysqli_query($sip , "SELECT * FROM portfolio,funds WHERE CID='".$_SESSION["cid"]."' AND portfolio.FID=funds.FID");
	

	if (!empty($result) && mysqli_num_rows($result) > 0){
		while($item = mysqli_fetch_assoc($result)){
	?>
	<button class="accordion"><?=$item['MUTUAL_FUND']?><i class="mdl-color-text--white material-icons" role="presentation" style="float:right;">keyboard_arrow_down</i></button>
	<div class="panel" style="margin: 2px 2px 2px 2px;">

		<div style="float:left">
			Registration Number<br>
			Units<br>
			Unit price (NAV)<br>
			Face Value<br>
			Instalment<br>
			Deposit till date<br>
			Scheme added on<br>
		</div>
		<div style="float:right;">
			<?=$item['REG']?><br>
			<?=$item['UNITS']?><br>
			<?=$item['UNIT_NAV']?><br>
			<?=$item['FACE']?><br>
			<?=$item['INSTALMENT']?><br>
			<?=$item['DEPOSIT']?><br>
			<?=$item['ADDED_ON']?><br>
		</div>
		
	</div>
	<?php
		}
	}else{
		echo "<div style='text-align:center; font-size: 20px; padding: 30px;'>No items found.</div>";
	}
	?>

	
</div>

<script>
var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
  acc[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var panel = this.nextElementSibling;
    if (panel.style.maxHeight){
      panel.style.maxHeight = null;
    } else {
      panel.style.maxHeight = panel.scrollHeight + "px";
    } 
  });
}
</script>

</body>
