<?php
/**
 * Handles Registration Post to WordPress.
 * 
 * @package WordPress
 */

/** Sets up the WordPress Environment. */
require( dirname(__FILE__) . '/../../../wp-load.php' );

$testing = false;
$remote = $_SERVER['REMOTE_ADDR'];
$cookies = urldecode($_SERVER['HTTP_COOKIE']);
$cookieList = str_replace(";", "\r\n", $cookies);

if ( 'POST' != $_SERVER['REQUEST_METHOD'] ) {
	header('Allow: POST');
	header('HTTP/1.1 405 Method Not Allowed');
	header('Content-Type: text/plain');
	exit;
} else {
	$player_fields = array();
	$reg_fields = array();
	foreach($_POST as $name => $value ){
		if ( substr($name, 0, 2) === "p_" ){
			$player_fields[substr($name, 2)] = $value;
		}
		if ( substr($name, 0, 2) === "r_" ){
			$reg_fields[substr($name, 2)] = $value;
		}
	}
	$reg_fields["season"] = "2014S";
//	if ($player_fields["name_first"] === "testing") {
//print_r($reg_fields);	
//	} else 
	if (!$testing) {
		$reg_fields["is_new"] = $_POST["reg_status"] == "new";
		$mgr_only = $_POST["reg_status"] == "manager";
		$ok = do_player_registration($player_fields, $reg_fields, $mgr_only);
		
		if (strpos($ok, "duplicate") > 0) {
			$subject =  $player_fields["name_last"].", ".$player_fields["name_first"]." Duplicate Registration Attempt";
			$message = 	"Duplicate registration received (".$status.") at NESeniorSoftball.com: [db - ".$ok."]\r\n".
						"Name: ".$player_fields["name_first"]." ".$player_fields["name_last"]." ".$player_fields["name_suf"]."\r\n".
						"\r\n".
						"This is an automated email from NESeniorSoftball.com, do not reply.\r\n". 
						"The registrant was informed that the submission was a duplicate and asked to contact us for help.";
			$headers = "";
			if ($player_fields["name_first"] === "testing") {
				$board_members = array("paul.wms@gmail.com");
			} else {
				$board_members = array("paul.wms@gmail.com", "rkunert1972@yahoo.com", "rhager@s2wpartners.com",
					"dennissteinhauser@yahoo.com", "mtop@huntel.net",  "cegrubb@cox.net", "burgessd@cox.net", 
					"creatorron@aol.com", "gmangy46@aol.com", "mcopfer@abbnebraska.com"
				);		
			}
			$sent = wp_mail($board_members, $subject, $message, $headers);
			?>
			<html><body><h2>Registration Error: Duplicate Registration Attempted</h2><br/>
			<div>It appears we already have a registration entry for you this season.
			<br/>
			<p>If you feel you have reached this page in error, please contact one of us so we can try to determine what went wrong.</p>
			<p>Paul Williams : <a href="mailto:paul.wms@gmail.com">Email me</a></p>
			<p>Duke Burgess  : <a href="mailto:burgessd@cox.net">Email me</a></p>
			</div>
			</body></html>
			<?php
			
		} else {
			$mgr = $reg_fields["mgr_ok"] == 1? "Yes" : "No";
			if ($_POST["reg_status"] == "manager"){
				$status = "mgr only";
			} else {
				$status = $_POST["reg_status"]." player";
			}
			$subject =  $player_fields["name_last"].", ".$player_fields["name_first"]." 2014 Registration Received";
			$message = 	"Onsite Registration received (".$status.") at NESeniorSoftball.com: [db - ".$ok."]\r\n".
						"Name: ".$player_fields["name_first"]." ".$player_fields["name_last"].", ".$player_fields["name_suf"]."\r\n".
						"Will manage: ".$mgr."\r\n".
						"Mondays: ".$reg_fields["mon_games"]."\tWednesdays: ".$reg_fields["wed_games"]."\r\n".
						"Jersey: ".$player_fields["size"]."\tPreferred numbers: ".$reg_fields["number_pref"]."\r\n".
						"Signed: ".$_POST["reg_sign"]."\tEmail: ".$player_fields["email"]."\tDay Phone: ".$player_fields["phone_day"]."\r\n".
						"\r\n".
						"This is an automated email from NESeniorSoftball.com, do not reply.\r\n". 
						"Payment may still be pending.  If payment is made at PayPal, the transaction\r\n".
						"will be logged to NESeniorSoftball.com automatically.";
			$headers = "";
			if (  !($player_fields["name_first"] === "testing")  ) {
				$board_members = array("paul.wms@gmail.com", "rkunert1972@yahoo.com", "rhager@s2wpartners.com",
					"dennissteinhauser@yahoo.com", "mtop@huntel.net",  "cegrubb@cox.net", "burgessd@cox.net", 
					"creatorron@aol.com", "gmangy46@aol.com", "mcopfer@abbnebraska.com"
				);		
				$sent = wp_mail($board_members, $subject, $message, $headers);
			}
			$message2 = $message."\r\nIP: ".$remote."\r\nCookies: \r\n".$cookieList;
			$me = array("paul.wms@gmail.com");
			$sent = wp_mail($me, $subject, $message2, $headers);

			wp_redirect( "/ness/register-success" ); 
		}
	} else {
		?>
<html><body><h2>TESTING</h2><br/>
<div><table>
		<?php
		foreach($player_fields as $name => $value ){
			?><tr><td><?php echo($name) ?></td><td><?php echo($value) ?></td></tr>
		<?php } ?>
		<?php
		foreach($reg_fields as $name => $value ){
			?><tr><td><?php echo($name) ?></td><td><?php echo($value) ?></td></tr>
		<?php } ?>
</table></div>
</body></html>
	<?php
	}
}
?>