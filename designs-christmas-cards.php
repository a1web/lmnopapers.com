<?php 
set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
include "global.php";
	
$page->title = "Christmas Cards - ".$site->name;
$page->description = "Christmas Cards $site->name.";
$page->id = "designspage";
$page->keywords = "christmas cards $site->name";
$page->add_stylesheet("/assets/styles/".$site->key.".css", "screen");

/*
//name, sku, image
$items = array(
 array("CH052V","ch52v","ch-052-5x7v.jpg"),
 array("CH052", "#","ch-052-5x7h.jpg"),
 array("CH065", "#","ch-065-5x7.jpg"),
 array("CH016", "#","ch-016-5x7.jpg"),
 array("CH053", "#", "ch-053-5x7.jpg"),
 array("CH001", "#", "ch-001-5x7.jpg"),
 array("CH063", "#", "ch-063-5x7.jpg"),
 array("CH014", "#", "ch-014-5x7.jpg"),
 array("CH067", "#", "ch-067-5x7.jpg"),
 array("CH059", "#", "ch-059-5x7.jpg"),
 array("CH002", "#", "ch-002-5x7.jpg")
// array("", "", ""),
)
*/

$skus = array(
81,82,
"52v",76,65,
69,59,
54,71,67,
63,64,
"46vp",2,35,
"52h",66,
"45",22,31,
16,1,
56,26,60,
51,53,
36,61,37,
7,27,
34,18,48,
3,28,
"43p","43b",68,
11,42,
"46vb",78,4,
17,25,
8,47,24,
10,70,
62,21,23,
20,"46hb",
19,32,15,
72,33,
14,12,29,
5,55,
49,40,58,
75,44,
41,50,57,
74,77,
73,39,6,
79,30,
13,38,9,
"8-4","6-4"
);
?>

<?php $page->prolog(); ?>
<div id="header_container">
<?php include "header.php"; ?>
</div>

<div id="content_container" class="colmask fullwidth">
	<div id="content" class="col1">
		<h1>Christmas Cards</h1>

<?php
/*
$i = 0;
foreach($items as $item){
	if($i % 5 == 0){ echo("<table class='grid'>\n\t<tr>\n");}
	//echo($i % 5);
	echo("\t\t<td><a href='".$item[1]."'><img src='/assets/images/cards/200/ch".$item[2]."' alt='' /></a></td>\n");
	if($i % 5 == 2){ echo("\t</tr>\n</table>\n<table class='grid'>\n\t<tr>\n");}
	if($i % 5 == 4){ echo("\t</tr>\n</table>\n");}
	
	$i++;
}
if($i % 5 != 5){ echo("\t</tr>\n</table>\n");}
*/

$i = 0;
foreach($skus as $sku){
	if($i % 5 == 0){ echo("<table class='grid'>\n\t<tr>\n");}
	echo("\t\t<td><a href='/products/ch".str_pad($sku, 3, "0", STR_PAD_LEFT)."'><img src='/assets/images/cards/200/ch".str_pad($sku, 3, "0", STR_PAD_LEFT).".jpg' alt='$sku' /></a></td>\n");
	if($i % 5 == 1){ echo("\t</tr>\n</table>\n<table class='grid'>\n\t<tr>\n");}
	if($i % 5 == 4){ echo("\t</tr>\n</table>\n");}	
	$i++;
}
if($i % 5 != 5){ echo("\t</tr>\n</table>\n");}

?>


<!--
		<table class="grid">
			<tr>
				<td><a href="/products/ch52v"><img src="/assets/images/cards/200/ch-052-5x7v.jpg" alt="" /></td>
				<td><a href=""><img src="/assets/images/cards/200/ch-052-5x7h.jpg" alt="" /></td>
				<td><a href=""><img src="/assets/images/cards/200/ch-065-5x7.jpg" alt="" /></td>
				<td><a href=""><img src="/assets/images/cards/200/ch-016-5x7.jpg" alt="" /></td>
			</tr>
		</table>
		<table class="grid">
			<tr>
				<td><a href=""><img src="/assets/images/cards/200/ch-053-5x7.jpg" alt="" /></td>
				<td><a href=""><img src="/assets/images/cards/200/ch-001-5x7.jpg" alt="" /></td>
				<td><a href=""><img src="/assets/images/cards/200/ch-063-5x7.jpg" alt="" /></td>
			</tr>
		</table>
		<table class="grid">
			<tr>
				<td><a href=""><img src="/assets/images/cards/200/ch-014-5x7.jpg" alt="" /></td>
				<td><a href=""><img src="/assets/images/cards/200/ch-067-5x7.jpg" alt="" /></td>
				<td><a href=""><img src="/assets/images/cards/200/ch-059-5x7.jpg" alt="" /></td>
				<td><a href=""><img src="/assets/images/cards/200/ch-002-5x7.jpg" alt="" /></td>
			</tr>
		</table>
-->
		<div class="breadcrumbs">
			<ol>
				<li><a href="/">Home</a> > </li>
				<li>Christmas Cards</li>
			</ol>		
		</div>
	</div>
</div>

<div id="footer_container">	
<?php include "footer.php"; ?>
</div>
<?php $page->epilog(); ?>