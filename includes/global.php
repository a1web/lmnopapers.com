<?php

include('helper.functions.php');
include('class.textile.php');

$textile = new Textile();

$site = new a1_site;
$page = new a1_page;

$site->name = "LMNOpapers";
$site->key = "lmnopapers";
$site->domain = "lmnopapers.com";

$site->logo = "/assets/images/lmnopapers-logo.gif";	// empty string yields textual name instead.
$site->tagline = "source for custom printed cards";
$site->title = "LMNO<span>papers</span>"; //TODO: May not be required if name used. $site->name

//Mailing Address
$site->streetaddress = "1670 Dallas Parkway";

//aka PlaceName
$site->city = "Dallas";

//State Acronym, aka Region code Always in CAPS, http://geotags.com/iso3166/countries.html and choose country
$site->state = "Texas";	
$site->state_abbreviation = "TX";	
$site->zipcode = "76248";

//http://www.iso.org/iso/country_codes/iso_3166_code_lists/english_country_names_and_code_elements.htm
$site->country_code = "US";	
$site->mailing_address = "$site->streetaddress, $site->city, $site->state_abbreviation $site->zipcode";
$site->phone = "214.555.1212";
$site->fax = "";

$site->keywords = "";
$site->description = "";

if($_SERVER["HTTP_HOST"] == "local.".$site->domain){
	$site->emailaddress = "webmaster@a1webconsulting.com";
}else{
	$site->emailaddress = "customerservice@".$site->domain;
}
$site->year_start = "";
$site->year_current = date("Y");

//server
$site->assets_directory = "";
$site->author = "goa1web.com";
$site->author_link = "http://www.goa1web.com/internet-marketing-for/printers/";
$site->emailaddress_webmaster = "webmaster@a1webconsulting.com";
$site->favicon = "http://www.lmnopapers.com/favicon.ico";
$site->theme = "";

//http://www.getlatlon.com/ or http://geocoder.us/
$site->latitude = 32.934519;
$site->longitude = -97.211382;

//http://www.iso.org/iso/english_country_names_and_code_elements
//MUST BE ALL CAPS
$site->country_code = "US";

//http://www.iso.org/iso/country_codes/background_on_iso_3166/iso_3166-2.htm
//must be all lowercase
$site->language_code = "en";

// SIC name http://www.naics.com/search.htm
$site->sic_code = 8111;
$site->sic_name = "Printing Company"; 	

//TODO: $site->
$google_analytics_id = "";
$google_maps_id = "";

//TODO: $site->
$recaptcha_private_key = "6Lcl8AkAAAAAAIy4VSn6C9aCBsBuRbl0kVwpd4VQ";
$recaptcha_public_key = "6Lcl8AkAAAAAAKJpeD1wfC_AG6veoW9LytiPr-CH";

//SMTP Server
$site->smtp_server = "smtp.emailsrvr.com";
$site->smtp_username = "no-reply@a1webconsulting.com";
$site->smtp_password = "wA5ubrAvad6h";
$site->smtp_port = "25";

//Database Server
$site->db_server = "sqlite";
$site->db_name = "db.sqlite";
$site->db_username = "";
$site->db_password = "";
//$site->create_database();

//Breadcrumbs
//TODO: $site->, or a breadcrumb class
$breadcrumb_knife = "&raquo;";

// custom
