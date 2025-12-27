<?php 
set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
include "global.php";
	
$page->title = "Site Map for ".$site->name;
$page->description = "Site Map for $site->name.";
$page->id = "sitemappage";
$page->keywords = "sitemap";
$page->add_stylesheet("/assets/styles/".$site->key.".css", "screen");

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
		<h1>Sitemap for <?php echo h($site->name); ?></h1>
		<ul>
			<li><a href="/" title="">Home</a>
				<ul>
					<li><a href="/about/" title="">About</a></li>
					<li><a href="/services/" title="">Services</a></li>
					<li><a href="/contact/" title="">Contact</a></li>
					<li><a href="/map/" title="">Map</a></li>
					<li><a href="/privacy/" title="">Privacy</a></li>
					<li><a href="/sitemap/" title="">Sitemap</a></li>
					<li><a href="/terms/" title="">Terms</a></li>
				</ul>
			</li>
		</ul>
		<div class="breadcrumbs">
			<ol>
				<li><a href="/">Home</a> > </li>
				<li>Site Map</li>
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