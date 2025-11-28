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

// player table fields...
$pfields = array();
$pfields = value_or_null($pfields, 'player_id', $_POST['r_player_id']);
$pfields = value_or_null($pfields, 'name_first', $_POST['fname'], TRUE);
$pfields = value_or_null($pfields, 'name_last', $_POST['lname'], TRUE);
$pfields = value_or_null($pfields, 'name_suf', $_POST['suffix']);
$pfields = value_or_null($pfields, 'date_birth', $_POST['dob']);
$pfields = value_or_null($pfields, 'size', $_POST['size']);
$pfields = value_or_null($pfields, 'phone_day', unformat_phone($_POST['phone_day']));
$pfields = value_or_null($pfields, 'phone_eve', unformat_phone($_POST['phone_eve']));
$pfields = value_or_null($pfields, 'ok2pub_ph', (strtolower($_POST['ok2pub_ph'])=="yes"));
$pfields = value_or_null($pfields, 'addr1', $_POST['addr1'], TRUE);
$pfields = value_or_null($pfields, 'addr2', $_POST['addr2']);
$pfields = value_or_null($pfields, 'city', $_POST['city'], TRUE);
$pfields = value_or_null($pfields, 'state', strtoupper($_POST['state']));
$pfields = value_or_null($pfields, 'postal', $_POST['postal']);
$pfields = value_or_null($pfields, 'email', $_POST['email']);
$pfields = value_or_null($pfields, 'ok2pub_email', (strtolower($_POST['ok2pub_email'])=="yes"));
$pfields = value_or_null($pfields, 'name_contact', $_POST['emercontact'], TRUE);
$pfields = value_or_null($pfields, 'rel_contact', $_POST['emerrel'], TRUE);
$pfields = value_or_null($pfields, 'phone_contact', unformat_phone($_POST['emerph']));
$pfields = value_or_null($pfields, 'position', $_POST['position']);

// registration table fields
$rfields = array();
$rfields = value_or_null($rfields, 'mon_games', $_POST['r_mon_games']);
$rfields = value_or_null($rfields, 'wed_games', $_POST['r_wed_games']);
$rfields = value_or_null($rfields, 'number_pref', $_POST['r_number_pref']);
$rfields = value_or_null($rfields, 'season', "2015S");

$status = $_POST['reg_status'];
$rfields['is_new'] = ($status == 'new');
$rfields['mgr_ok'] = ($_POST['r_mgr_ok'] == "1");
$is_returning = ($status == 'returning');
$accepted = $_POST['reg_accept'];
$signature = $_POST['reg_sign'];

$log = print_r($pfields, true);
$file = WP_CONTENT_DIR."/regs.txt";
file_put_contents($file, $log, FILE_APPEND);

$file = WP_CONTENT_DIR."/posts.txt";
file_put_contents($file, print_r($_POST, true), FILE_APPEND);

$signed = stripos($signature, $pfields['name_last']);
if ($accepted > 0 && !($signed === false)) {
	$pid = process_player_submit($pfields['player_id'], $pfields, ($status == 'new'));
	if ($pid == NULL){
		$mgr = $rfields['mgr_ok']? "Yes" : "No";
	    $message = 	"Online Registration failed at NESeniorSoftball.com: (pid=null)\r\n".
					"Name: ".$pfields['name_first']." ".$pfields['name_last']."\r\n".
					"submitted player id: ".$pfields['player_id']."\r\n".
					"\r\n".
					"This is an automated email from NESeniorSoftball.com, do not reply.\r\n";
		$headers = "";
		$board_members = array("paul.wms@gmail.com");		
		$sent = wp_mail($board_members, "NSS Failed Registration", $message, $headers);
	} 
	if (isset($pid) && ($pid > 0)) {
    	if ( strtolower($_POST['reg_status']) == "returning" || strtolower($_POST['reg_status']) == "manager"){
    		$team_id = prev_team($pid, $rfields['season']);
    		$rfields['team_id'] = $team_id > 0? $team_id : NULL;
    	} elseif (strtolower($_POST['reg_status']) == "draft"){
    	    $rfields['team_id'] = 0;
    	}
		$ok = process_registration_submit($pid, $rfields);

		$mgr = $rfields['mgr_ok']? "Yes" : "No";
		$uniform = $status == "new"? "Preferences: ".$pfields['position']." size: ".$pfields['size']." numbers:".$rfields['number_pref']."\r\n" : "";
		$message = 	"Online Registration processed at NESeniorSoftball.com: [db updated - ".$ok."]\r\n".
					"Name: ".$pfields['name_first']." ".$pfields['name_last']." (".$status.")"."\r\n".
		            "Address: ".$pfields['addr1']."    ".$pfields['addr2'].", ".$pfields['city'].", ".$pfields['state']." ".$pfields['postal']."\r\n".
		            "Phones: (day) ".$pfields['phone_day']." (eve) ".$pfields['phone_eve']." Email:".$pfields['email']."\r\n".
		            "Emergency Contact: ".$pfields['name_contact']." ".$pfields['phone_contact']." (".$pfields['rel_contact'].") \r\n".
		            $uniform.
					"Will manage: ".$mgr."\r\n".
					"Mondays: ".$rfields['mon_games']."\tWednesdays: ".$rfields['wed_games']."\r\n".
					"Signed: ".$signature."\r\n".
					"(last tid: ".$team_id.")\r\n".
					"\r\n".
					"This is an automated email from NESeniorSoftball.com, do not reply.\r\n". 
					"Payment may still be pending.  If payment is made at PayPal, the transaction\r\n".
					"will be logged to NESeniorSoftball.com automatically.";
		$headers = "";
		$board_members = array("rkunert1972@yahoo.com","gmangy46@aol.com","acewelding@gmail.com","creatorron@aol.com","dacarolus@cox.net",
			"cegrubb@cox.net", "burgessd@cox.net", "etworek@cox.net",
			"paul.wms@gmail.com"
		);
		$subject = "NSS Online Registration - ".$pfields['name_first']." ".$pfields['name_last'];
		$sent = wp_mail($board_members, $subject, $message, $headers);
?>

<html>
<body>
<div id="thank"><h2>Thank You for registering with Online Registration!</h2></div>
<div>Payment is now due!  Please click the PayPal button below to pay online via bank or credit card:</div>
<div><form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">
<input type="hidden" name="cmd" value="_s-xclick">
<input type="hidden" name="hosted_button_id" value="V7PSMC6JUT5KQ">
<table>

<?php 
        $registration_cutoff = "2015-04-12";
        $cutoff_date = strtotime($registration_cutoff);
        $todays_date = date("Y-m-d");
        $today = strtotime($todays_date);
    
        if ($today <= $cutoff_date) {?>
        
    <tr><td><input type="hidden" name="on0" value="Player Category">Player Category</td></tr><tr><td><select name="os0">
    	<option value="Returning Players to 2014 Team">Returning Players to same Team $75.00 USD</option>
    	<option value="New Players">New Players $105.00 USD</option>
    	<option value="Returning for Draft">Returning for Draft $105.00 USD</option>
    </select> </td></tr>
<?php   } else {?>
    <tr><td><input type="hidden" name="on0" value="Player Category">Player Category</td></tr><tr><td><select name="os0">
    	<option value="New Players">New Players $105.00 USD</option>
    	<option value="Returning for Draft">Returning for Draft $105.00 USD</option>
    </select> </td></tr>
<?php   }?>

</table>
<input type="hidden" name="currency_code" value="USD">
<input type="image" src="https://www.paypalobjects.com/en_US/i/btn/btn_buynowCC_LG.gif" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!">
<img alt="" border="0" src="https://www.paypalobjects.com/en_US/i/scr/pixel.gif" width="1" height="1">
</form></div>
    
<div>...or you may send a check, made out to <strong>Nebraska Senior Softball</strong>, and mailed to:<br />
<br />Nebraska Senior Softball<br />PO Box 452<br />Omaha, NE 68137</div>
<div>If you prefer to pay with cash, you may do so by submitting your payment to your team manager or one of our league officers.  Thank You.</div>
<div><a href="http://www.neseniorsoftball.com">Go Back to Web Site</a></div>
<hr>
</body>
</html>

<?php
	} else {
		?>
		<html>
		<body><h2>OOPS! Perhaps that player serial number was not found or doesn't match the name you gave (<?php echo $name_first." ".$name_last?>). [Error=<?php echo $pid?>]</h2>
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
?>