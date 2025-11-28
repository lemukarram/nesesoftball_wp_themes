<?php 
require( dirname(__FILE__) . '/../../../wp-load.php' );

if ( 'GET' != $_SERVER['REQUEST_METHOD'] ) {
	header('Allow: GET');
	header('HTTP/1.1 405 Method Not Allowed');
	header('Content-Type: text/plain');
	exit;
}

if ($_GET['l'] && $_GET['f'])
	echo get_playerIdsbynames_json($_GET['l'], $_GET['f']);
elseif ($_GET['l'])
	echo get_playerIdsbyname_json($_GET['l']);
?>
