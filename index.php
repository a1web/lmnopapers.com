<?php 
set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
require "global.php";

$page->title = "".$site->name;
$page->id = "homepage";
//$page->author = $site->author;
//$page->description = "";
//$page->keywords ="";
$page->add_stylesheet("/assets/styles/".$site->key.".css", "screen");


?>
<?php $page->prolog(); ?>
<div id="header_container">
<?php include "header.php"; ?>
</div>


<div id="content_container" class="colmask threecol">
	<div class="colmid">
		<div class="colleft">
			<div id="content" class="col1">
				<h1>Welcome to LMNO Papers</h1>
				<table class="grid">
					<tr>
						<td><a href="/designs/baby-announcements"><img src="/assets/images/cards/200/baby-home-page.jpg" alt="" /></a><h2><a href="/designs/baby-announcements">Baby Announcements</a></h2><a href="/designs/baby-announcements">Click Here to View &amp; Order</a></td>
						<td><a href="/designs/christmas-cards"><img src="/assets/images/cards/200/christmas-home-page.jpg" alt="" /></a><h2><a href="/designs/christmas-cards">Christmas Cards</a></h2><a href="/designs/christmas-cards">Click Here to View &amp; Order</a></td>
					</tr>
					<tr>
						<td><a href="/designs/graduation-announcements"><img src="/assets/images/cards/200/graduation-home-page.jpg" alt="" /></a><h2><a href="/designs/graduation-announcements">Graduation Announcements</a></h2><a href="/designs/graduation-announcements">Click Here to View &amp; Order</a></td>
						<td><a href="/designs/wedding-announcements"><img src="/assets/images/cards/200/wedding-home-page.jpg" alt="" /></a><h2><a href="/designs/wedding-announcements">Wedding Announcements</a></h2><a href="/designs/wedding-announcements">Click Here to View &amp; Order</a></td>
					</tr>
				</table>
			</div>
			<div class="col2">		
				<?php include "left-nav.php"; ?>
				<div id="starburst"><img src="/assets/images/starburst.png" alt="" /></div>
			</div>
			<div class="col3">
				<?php include "right-nav.php"; ?>
			</div>
		</div>
	</div>
</div>

<div id="footer_container">	
<?php include "footer.php"; ?>
</div>
<?php $page->epilog(); ?>