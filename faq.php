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
		<h1>Frequently-Asked Questions</h1>
<h2>The sample card that I like has one photo on it.
Can I add more photos?</h2>
<p>Yes. Just send the photos you'd like on the
card and we will make it work. Remember,
though, that the more photos you include, the
smaller they will be. We can email you a proof to
look at before we print.</p>
<h2>Can I change the font that is on the card that I like?</h2>
<p>Yes, just tell us the design number of the font that
you like better.</p>
<h2>Do I have to include a photo?</h2>
<p>No. We will redesign the card according to the text
that you provide us. We can email you a proof to look
at before we print.</p>
<h2>Can I change the colors on one of the designs?</h2>
<p>Yes. Just be very specific as to what colors you
would like to change and what you want to change
them to.</p>
<h2>I have a photo from my cell phone. Will it work?</h2>
<p>Cell phone pictures do not reproduce well. Photos
should be at least 5 megapixels, the larger the file, the
better the quality. The photos should come directly
from your camera – not through a viewing service.
"gif" files usually do not reproduce well either.</p>		

		<div class="breadcrumbs">
			<ol>
				<li><a href="/">Home</a> > </li>
				<li>FAQ</li>
			</ol>		
		</div>
	</div>
</div>

<div id="footer_container">	
<?php include "footer.php"; ?>
</div>
<?php $page->epilog(); ?>