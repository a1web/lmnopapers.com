<?php
set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
include "global.php";

header( 'Content-type: text/xml' );
// Compress output
if (substr_count($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip')) ob_start("ob_gzhandler"); else ob_start();


function make_sitemap_url($url){
	//$filename, $loc, $lastmod?, $priority
	$xml = "<url>";
	$xml .= "<loc>".$url['loc']."</loc>";
	
	// Read filedate, fyi - date is in GMT +00:00
	$xml .= "<lastmod>".gmdate(DATE_W3C, filemtime($url['filename']))."</lastmod>"; 
	//$xml .= $url['lastmod']
	$xml .= "<priority>".$url['priority']."</priority>";
	$xml .= "<changefreq>".$url['changefreq']."</changefreq>";
	$xml .= "</url>";
	
	return $xml;
}

function last_update($urlset){
	$most_recent_date = date('U', strtotime('2/2/1970'));

	foreach($urlset as $url){
		$filedate = date('U', filemtime($url['filename']));
		//echo gmdate(DATE_W3C, $filedate).", ".$filedate."<br />";
		if($filedate > $most_recent_date){ $most_recent_date = $filedate;	}
	}

	return $most_recent_date;
}

// http://www.sitemaps.org/protocol.php
// always, hourly, daily, weekly, monthly, yearly, never

//  top-level domain, no trailing slash
$domain = "http://www.".$site->domain;

$urlset = array(
		array("filename" => "index.php", "loc" => $domain."/", "priority" => 1.0, "changefreq" => "monthly"),
		array("filename" => "about.php", "loc" => $domain."/about/", "priority" => .5, "changefreq" => "monthly"),
		array("filename" => "services.php", "loc" => $domain."/services/", "priority" => .8, "changefreq" => "monthly"),
		array("filename" => "contact.php", "loc" => $domain."/contact/", "priority" => .3, "changefreq" => "yearly"),
		array("filename" => "map.php", "loc" => $domain."/map/", "priority" => .3, "changefreq" => "yearly"),
		array("filename" => "sitemap.php", "loc" => $domain."/sitemap/", "priority" => .2, "changefreq" => "monthly"),
		array("filename" => "privacy.php", "loc" => $domain."/privacy/", "priority" => .1, "changefreq" => "yearly"),
		array("filename" => "terms.php", "loc" => $domain."/terms/", "priority" => .1, "changefreq" => "yearly")
	);

$most_recent_date = last_update($urlset);
//echo "<hr />".gmdate("D, d M Y H:i:s", $most_recent_date)." GMT";

header("Last-Modified: ".gmdate("D, d M Y H:i:s", $most_recent_date)." GMT");

$xml = "<?xml version='1.0' encoding='UTF-8'?>";
$xml .= "<urlset xmlns='http://www.sitemaps.org/schemas/sitemap/0.9' xmlns:xsi='http://www.w3.org/2001/XMLSchema-instance' xsi:schemaLocation='http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd'>";

foreach($urlset as $url){
	$xml .= make_sitemap_url($url);
}

$xml .= "</urlset>";

echo $xml;