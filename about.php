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
		<h1>About LMNOpapers</h1>
		
		<p><img src='http://www.jayroeprinting.com/assets/images/photos/jayroe-group-current.jpg' style="float:left; padding-right:1em;" /></p><p>LMNOpapers is the internet and graphic design division of Jayroe Litho, Inc. located in Dallas, Texas. We are a Christian company that has been family owned and operated since 1971. Let us continue our tradition of service and quality with you!</p><p>Feel free to contact us with any questions or concerns. We are here to serve you! customerservice@lmnopapers.com We also offer:<ol><li>custom graphic design</li><li>poster printing</li><li>four-color process offset printing</li><li>four-color process digitial printing</li></ol><ol><li>flyers, brochures, post cards, posters &amp; more!</li></ol></p><p>Specializing in:<ol><li>school directories and programs</li></ol></p>		<div class="breadcrumbs">

		<div class="breadcrumbs">
			<ol>
				<li><a href="/">Home</a> > </li>
				<li>About</li>
			</ol>		
		</div>
	</div>
</div>

<div id="footer_container">	
<?php include "footer.php"; ?>
</div>
<?php $page->epilog(); ?>