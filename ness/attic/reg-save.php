<?php 
define('WP_USE_THEMES', true);
require_once( dirname(__FILE__) . '/../../../wp-load.php' );

if ( current_user_can('edit_posts') ) {
//	print_r($_GET);
	if ($_GET['action'] == 'Save') {
		$error = update_reg_database($_GET);
	} else if ($_GET['action'] == 'X'){
		$error = remove_reg($_GET['id']);
	}
	if (strlen($error) > 0){
?>
<html><script>var msg = "<?php echo $error ?>";function error(){alert(msg);}</script>
<body onload='error()'>
<div class="error"><?php echo $error ?></div>
<a href="/registration-data-dump">&lt;- Back to Registrations Admin page</a>
</body></html>
<?php 
	} else {
		wp_redirect( "/registration-data-dump"); 
	}
} else {
	wp_redirect( "/registration-data-dump" ); 
}
exit();
?>
