var default_content="";
var sessionid = "<?php echo $_SESSION['name']; ?>";

$(document).ready(function(){
	checkURL();
	$('nav div a').click(function (e){

		checkURL(this.hash);

	});
	default_content = $('#pageContent').html();
	
	
	setInterval("checkURL()",250);
});

var lasturl="";

function checkURL(hash)
{
	if(!hash) hash=window.location.hash;
	
	if(hash != lasturl)
	{
		lasturl=hash;
		
		if(hash=="")
		$('#pageContent').html(default_content);
		
		else
		//$('.mdl-layout__drawer').toggleClass('is-visible');
		loadPage(hash);
	}
}


function loadPage(url)
{
	url=url.replace('#page','');
	
	$.ajax({
		type: "POST",
		url: "load_page.php",
		data: 'page='+url + '&sessionid'+sessionid,
		dataType: "html",
		success: function(msg){
			if(parseInt(msg)!=0)
			{
				$('#pageContent').html(msg);
			}
		}
		
	});

}