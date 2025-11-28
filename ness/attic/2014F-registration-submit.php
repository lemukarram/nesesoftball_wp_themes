<?php
/**
 * Handles Registration Post to WordPress.
 * 
 * @package WordPress
 */

/** Sets up the WordPress Environment. */
require( dirname(__FILE__) . '/../../../wp-load.php' );


if ( 'POST' != $_SERVER['REQUEST_METHOD'] ) {
	header('Allow: POST');
	header('HTTP/1.1 405 Method Not Allowed');
	header('Content-Type: text/plain');
	exit;
}

$season = "2014F";
$new_reg_start_pid = 296;
$first_name = $_POST['RESULT_fname'];
$last_name = $_POST['RESULT_lname'];
$player_id = $_POST['RESULT_pid'];
$mgr_ok = $_POST['RESULT_mgr'];
$mon_games = $_POST['RESULT_monday'];
$wed_games = $_POST['RESULT_wednesday'];
$accepted = $_POST['RESULT_accept'];
$signature = $_POST['RESULT_sign'];
$signed = stripos($signature, $last_name);
if ($player_id > 0) {
  $is_new = $player_id > $new_reg_start_pid;
  if ($accepted > 0 && !($signed === false)) {
	$pid = get_player_id($first_name, $last_name);
	
	// in case "Name SR" or "Name JR" doesn't match
	if ($pid == 0 && strpos($last_name, " ")) {
		$lname = substr($last_name, 0, strpos($last_name, " "));
		$pid = get_player_id($first_name, $lname);
	}
	if ($pid == $player_id) {
		$team_id = $is_new? null : prev_team($player_id, $season);
		$pfields = compact('player_id','season','mgr_ok','team_id','mon_games','wed_games','is_new');
		$ok = add_return_registration($pfields)? "ok" : "no";
		
		$mgr = $mgr_ok == 1? "Yes" : "No";
		
		$message = 	"Express Registration received at NESeniorSoftball.com: [db: ".$ok."]\r\n".
					"Name: ".$first_name." ".$last_name."\r\n".
					"Will manage: ".$mgr."\r\n".
					"Mondays: ".$mon_games."\tWednesdays: ".$wed_games."\r\n".
					"Signed: ".$signature."\r\n".
					"(last tid: ".$team_id.")\r\n".
					"\r\n".
					"This is an automated email from NESeniorSoftball.com, do not reply.\r\n". 
					"Payment may still be pending.  If payment is made at PayPal, the transaction\r\n".
					"will be logged to NESeniorSoftball.com automatically.";
		$headers = "";
		$board_members = array("paul.wms@gmail.com", "rkunert1972@yahoo.com", 
			"dennissteinhauser@yahoo.com", "mtop@huntel.net",  "cegrubb@cox.net", "burgessd@cox.net", 
			"creatorron@aol.com", "gmangy46@aol.com", "mcopfer@abbnebraska.com"
		);		
		
		$sent = wp_mail($board_members, "NSS Express Registration", $message, $headers);
//		$sent = wp_mail("paul.wms@gmail.com", "NSS Express Registration", $message, $headers);
		
?>

<html>
<body>
<div id="thank"><h2>Thank You for registering with Express Registration!</h2></div>
<div>If you are a returning player that will be playing for the same team that you did last year, you may continue the online automated registration process by using the PayPal link below now to make your registration fee payment.  
If you will be entering the draft this season to play with a new team, you should not use this payment link since your fee will be different.</div>
<div>

<?php 
$registration_cutoff = "2014-08-09";
$cutoff_date = strtotime($registration_cutoff);

$todays_date = date("Y-m-d");
$today = strtotime($todays_date);

if ($today <= $cutoff_date) {?>
	<form action="https://www.paypal.com/cgi-bin/webscr" method="post"> 
	<input type="hidden" name="cmd" value="_s-xclick"> 
	<input type="hidden" name="hosted_button_id" value="AXF674W9ZPRCA"> 
	<table><tr><td><input type="hidden" name="on0" value="Player Category">Player Category</td></tr>
	<tr><td><select name="os0"><option value="Returning Player">Returning Player $65.00 USD</option></select> </td></tr> </table> 
	<input type="hidden" name="currency_code" value="USD"> 
	<input type="image" src="https://www.paypalobjects.com/en_US/i/btn/btn_buynowCC_LG.gif" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!"> 
	<img alt="" border="0" src="https://www.paypalobjects.com/en_US/i/scr/pixel.gif" width="1" height="1"> </form>
<?php } else {?>
	<form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top"> 
	<input type="hidden" name="cmd" value="_s-xclick"> 
	<input type="hidden" name="hosted_button_id" value="V7PSMC6JUT5KQ"> 
	<table> <tr><td><input type="hidden" name="on0" value="Player Category">Player Category</td></tr>
	<tr><td><select name="os0"><option value="Returning Players">Returning Players $90.00 USD</option></select> </td></tr> </table> 
	<input type="hidden" name="currency_code" value="USD"> 
	<input type="image" src="https://www.paypalobjects.com/en_US/i/btn/btn_buynowCC_LG.gif" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!"> 
	<img alt="" border="0" src="https://www.paypalobjects.com/en_US/i/scr/pixel.gif" width="1" height="1"> </form>
<?php }?>

</div>

<div>If you prefer to pay by check or cash, you may do so by submitting your payment to your team manager or one of our league officers.  Thank You.</div>
<div><a href="http://www.neseniorsoftball.com">Go Back to Web Site</a></div>
<hr>


</body>
</html>

<?php
	} else {
		?>
		<html>
		<body><h2>OOPS! that player serial number was not found or doesn't match the name you gave (<?php echo $first_name." ".$last_name?>). [Error=<?php echo $pid?>]</h2>
		<br/>
		<div>Use your browser back button to return to the form.</div>
		<div>(If you continue to get this error page, please copy the error message above and email it to <a href="mailto:paul.wms@gmail.com">the webmaster</a>.)</div>
		</body>
		</html>
		<?php
	}
  } else {
	?>
	<html>
	<body><h2>OOPS! Looks like you did not accept the release or forgot to sign!</h2>
	<br/>
	<div>Use your browser back button to return to the form.</div>
	</body>
	</html>
	<?php
  }
} else {
?>
<html>
<body><h2>OOPS! Are you trying to sneak one by me? Where's your player serial number?</h2>
<br/>
<div>Use your browser back button to return to the form.</div>
</body>
</html>
<?php
}
?>