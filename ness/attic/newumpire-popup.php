<?php 
/* Don't remove these lines. */

define('WP_USE_THEMES', true);
require_once( dirname(__FILE__) . '/../../../wp-load.php' );

if ( isset($_GET['season']) ) {
	$season = $_GET['season'];
} else {
	$season = get_latest_season();
}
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
	$umparray = get_ump_info_list($season);
	foreach ($umparray as $k){
		$unum = $k['number_pref'];
		$unamf = $k['name_first'];
		$unaml = $k['name_last'];
		$udob = $k['dob'];
		$ucity = $k['city']; 
		$ust = $k['state']; 
		$uph = $k['phone_eve']; 
		$uasa = $k['exp_asa']; 
		$unss = $k['exp_nss']; 
		$unhcs = $k['exp_nhcs']; 
		$usssa = $k['exp_usssa'];
		
?>
		<input type="hidden" name="uinfo_f<?php echo $unum?>" value="<?php echo $unamf?>" />
		<input type="hidden" name="uinfo_l<?php echo $unum?>" value="<?php echo $unaml?>" />

		<input type="hidden" name="uinfo_db<?php echo $unum?>" value="<?php echo $udob?>" />
		<input type="hidden" name="uinfo_ct<?php echo $unum?>" value="<?php echo $ucity?>" />
		<input type="hidden" name="uinfo_st<?php echo $unum?>" value="<?php echo $ust?>" />
		<input type="hidden" name="uinfo_ph<?php echo $unum?>" value="<?php echo $uph?>" />

		<input type="hidden" name="uinfo_as<?php echo $unum?>" value="<?php echo $uasa?>" />
		<input type="hidden" name="uinfo_ns<?php echo $unum?>" value="<?php echo $unss?>" />
		<input type="hidden" name="uinfo_nh<?php echo $unum?>" value="<?php echo $unhcs?>" />
		<input type="hidden" name="uinfo_us<?php echo $unum?>" value="<?php echo $usssa?>" />
<?php 
	}
?>


<div id="umpratingcard">
	<h2 align="center">Umpire Information</h2>
	<table id="umpinfo">
	<tr><td><label for="umpseason">Season:</label></td><td><input name="umpseason" type="text" size="2" value="<?php echo $season ?>"  onchange="clearNames()"/></td><td colspan="2" /></tr>
	<tr><td><label for="umpid">Umpire No.</label></td><td><input name="umpid" type="text" size="2" onchange="setinfo(this.value)"/></td>
		<td><label for="umpphone">Phone:</label></td><td><input name="umpphone" type="text" size="15" /> <span class="instruct">(xxxxxxxxxx)</span></td></tr>
	<tr><td><label for="umpfname">First Name:</label></td><td colspan="2" ><input name="umpfname" type="text" size="25" /></td></tr>
	<tr><td><label for="umplname">Last Name:</label></td><td colspan="2" ><input name="umplname" type="text" size="25" /></td></tr>
	<tr><td><label for="umpcity">Home Town:</label></td><td><input name="umpcity" type="text" size="20" /></td>
		<td><label for="umpstate">ST:</label></td><td><input name="umpstate" type="text" size="2" /></td></tr>
	<tr><td><label for="umpdob">DOB:</label></td><td colspan="2" ><input name="umpdob" type="text" size="25" /> <span class="instruct">(YYYY-MM-DD)</span></td></tr>
	<tr><td><label>Experience:</label></td><td colspan="3" >&nbsp;
		<label for="umpasa">ASA: </label><input name="umpasa" type="text" size="2" />&nbsp;
		<label for="umpnss">NSS: </label><input name="umpnss" type="text" size="2" />&nbsp;
		<label for="umpnhcs">NHCS: </label><input name="umpnhcs" type="text" size="2" />&nbsp;
		<label for="umpusssa">USSSA: </label><input name="umpusssa" type="text" size="2" />
	</td></tr>
	</table>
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
	var inputsjson = "{\"id\":"+formobj.elements["umpid"].value+
	 ",\"season\":\""+formobj.elements["umpseason"].value+
	 "\",\"phone\":\""+formobj.elements["umpphone"].value+
	 "\",\"fname\":\""+formobj.elements["umpfname"].value+
	 "\",\"lname\":\""+formobj.elements["umplname"].value+
	 "\",\"city\":\""+formobj.elements["umpcity"].value+
	 "\",\"st\":\""+formobj.elements["umpstate"].value+
	 "\",\"asa\":\""+formobj.elements["umpasa"].value+
	 "\",\"nss\":\""+formobj.elements["umpnss"].value+
	 "\",\"nhcs\":\""+formobj.elements["umpnhcs"].value+
	 "\",\"usssa\":\""+formobj.elements["umpusssa"].value+
	 "\",\"dob\":\""+formobj.elements["umpdob"].value+"\"}";
	var href = window.opener.location.href;
	var parts = href.split("?");
	href = parts[0];
	href += "?umpinputs='"+inputsjson+"'";
	window.opener.location.href=href;
	window.close();}
	
	function setinfo(num){ 
		var formobj = document.forms["umpform"]; 
		if(formobj["uinfo_f"+num]) {
			formobj.elements["umpfname"].value=formobj["uinfo_f"+num].value;
			formobj.elements["umplname"].value=formobj["uinfo_l"+num].value;

			formobj.elements["umpdob"].value=formobj["uinfo_db"+num].value;
			formobj.elements["umpcity"].value=formobj["uinfo_ct"+num].value;
			formobj.elements["umpstate"].value=formobj["uinfo_st"+num].value;
			formobj.elements["umpphone"].value=formobj["uinfo_ph"+num].value;
			
			formobj.elements["umpasa"].value=formobj["uinfo_as"+num].value;
			formobj.elements["umpnss"].value=formobj["uinfo_ns"+num].value;
			formobj.elements["umpnhcs"].value=formobj["uinfo_nh"+num].value;
			formobj.elements["umpusssa"].value=formobj["uinfo_us"+num].value;
		} else {
			formobj.elements["umpfname"].value=""; 
			formobj.elements["umplname"].value=""; 

			formobj.elements["umpdob"].value="";
			formobj.elements["umpcity"].value="";
			formobj.elements["umpstate"].value="";
			formobj.elements["umpphone"].value="";
			
			formobj.elements["umpasa"].value="";
			formobj.elements["umpnss"].value="";
			formobj.elements["umpnhcs"].value="";
			formobj.elements["umpusssa"].value="";
		}
	}
	function clearNames(){
		var formobj = document.forms["umpform"]; 
		var elems = document.forms["umpform"].elements;
		for (var i=0;i<elems.length;i++) {
			if (elems[i].name.indexOf("uinfo_")===0)
				elems[i].value="";
		}
	}
</script>
</body>
</html>
<?php 

?>
