<?php

class a1_page{

	var $title = "";
	var $description = "";
	var $keywords = "";
	var $id = "";
	var $class = "";
	var $last_modified_date = "";
	
	private $javascripts;
	private $stylesheets;
	
	function add_javascript($url){
		$this->javascripts[] = $url;
	}
	
	function add_stylesheet($url, $media){
		//print_r($url);
		$this->stylesheets[] = array( "url" => $url, "media" => $media );
	}
	
	function prolog(){
		global $site;

		//TODO: Disable caching on demand
		//header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1

		//TODO: Set the expiration based on sitemap changefreq value e.g. weekly filetime + 7 days OR current date +7 days? when already exceeded date. Perhaps multiple of change freq.
		//header("Expires: " . gmdate("D, d M Y H:i:s") . " GMT"); //format is Sat, 26 Jul 1997 05:00:00 GMT

		//TODO: Allow script to set this date if page is data-driven. Default value is current script last modified date.
		
		//die("Last-Modified: ".$this->last_modified_date);
		//if(!empty($this->last_modified_date)){ header("Last-Modified: ".$this->last_modified_date); }

		//TODO: gzip compression
		//header('Content-Encoding: gzip');
		//if (substr_count($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip')) ob_start("ob_gzhandler"); else ob_start();

		echo "<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'>";
		echo "<html xmlns='http://www.w3.org/1999/xhtml' xml:lang='$site->language_code' lang='$site->language_code'>";
		echo "<head>";
		echo "<title>".h($this->title)."</title>";

		//TODO: dynamically add meta
		echo "<meta http-equiv='content-type' content='text/html; charset=utf-8' />";
		echo "<meta http-equiv='content-language' content='$site->language_code-$site->country_code' />";
		if(!empty($this->description)){ echo "<meta name='description' content='".h($this->description)."' />"; }
		if(!empty($this->keywords)){ echo "<meta name='keywords' content='".h($this->keywords)."' />"; }
		if(!empty($this->author)){ echo "<meta name='author' content='$site->author' />"; }
		echo "<meta name='copyright' content='&copy;2005 A1 Web Consulting' />";
		echo "<link rel='shortcut icon' href='http://www.$site->author/favicon.ico' type='image/x-icon' />";

		//TODO: dynamically add stylesheets
		//TODO: detect presence of browser-specific stylesheet and load automatically
		//echo "<link type='text/css' rel='Stylesheet' href='http://www.$site->author/assets/themes/$site->themes/styles/global.css' />";
		//echo "<link type='text/css' media='print' rel='Stylesheet' href='http://www.$site->author/assets/themes/$site->theme/styles/global-print.css' />";
		//old if(!empty($site->theme)){ $this->stylesheets[] = array("url"=>"http://themes.$site->author/$site->theme/global.css", "media"=>""); }
		if(!empty($site->theme)){ array_unshift($this->stylesheets, array("url"=>"http://themes.$site->author/$site->theme/global.css", "media"=>"")); }
		//print_r($this->stylesheets);
		foreach($this->stylesheets as $stylesheet){
			//print_r($stylesheet['url']);
			//echo "<script type='text/javascript' src='$url'></script>";
			echo "<link type='text/css' rel='Stylesheet' href='".$stylesheet['url']."'";
			if(!empty($stylesheet['media'])){ echo " media='".$stylesheet['media']."'"; }
			echo " />";
		}
		
		//http://dublincore.org/documents/dcmi-terms/
		if(!empty($site->sic_name)){ echo "<meta name='DC.title' content='$site->sic_name' />"; }
		
		//http://andrew.triumf.ca/coverage/dc_coverage_ad.html
		//TODO: not clear of the content; echo "<meta name='DC.coverage' content='World' />";
		
		//http://geotags.com/geo/geotags2.html
		echo "<meta name='geo.country' content='$site->country_code' />";
		echo "<meta name='geo.region' content='$site->country_code-$site->state_abbreviation' />";
		echo "<meta name='geo.placename' content='$site->city' />";

		//TODO: dynamically add scripts
		//echo "<script type='text/javascript' src='http://ajax.googleapis.com/ajax/libs/jquery/1.3/jquery.min.js'></script>";
		//echo "<script type='text/javascript' src='http://www.$site->author/assets/themes/$site->themes/scripts/global.js'></script>";
		if(!empty($site->theme)){ $this->javascripts[] = "http://themes.$site->author/$site->theme/global.js"; }
		foreach($this->javascripts as $url){
			echo "<script type='text/javascript' src='".htmlspecialchars($url)."'></script>";
		}

		echo "</head>";

		// Handle specifics to body tag
		echo "<body";
		if(!empty($this->id)){ echo " id='$this->id'"; }
		if(!empty($this->class)){ echo " class='$this->class'"; }
		echo ">";
		
		echo "<div id='wrapper_container'>";
		echo "<div id='wrapper'>";
	}

	function epilog(){
		global $site;
		
		echo "</div>"; // wrapper_container
		echo "</div>"; // wrapper
		if(!empty($site->google_analytics_id)){google_analytics();}
		echo "</body></html>";
	}

	function header(){
		global $site;
		
		echo "<div id='header'>";
		
		// render logo or text
		echo "<p class='logo'><a href='/' title='".h($site->name)."'>";
		if(!empty($site->logo)){
			echo "<img src='$site->logo' alt='".h($site->name)."' />";
		} else {
			echo $site->title;
		}
		echo "</a></p>";
		if(!empty($site->tagline)){echo "<p class='tagline'>$site->tagline</p>";}
		echo "</div>";
		$this->topnav();
	}
	
	function topnav(){
		global $site;
		
		// TODO: Read top-nav array, or sitemap array
		echo "<div id='top-nav'>";
		echo "<ul class='piped'>";
		echo "<li class='alpha'><a href='/about/' title='About ".h($site->name)."'>About</a></li>";
		echo "<li><a href='/services/' title='Services of ".h($site->name)."'>Services</a></li>";
		echo "<li class='omega'><a href='/contact/' title='Contact ".h($site->name)."'>Contact</a></li>";
		echo "</ul>";
		echo "</div>";
	}
		
	function breadcrumbs($links){
		global $site;
		
		// $links is an array of breadcrumb (url,title,name)
		$str = "<div class='breadcrumbs'><ol>";
		$counter = 0;
		
		foreach($links as $link) {
			//$link->url
			//$link->name
			//$link->title
			
			if($counter == 0){
				$str .= "<li class='alpha'><a href='$link->url' title='".h($link->title)."'>".h($link->name)."</a></li></li>";
			} elseif($counter == count($links)){
				$str .= "<li class='omega'>".h($link->name)."</li>";
			} else {
				$str .= "<li><a href='$link->url' title='".h($link->title)."'>".h($link->name)."</a></li>";
			}
			$counter += 1;
		}
		
		$str .= "</ol></div>";
		echo($str);
	}

	function google_analytics(){
		global $site;

		if(!empty($this->google_analytics_id)){
			// TODO: detect SSL
			echo "<script type='text/javascript' src='http://www.google-analytics.com/ga.js'></script>";
			echo "<script type='text/javascript'>";
			echo "var pageTracker=_gat._getTracker('$this->google_analytics_id');";
			echo "pageTracker._trackPageview();";
			echo "</script>";
		}
	}

	function legalinfo(){
		global $site;

		//site credit
		echo "<a class='sitecredit' href='$site->author_link' title='".$site->sic_name." Website by ".$site->author."'>".$site->sic_name." web design</a>";

		//legal
		//copyright
		//echo "<div class='legal'>";
		echo "<p class='copyright'>&copy;";
		if(!empty($site->year_start)){ echo "$site->year_start-"; }
		echo $site->year_current;
		echo " <a href='http://www.".h($site->domain)."/' title='".h($site->name)."'>".h($site->name)."</a> -  All Rights Reserved.</p>";
		//if(!empty($site->mailing_address)){ echo "<p class='mailing_address'>".h($site->mailing_address)." $site->phone</p>"; }
		//echo "</div>";
	}

  function __construct() {
		$this->javascripts = array();
		$this->stylesheets = array();
		
		// Currently executing script
		$current_file = $_SERVER['DOCUMENT_ROOT'].$_SERVER["SCRIPT_NAME"];

		// set default time to that of the currently executing script		
		$this->last_modified_date = gmdate("D, d M Y H:i:s", filemtime($current_file))." GMT";
  }

}

class a1_site{

	var $name = "";
	var $key = "";
	var $domain = "";
	var $description = "";
	var $keywords = "";

	// typically header info
	var $logo = "";
	var $tagline = "";
	var $title = "";
	
	var $phone = "";

	var $streetaddress = "";

	//aka PlaceName
	var $city = "";

	//State Acronym, aka Region code Always in CAPS, http://geotags.com/iso3166/countries.html and choose country
	var $state_abbreviation = "";	
	var $zipcode = "";

	//http://www.iso.org/iso/english_country_names_and_code_elements
	//http://www.iso.org/iso/country_codes/iso_3166_code_lists/english_country_names_and_code_elements.htm
	//MUST BE ALL CAPS
	var $country_code = "US";

	//http://www.getlatlon.com/
	var $latitude = 0;
	var $longitude = 0;

	var $emailaddress = "webmaster@a1webconsulting.com";

	var $year_start = "";
	var $year_current = "";

	//server
	var $assets_directory = "";
	var $author = "goa1web.com";
	var $author_link = "http://www.goa1web.com/";
	
	var $emailaddress_webmaster = "webmaster@a1webconsulting.com";
	var $favicon = "http://www.goa1web.com/favicon.ico";
	var $theme = "";

	//http://www.iso.org/iso/country_codes/background_on_iso_3166/iso_3166-2.htm
	//must be all lowercase
	var $language_code = "en";

	// SIC name http://www.naics.com/search.htm
	var $sic_code = "";
	var $sic_name = ""; 	

	var $smtp_server = "";
	var $smtp_username = "";
	var $smtp_password = "";
	var $smtp_port = "25";
	
	//var $dbh;
	var $db_server = "";
	var $db_name = "";
	var $db_username = "";
	var $db_password = "";

	// TODO: still under consideration
	// character(s) that separate the title from the name
	var $title_knife = " &curren; ";
	//pre, post,
	var $title_prefix = ""; 	
	var $title_suffix = ""; 	

	function mailing_address(){
		return "$this->street_address, $this->city, $this->state_abbreviation $this->zipcode";
	}

	function sendmail($from, $to, $subject, $body){
		
		include('Mail.php'); // FYI - Mail.php is part of PEAR

		$smtp = Mail::factory('smtp',
			array (
				'host' => $this->smtp_server,
				'port' => $this->smtp_port,
				'auth' => true,
				'username' => $this->smtp_username,
				'password' => $this->smtp_password)
			);

		$headers = array( 
			"From" => $from,
			"To" => $to,
			"Subject" => "$this->domain: $subject",
			"MIME-Version" => "1.0",
			"Content-type" => "text/html; charset=iso-8859-1"
		);

		$mail = $smtp->send($to, $headers, $body);
		
		if (PEAR::isError($mail)) { echo("<p>".$mail->getMessage()."</p>"); }
	}

	function get_database_handle(){
		$dbh = "";
		if($this->db_server == "sqlite"){
			try {
				$dbh = new PDO("sqlite:$this->db_name"); 
			}	catch(PDOException $e){ 
				die($e->getMessage()); 
			}
		}
		
		return $dbh;
	}
	
  function __construct() {
		$this->year_current = date("Y");
		//$this->database_handle = 
		//$this->get_database_handle();
		//$this->author_link = "http://www.".$this->author;
  }
}

class a1_message{
	var $from = "";
	var $to = "";
	var $subject = "";
	var $body = "";
	var $body_footer = "";
	var $_cycle_counter = 0;
	
	function add_key_value_pair($key, $value){
		// make HTML-friendly
		$value = nl2br($value);
		$value = str_replace("\t",'&nbsp;&nbsp;&nbsp;', $value);
		$this->body .= "<tr class='".$this->_cycle("even","")."'><td>$key</b>:</td><td>$value</td></tr>\n";
	}
	
	function add_key_value_pair_to_footer($key, $value){
		$this->body_footer .= "<tr class='".$this->_cycle("even","")."'><td>$key</b>:</td><td>$value</td></tr>\n";
	}
	
	function _cycle($var1, $var2){
		$this->_cycle_counter += 1;
		return ($this->_cycle_counter % 2 == 0) ? $var1 : $var2;
	}
	
	function send(){
		global $site;

		$site->sendmail($this->from, $this->to, $this->subject, $this->to_s());
		
		// todo: save to db
		//$dbh = $site->get_database_handle();
		
		// detect if table exists
		// $query = sqlite_query($db, "SELECT name FROM sqlite_master WHERE type='table' and name='the_table_Im_looking_for'");
		// $db->exec("CREATE TABLE zodiac (id INT UNSIGNED NOT NULL PRIMARY KEY(id))");

		// Save data
		//$sql = "INSERT INTO messages([from], [to], subject, body, ip_address, created) VALUES (?, ?, ?, ?, ?, ?);";
		//$sth = $dbh->prepare($sql);
		//$sth->execute(array($this->from, $this->to, $this->subject, $this->body, $_SERVER['REMOTE_ADDR'], gmdate("YmdHisu", time())));
	}

	function to_s(){
		return "<style type='text/css'>td {vertical-align:top;} tr.even{ background: #eef; } tfoot{border-top: solid #00f;} img{border:0;}</style><table>".$this->body."</table><hr /><table>".$this->body_footer."</table>";
	}


	function __construct() {
		$this->body = "";

		$geolocation_icon = "<img src='data:image/gif;base64,R0lGODlhEAAQALMAAKOjo3h4eExMTIWFhefn55OTk9fX1zAwMGVlZbKysv///7q6usLCwsvLyxEREfn5+SH5BAAAAAAALAAAAAAQABAAAASXUMn5DJkYs8VASEWSKc+SBIFQIA5yPNggI0FRHPgxTMU3JAAAAtAjCBCSFEJmEjpwBYHCMLgFBgZBa/A8JAwMwWA41jq6uASDNjgEzU+WAEBoDAKOuYKAEOCeBgoMAUIIDA9GBQAHAQcSCwUDBAkNHiocCQgwCoYBCw02HgcsGA9fDQapCQseD5sTCV8GDQwgI6UEBK8TEQA7' alt='Geo-Location' />";
		$trustedsource_icon = "<img src='data:image/gif;base64,R0lGODlhEAAQANU/ALQMN64KNqkFNJwILeHByeTk5IGBgbREYsyElszBxaEDMdMSRaUFNK8KNdjY2b+/wGlqbMEOPrhwg6FAWcxWd6oJNLULOaeoqawNN7EjTbwNO9ESRNk+Z+eywboOOssQQp4HLqwUQd5cfqwYP52dncAaSMgdS7W1tsNYc6kKMvv7+5QHKZUJLNCircxLbeeIovr5+aWlpbEIOLI1VrEOOaUMMvr6+okGJuqzwn+AgPLz8u3P2F1eYEFBQf///////yH5BAEAAD8ALAAAAAAQABAAAAawwEduyOP1jr3iMPeAFAq+qHT6hPB2iokEh9vtuJKJYlf0KSKB2WFUORwCGoXP6GMsFlFEJRr5CHxHdQsbUQQ3US4Rf0kOFB8cUghRKAAUDjwGMTgRIj4EPjafCA04FwY/PToyLz6HMIctFjo9Pz88CRkdrT4qhwQmCTy1qDsMGB41LAM3NDu0w5g7AgApAysNOwbCw6gnOgwgA7IJz9yoJDohJTon5ea2PVFJ7+9G9EEAOw==' alt='McAfee TrustedSource Threat Level' />";

		$requested_url = "http://".$_SERVER["HTTP_HOST"].$_SERVER['REQUEST_URI'];
		$this->add_key_value_pair_to_footer("URL", "<a href='$requested_url'>$requested_url</a>");
		if( isset($_SERVER['HTTP_REFERER'])){ $this->add_key_value_pair_to_footer("Referrer", "<a href='".$_SERVER['HTTP_REFERER']."'>".$_SERVER['HTTP_REFERER']."</a>"); }
			else{ $this->add_key_value_pair_to_footer("Referrer","none or not provided"); }
		$this->add_key_value_pair_to_footer("IP Address", $_SERVER['REMOTE_ADDR']."&nbsp;<a href='http://www.geo-location.com/cgi-bin/index.cgi?s=".$_SERVER['REMOTE_ADDR']."' title='Geo-Location'>".$geolocation_icon."</a>&nbsp;\n<a href='http://www.trustedsource.org/TS?do=feedback&subdo=query&q=".$_SERVER['REMOTE_ADDR']."' title='McAfee TrustedSource Threat Level'>".$trustedsource_icon."</a>");
		$this->add_key_value_pair_to_footer("Browser", $_SERVER['HTTP_USER_AGENT']);
	}
}

// Common
function h($str){
	return str_replace("'", "&rsquo;", htmlspecialchars($str));
}
