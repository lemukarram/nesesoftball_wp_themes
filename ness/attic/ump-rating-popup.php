<?php 
/* Don't remove these lines. */

define('WP_USE_THEMES', true);
require_once( dirname(__FILE__) . '/../../../wp-load.php' );
$gameid = $_GET['gameid'];
$teamid = $_GET['teamid'];
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
     <title><?php echo get_settings('blogname'); ?></title>
	<meta http-equiv="Content-Type" content="<?php bloginfo('html_type'); ?>; charset=<?php echo get_settings('blog_charset'); ?>" />
	<link rel="stylesheet" href="/ness/wp-content/themes/ness/umpcard.css" type="text/css" media="screen" />
</head>
<body id="umppopup">
<form method="post" id="umpform" action="javascript:onsubmit()" enctype="application/x-www-form-urlencoded">

<?php 
	$game = get_game($gameid);
	$umpire_num = get_umpire_num($game['umpire_id']);
	$umpname = get_umpire_name($umpire_num, $game['season']);
	$schedule = mysql2date( 'D M,d', $game['date_time'], false ) . " ";
	$schedule .= mysql2date( 'g:i a', $game['date_time'], false );
	$umparray = get_ump_list($game['season']);
	foreach ($umparray as $k){
		$unum = $k['number_pref'];
		$unam = $k['name_first']." ".$k['name_last'];
?>
		<input type="hidden" name="unam_<?php echo $unum?>" value="<?php echo $unam?>" />
<?php 
	}
?>
<div id="umpratingcard">
	<h2 align="center">Umpire Evaluation</h2>
	<h3 align="center">Game: <?php echo $game['home'] ?> vs. <?php echo $game['visitor'] ?> (<?php echo $schedule ?>)</h3>
	<table id="umpinfo">
	<tr><td><label for="umpnum">Umpire No.</label><input name="umpnum" type="text" size="2" value="<?php echo $umpire_num?>" onchange="setname(this.value)"></input></td>
		<td><label for="umpname">Name:</label><input name="umpname" id="umpname" type="text" size="45" value="<?php echo $umpname?>"></input></td></tr>
	<tr><td colspan="2">
	<hr/>
		<table id="umpratings">
			<thead><tr align="center"><th align="left">Umpire Accountabilities:</th><th width=80>Poor</th><th width=80>Fair</th><th width=80>Average</th><th width=80>Good</th><th width=80>Superior</th></tr></thead>
			<tbody><tr align="center"><td align="left">Timeliness to the game</td>
				<td><input type="radio" name="rtgtime" value="1"></input></td>
				<td><input type="radio" name="rtgtime" value="2"></input></td>
				<td><input type="radio" name="rtgtime" value="3"></input></td>
				<td><input type="radio" name="rtgtime" value="4"></input></td>
				<td><input type="radio" name="rtgtime" value="5"></input></td>
			</tr>
			<tr align="center"><td align="left">Knowledge of Senior Softball Rules</td>
				<td><input type="radio" name="rtgknow" value="1"></input></td>
				<td><input type="radio" name="rtgknow" value="2"></input></td>
				<td><input type="radio" name="rtgknow" value="3"></input></td>
				<td><input type="radio" name="rtgknow" value="4"></input></td>
				<td><input type="radio" name="rtgknow" value="5"></input></td>
			</tr>
			<tr align="center"><td align="left">Making the judgement calls</td>
				<td><input type="radio" name="rtgjudge" value="1"></input></td>
				<td><input type="radio" name="rtgjudge" value="2"></input></td>
				<td><input type="radio" name="rtgjudge" value="3"></input></td>
				<td><input type="radio" name="rtgjudge" value="4"></input></td>
				<td><input type="radio" name="rtgjudge" value="5"></input></td>
			</tr>
			<tr align="center"><td align="left">Hustle (from the plate to the base)</td>
				<td><input type="radio" name="rtghustle" value="1"></input></td>
				<td><input type="radio" name="rtghustle" value="2"></input></td>
				<td><input type="radio" name="rtghustle" value="3"></input></td>
				<td><input type="radio" name="rtghustle" value="4"></input></td>
				<td><input type="radio" name="rtghustle" value="5"></input></td>
			</tr>
			<tr align="center"><td align="left">Relationship w/ Managers/Players</td>
				<td><input type="radio" name="rtgrelate" value="1"></input></td>
				<td><input type="radio" name="rtgrelate" value="2"></input></td>
				<td><input type="radio" name="rtgrelate" value="3"></input></td>
				<td><input type="radio" name="rtgrelate" value="4"></input></td>
				<td><input type="radio" name="rtgrelate" value="5"></input></td>
			</tr>
			<tr align="center"><td align="left">Other (Describe)</td>
				<td><input type="radio" name="rtgother" value="1"></input></td>
				<td><input type="radio" name="rtgother" value="2"></input></td>
				<td><input type="radio" name="rtgother" value="3"></input></td>
				<td><input type="radio" name="rtgother" value="4"></input></td>
				<td><input type="radio" name="rtgother" value="5"></input></td>
			</tr>
		</tbody></table>	
	<hr/>
	</td></tr>
	<tr><td colspan="2"><label for="comments" style="display:block;">Comments:</label>
		<textarea name="comments" cols=78 rows=4 style="overflow:auto;"></textarea></td></tr></table>
	<div align="center">
		<table><tr>
			<td><input type="submit" value="Enter"/>&nbsp;</td>
			<td>&nbsp;<input type="button" onclick="window.close()" value="Cancel"/></td>
		</tr></table>
	</div>
</div>

</form>
<script type="text/javascript">function onsubmit(){
var formobj = document.forms["umpform"];
if (validate(formobj)){
	var inputsjson = "{\"number\":"+formobj.elements["umpnum"].value+
	 ",\"name\":\""+formobj.elements["umpname"].value+
	 "\",\"time\":"+getval(formobj.elements["rtgtime"])+
	 ",\"know\":"+getval(formobj.elements["rtgknow"])+
	 ",\"judge\":"+getval(formobj.elements["rtgjudge"])+
	 ",\"hustle\":"+getval(formobj.elements["rtghustle"])+
	 ",\"relate\":"+getval(formobj.elements["rtgrelate"])+
	 ",\"other\":"+getval(formobj.elements["rtgother"])+
	 ",\"comments\":\""+escape(fix(formobj.elements["comments"].value))+
	 "\",\"gameid\":<?php echo $gameid?>}";
	var href = window.opener.location.href;
	var parts = href.split("?");
	href = parts[0];
	var tidpos = parts[1].indexOf("teamid=")+7;
	var andpos = parts[1].indexOf("&", tidpos);
	andpos = andpos<0? parts[1].length : andpos;
	var teamid =parts[1].substr(tidpos, andpos-tidpos);
	href += "?teamid="+teamid+"&umpinputs='"+inputsjson+"'";
	window.opener.location.href=href;
	window.close();
} else {
	alert("Invalid Entry! Make sure you've entered the correct umpire number and full name.");
}
}
function validate (form){
	if (!form.elements["umpnum"].value.match(/^[1-9][0-9]?$/)){return false;}
	if (form.elements["umpname"].value.length < 5){return false;}
	var num = form.elements["umpnum"].value;
	if (form["unam_"+num].value != form.elements["umpname"].value){return false;}
	return true;
}
	function getval(radio){ for(var i=0; i<radio.length; i++){ if(radio[i].checked)return radio[i].value; }return 0;}
	function setname(num){ var formobj = document.forms["umpform"]; if(formobj["unam_"+num])formobj.elements["umpname"].value=formobj["unam_"+num].value;else formobj.elements["umpname"].value=""; }
	function fix(s){s=s.replace(/\"/,"&quot;");s=s.replace(/\'/,"&apos;");return s;}
</script>
</body>
</html>

<?php 

?>
