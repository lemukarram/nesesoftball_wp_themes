<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Frameset//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=Cp1252">
<title>NESS Unit Tests</title>
</head>
<body>

<?php 
/** Loads the WordPress Environment and Template */
require('../../../wp-blog-header.php');

$remote = $_SERVER['REMOTE_ADDR'];
$cookies = urldecode($_SERVER['HTTP_COOKIE']);
$cookieList = str_replace(";", "\r\n", $cookies);
?>
<p><?php echo 'Current PHP version: ' . phpversion(); ?></p>
<p><?php echo 'Current WP version: ' . $wp_version; ?></p>

<br>
<p>count_user_posts($userid): <?php echo print_r(count_user_posts(1), true); ?> </p>

<p>get_latest_season(): <?php echo print_r(get_latest_season(), true); ?> </p>

<p>call get_team_id(get_team_name(23), "2011F"): <?php echo get_team_id(get_team_name(23), "2011F")?></p>

<p>call get_team_name(<?php echo get_team_id(get_team_name(23), "2011F")?>): <?php echo get_team_name(get_team_id(get_team_name(23), "2011F"))?></p>
<!--   -->

<p>call fixteams() : <?php echo fixteams() ?></p> 
<p>call prev_team(142, "2015F"): <?php echo prev_team(142, "2015F")?></p>
<p>call is_registered(142, "2016S"): <?php echo is_registered(142, "2016S")?></p>
<?php echo do_shortcode("[teamtable season='2016F' style='none']"); ?>
			</body>
</html>