<?php 
set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
include "global.php";
	
$page->title = "About - ".$site->name;
$page->description = "About $site->name.";
$page->id = "aboutpage";
$page->keywords = "about $site->name";
$page->add_stylesheet("/assets/styles/".$site->key.".css", "screen");
?>
<?php $page->prolog(); ?>
<div id="header_container">
<?php include "header.php"; ?>
</div>

<div id="content_container" class="colmask fullwidth">
	<div id="content" class="col1">
		<h1>Receipt & Instructions</h1>
		<p>After successfully charging the customer's credit card, the order would include instructions that show how to upload the photos and text.</p>

		<div class="breadcrumbs">
			<ol>
				<li><a href="/">Home</a> > </li>
				<li>Receipt</li>
			</ol>		
		</div>
	</div>
</div>

<div id="footer_container">	
<?php include "footer.php"; ?>
</div>
<?php $page->epilog(); ?>