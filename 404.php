<?php 
set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
include "global.php";
	
$page->title = "Page Not Found - ".$site->name;
$page->description = "Page not found on $site->name.";
$page->id = "pagenotfoundpage";
$page->keywords = "page not found";
$page->add_stylesheet("/assets/styles/".$site->key.".css", "screen");

$msg = new a1_message;

$msg->from = "no-reply@a1webconsulting.com";
$msg->to = $site->emailaddress_webmaster;
$msg->subject = "Page not found.";

$msg->send(); 

?>
<?php $page->prolog(); ?>
<div id="top"><p class="phone"><strong>Schedule a Free Consultation:</strong> <?php echo $site->phone; ?></p></div>
<div id="header_container">
<?php $page->header(); ?>
</div>

<div id="content_container" class="colmask leftmenu">
	<div class="colright">
		<div class="col1wrap">
			<div id="content" class="col1">
		<h1>Page not found.</h1>
		<h2>Search</h2>
		<form method="get" action="http://www.google.com/search">
			<input type="text" name="q" size="31" maxlength="255" value="" />
			<input type="submit" value="Search" />
			<input type="hidden"  name="sitesearch" value="<?php echo $site->domain; ?>" checked="checked" />
		</form>
		<div class="breadcrumbs">
			<ol>
				<li><a href="/">Home</a> > </li>
				<li>Page Not Found</li>
			</ol>		
				</div>
				
			</div>
		</div>
		<div class="col2">
			<?php include "side-nav.php"; ?>
		</div>
	</div>
</div>

<div id="footer_container">	
<?php include "footer.php"; ?>
</div>
<?php $page->epilog(); ?>