<?php 
header( 'Content-type: text/x-vcard' );
set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
include "global.php";
?>
BEGIN:VCARD
ORG:<?php echo $site->name; ?>
ADR;WORK:;;<?php echo $site->streetaddress; ?>;<?php echo $site->city; ?>;<?php echo $site->state_abbreviation; ?>;<?php echo $site->zipcode; ?>;United States of America
LABEL;WORK;ENCODING=QUOTED-PRINTABLE:<?php echo $site->streetaddress; ?>=0D=0A<?php echo $site->city; ?>, <?php echo $site->state_abbreviation; ?> <?php echo $site->zipcode; ?>=0D=0AUnited States of America
TEL;WORK;VOICE:<?php echo $site->phone; ?>
EMAIL;PREF;INTERNET:info@<?php echo $site->domain; ?>
URL:http://www.<?php echo $site->domain; ?>
UID:http://www.<?php echo $site->domain; ?>/<?php echo $site->key; ?>.vcf
TZ:-0600
REV:20090615T131523
VERSION:2.1
END:VCARD