<?php 
set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
include "global.php";

header( 'Content-type: text/plain' );
// File is too small to compress
//if (substr_count($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip')) ob_start("ob_gzhandler"); else ob_start();

$current_file = $_SERVER['DOCUMENT_ROOT'].$_SERVER["SCRIPT_NAME"];

header("Last-Modified: ".gmdate("D, d M Y H:i:s", filemtime($current_file))." GMT");

?>
User-Agent: *
Allow: /
Sitemap: http://www.<?php echo $site->domain; ?>/sitemap.xml