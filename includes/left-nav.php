<?php
function seo_slug($url){
	$str = strtolower($url);
	$str = str_replace("'","",$str);
	$str = str_replace("’","",$str);
	$str = str_replace(" ","-",$str);
	$str = str_replace("--","-",$str);
	$str = str_replace("--","-",$str);
	return $str;
}

$side_nav_links = array(
	"Everyday Post card Designs",
	"Animals - Wildlife - Veterinarians",
	"Anniversary",
	"Baby Announcements",
	"Baby Showers",
	"Birthday",
	"Business Cards",
	"Cars - Automotive",
	"Christmas Cards",
	"Christmas Parties",
	"Dentist",
	"Doctors",
	"Easter - Flowers - Spring",
	"Family",
	"Graduation Announcements",
	"Graduation Parties",
	"Halloween",
	"Homes - Real Estate",
	"Kids",
	"Musical - Sock Hop - Disco",
	"New Years",
	"Note Cards - Thank You Cards",
	"Patriotic - 4th of July- President's Day",
	"Religion",
	"Scenery- Nature",
	"School - Spirit Items",
	"Sports",
	"St. Patrick's Day",
	"Summer - Swimming - Water",
	"Thank You Cards",
	"Thanksgiving - Fall",
	"Valentines Day - Love - Romance - Hearts",
	"Wedding Save the Date",
	"Wedding Showers",
	"Wedding Invitations"
);
?>
<div class="left-nav blue-nav">
<h2>VIEW DESIGNS HERE:</h2>
<ul>
<?php
foreach($side_nav_links as $title){
	echo("<li><a href='/designs/".seo_slug($title)."'>$title</a></li>");
}
?>
</ul>
</div>