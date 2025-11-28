<?php 

define('WP_USE_THEMES', true);
require_once( dirname(__FILE__) . '/../../../wp-load.php' );

$id = $_GET['id'];
$season = $_GET['season'];
$nav = $_GET['nav'];

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
     <title><?php echo get_settings('blogname'); ?></title>

	<meta http-equiv="Content-Type" content="<?php bloginfo('html_type'); ?>; charset=<?php echo get_settings('blog_charset'); ?>" />
	<link rel="stylesheet" href="/ness/wp-content/themes/ness/playercard.css" type="text/css" media="screen" />
	<style type="text/css" media="screen">
		body { margin: 3px; }
	</style>

</head>
<body id="playerpopup">

<?php 

	$data = get_umpire_popup_data($id, $season);

	$image = $data['umpire']['photo_file'];
	$imgfile = ABSPATH . "images/players/{$image}";
	if ( !image || $image=='' || !file_exists($imgfile) ) {
		$lname = trim($data['umpire']['name_last']);
		$fname = trim($data['umpire']['name_first']);
		$image = strtolower("{$lname}_{$fname}.jpg");
		$imgfile = ABSPATH . "images/players/{$image}";
		if ( ! file_exists($imgfile) )
			$image = "umpire.jpg";
	}
	
?>
<!-- <?php echo $imgfile ?> -->
<table><tr>
<td>
<div id="playercard">
<div id="playerimage">
 <img height="327px" src="/ness/images/players/<?php echo $image ?>" alt="<?php echo $data['umpire']['name_first'] ?> <?php echo $data['umpire']['name_last'] ?>" />
 <div id="cardlogo" />
</div>
</div>
<div id="playername"><p><?php echo $data['umpire']['name_first'] ?> <?php echo $data['umpire']['name_last'] ?></p></div>
</td>
</tr></table>

<div id="closeumpire" ><strong><a href="javascript:window.close()">Close this window</a></strong></div>

<script type="text/javascript">
<!--
document.onkeypress = function esc(e) {	
	if(typeof(e) == "undefined") { e=event; }
	if (e.keyCode == 27) { self.close(); }
}
// -->
</script>
</body>
</html>

<?php 

?>
