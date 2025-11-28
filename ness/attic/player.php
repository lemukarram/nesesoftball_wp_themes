<?php 
require( dirname(__FILE__) . '/../../../wp-load.php' );

if ( 'GET' != $_SERVER['REQUEST_METHOD'] ) {
	header('Allow: GET');
	header('HTTP/1.1 405 Method Not Allowed');
	header('Content-Type: text/plain');
	exit;
}

if ($_GET['p'])
	echo get_playerbyid_json($_GET['p']); 
else if ($_GET['l'])
	echo get_playerbyname_json($_GET['l'], $_GET['f'], $_GET['s']);
?>
