<?php 
set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
include "global.php";
	
$page->title = "CH52v - ".$site->name;
$page->description = "CH52v $site->name.";
$page->id = "aboutpage";
$page->keywords = "ch52v $site->name";
$page->add_stylesheet("/assets/styles/".$site->key.".css", "screen");
?>
<?php $page->prolog(); ?>
<div id="header_container">
<?php include "header.php"; ?>
</div>

<div id="content_container" class="colmask fullwidth">
	<div id="content" class="col1">
		<h1>CH52v</h1>
		<table>
			<tr>
				<td>
					<img src="/assets/images/cards/200/ch-052-5x7v.jpg" alt="" />
				</td>
				<td>
					<form method="post" action="/add-to-cart.php">
						<p>
							<label for="size">Choose the SIZE:</label>
							<select id="size">
								<option>5x7 Postcard</option>
								<option>4x9 Postcard</option>
								<option>8.5 x 11 letter</option>
								<option>12x18 Poster</option>
							</select>
						</p>
						<p>
							<label for="paper">Choose the PAPER:</label>
							<select id="paper">
								<option>Gloss</option>
								<option>Matte</option>
								<option>Super High-Gloss</option>
							</select>
						</p>
						<p>
							<label for="quantity">Enter the QUANTITY:</label>
							<select id="paper">
								<option>25</option>
								<option>50</option>
								<option>75</option>
								<option>100</option>
								<option>150</option>
								<option>250</option>
								<option>500</option>
								<option>750</option>
								<option>1000</option>
								<option>1500</option>
								<option>2500</option>
							</select>
						</p>
						<p>
							<label for="envelopes">Do you want ENVELOPES?</label>
							<select id="envelopes">
								<option>yes</option>
								<option>no</option>
							</select>
						</p>
						<p>
							<label for="text">Personalize your card:<br /><em>Our graphic designers will do the hard-work for you.</label><br />
							<textarea id="text" rows="5" cols="40"></textarea>
						</p>
						<button type="submit">Add to Cart</button>
					</form>
				</td>
			</tr>
		</table>
		<div class="breadcrumbs">
			<ol>
				<li><a href="/">Home</a> > </li>
				<li><a href="/products/">Products</a> > </li>
				<li>CH52v</li>
			</ol>		
		</div>
	</div>
</div>

<div id="footer_container">	
<?php include "footer.php"; ?>
</div>
<?php $page->epilog(); ?>