<?php 
/* Don't remove these lines. */

define('WP_USE_THEMES', true);
require_once( dirname(__FILE__) . '/../../../wp-load.php' );
$id = $_GET['id'];
$teamid = $_GET['team'];
$season = $_GET['season'];
$nav = $_GET['nav'];

$args = "{$id},{$season},{$teamid}";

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
	$data = get_player_popup_data($id, $season, $teamid, true);
	$lname = trim($data['player']['name_last']);
	$fname = trim($data['player']['name_first']);
	$image = strtolower("{$lname}_{$fname}.jpg");
	$imgfile = ABSPATH . "images/players/{$image}";
	if ( ! file_exists($imgfile) )
		$image = "cameo.jpg";
	$emok = $data['player']['ok2pub_email']? 'checked' : '';
	$phok = $data['player']['ok2pub_ph']? 'checked' : '';
?>
<!-- <?php echo $imgfile ?> -->
<table><tr>
<td>
<div id="playercard">
<div id="playerimage">
 <img src="/ness/images/players/<?php echo $image ?>" alt="<?php echo $data['player']['name_first'] ?> <?php echo $data['player']['name_last'] ?>" />
 <div id="cardlogo" />
</div></div>
<div id="playername"><p><?php echo $data['player']['name_first'] ?> <?php echo $data['player']['name_last'] ?></p></div>
</td>

<td>
<form id="playereditform" name="playereditform" action="/ness/wp-content/themes/ness/player-popup.php" >
<div id="playercardback">
<input type="hidden" name="player_id" value="<?php echo $id ?>" />
<input type="hidden" name="season" value="<?php echo $season ?>" />
<input type="hidden" name="team" value="<?php echo $teamid ?>" />
<div id="playerstats">
	<table id="playerstatedit" cellspacing="0" >
	<tr><td>D.O.B.</td><td><input name='date_birth' size=10 type='text' value='<?php echo $data['player']['date_birth'] ?>' onchange="sav()" /> (yyyy-mm-dd)</td></tr>
	<tr><td>Address</td><td><input name='addr1' size=18 type='text' value='<?php echo $data['player']['addr1'] ?>' onchange="sav()" /></td></tr>
	<tr><td>City, ST</td><td><input name='city' size=18 type='text' value='<?php echo $data['player']['city'] ?>' onchange="sav()" />, <input name='state' size=2 type='text' value='<?php echo $data['player']['state'] ?>' onchange="sav()" /></td></tr>
	<tr><td>Positions</td><td><input name='position' size=10 type='text' value='<?php echo $data['player']['position'] ?>' onchange="sav()" /></td></tr>
	<tr><td>Email</td><td><input name='email' size=18 type='text' value='<?php echo $data['player']['email'] ?>' onchange="sav()" /> pub:<input name="ok2pub_email" type="checkbox" <?php echo $emok ?> onchange="sav()" /></td></tr>
	<tr><td>Phone (day)</td><td><input name='phone_day' size=10 type='text' value='<?php echo $data['player']['phone_day'] ?>' onchange="sav()" /> pub:<input name="ok2pub_ph" type="checkbox" <?php echo $phok ?> onchange="sav()" /></td></tr>
	<tr><td>Phone (eve)</td><td><input name='phone_eve' size=10 type='text' value='<?php echo $data['player']['phone_eve'] ?>' onchange="sav()" /></td></tr>
	<tr><td><div id="col1">Emer. Contact</div></td><td><input name='name_contact' size=10 type='text' value='<?php echo $data['player']['name_contact'] ?>' onchange="sav()" /></td></tr>
	<tr><td>Contact Ph.</td><td><input name='phone_contact' size=10 type='text' value='<?php echo $data['player']['phone_contact'] ?>' onchange="sav()" /></td></tr>
	<tr><td>Jersey No.</td><td><input name='number' size=2 type='text' value='<?php echo $data['player']['number_pref'] ?>' onchange="sav()" /></td></tr>
	</table>
</div>
<div id="playerstatbuttons">
	<input id="savebtn" type="submit" value="Save" disabled/>&nbsp;
	<input id="canbtn" type="button" value="Cancel" onclick=" javascript:popup('<?php echo $args ?>') " />
</div>
</div>
</form>
</td>
</tr></table>

<div id="closeplayer" ><strong><a href="javascript:window.close()">Close this window</a></strong></div>

<script type="text/javascript">
<!--
document.onkeypress = function esc(e) {	
	if(typeof(e) == "undefined") { e=event; }
	if (e.keyCode == 27) { self.close(); }
}
function sav(){document.getElementById("savebtn").disabled=false;}

function popup(args) {var argary = args.split(",");var url="/ness/wp-content/themes/ness/player-popup.php?id="+argary[0]+"&season="+argary[1]+"&team="+argary[2];
window.open(url,"Homepage","width=665,height=480,resizable=no,status=no,scrollbars=no");}

// -->
</script>
</body>
</html>

<?php 

?>
