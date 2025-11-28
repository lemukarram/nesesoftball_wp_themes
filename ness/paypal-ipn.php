<?php

// from nss-functions.php
function getPidForContact($contact) {
    global $wpdb;
    $where = "WHERE p.name_contact='{$contact}' ";
    $results = $wpdb->get_results("SELECT 
				p.player_id as pid
			FROM {$wpdb->prefix}players p $where");
    foreach ($results as $k => $i) {
        return $i->pid;
    }
    return 0;
}

/**
 * from nss-functions.php
 * 
 * Try to find player by first and last name first,
 * if no match, try just last name.
 * 
 * @return player_id
 */
function getPlayerIds($fname, $lname, $suffix) {
    
    global $wpdb;
    $where = "WHERE p.name_last='{$lname}' AND p.name_first='{$fname}' ";
    if ($suffix != null && $suffix != "") {
        $where .= "AND p.name_suf='{$suffix}' ";
    }
    
    // if multiple results are found, the first match is returned
    $results = $wpdb->get_results("SELECT p.player_id as pid FROM ness_players p $where");
    foreach ($results as $k => $i) {
        return $i->pid;
    }
    
    // see if this name matches a nickname
    $pid = getPidForNickname($fname, $lname);
    if ($pid > 0) {
        return $pid;
    }

    // see if this payer name is a contact for a player
    $pid = getPidForContact("{$fname} {$lname}");
    if ($pid > 0){
        return $pid;
    }

    return 0;
}

// from nss-functions.php
function getPlayerId($fname, $lname) {
    return getPlayerIds($fname, $lname, null);
}

// from nss-functions.php
function getPidForNickname($fname, $lname) {
    global $wpdb;
    $where = "WHERE p.name_last='{$lname}' ";
    $results = $wpdb->get_results("SELECT 
				p.player_id as pid, 
				p.name_first as first
			FROM {$wpdb->prefix}players p $where");
    foreach ($results as $k => $i) {
        if (nicknameMatches($fname, $i->first)) {
            return $i->pid;
        }
    }
    return 0;
}

// from nss-functions.php
function nicknameMatches($str1, $str2) {
    $name1 = strtolower(trim($str1));
    $name2 = strtolower(trim($str2));
    if ($name1 == $name2)
        return true;  // if they are the same then nevermind the lookup

    $names = array(
        "andrew" => array("andy"),
        "anthony" => array("tony"),
        "benjamin" => array("ben"),
        "charles" => array("chuck"),
        "cristopher" => array("cris"),
        "david" => array("dave"),
        "donald" => array("don"),
        "douglas" => array("doug"),
        "duane" => array("dewey"),
        "dwayne" => array("duke"),
        "edward" => array("ed"),
        "gerald" => array("jerry"),
        "gregory" => array("greg"),
        "james" => array("jim"),
        "jeffrey" => array("jeff"),
        "jeffery" => array("jeff"),
        "joseph" => array("joe"),
        "kathleen" => array("kathy"),
        "lawrence" => array("larry"),
        "louis" => array("lou"),
        "michael" => array("mike"),
        "patrick" => array("pat"),
        "randall" => array("randy"),
        "reginald" => array("reggie"),
        "richard" => array("dick", "rich", "rick"),
        "robert" => array("bob", "rob"),
        "rodney" => array("rod"),
        "ronald" => array("ron"),
        "russell" => array("rusty"),
        "stephen" => array("steve"),
        "steven" => array("steve"),
        "terence" => array("terry"),
        "terrence" => array("terry"),
        "thomas" => array("tom"),
        "timothy" => array("tim"),
        "vincent" => array("vince", "vinny"),
        "william" => array("bill", "will", "billy"));

    // Use the longer (given) name to index into an array of potential nicknames
    if (strlen($name1) > strlen($name2)) {
        return (in_array($name2, $names[$name1]));
    } else {
        return (in_array($name1, $names[$name2]));
    }
}

/*
 * From ness_functions.php, used to be called "add_registration"
 * 
 * returns $player_id where:
 *      0  -> player not found
 *     -1  -> player not registered
 *   (> 0) -> player registration successfully updated with payment info
 */
function updatePaymentInfo($logFile, $fname, $lname, $payment) {
    global $wpdb;
    $player_id = getPlayerId($fname, $lname);
    $pay_time = date('Y-m-d G:i:s', time());
    $season = computeRegistrationSeason(date("Y-m-d"));
    if ($player_id > 0) {
        if (isAlreadyRegistered($player_id, $season)) {
            // already registered, so just add the payment transaction id...
            $rfields = compact('payment', 'pay_time');
            $where = array('player_id' => $player_id, 'season' => $season);
            $updateSuccessed = $wpdb->update("ness_registrations", $rfields, $where);
            if ($updateSuccessed === false) {
                $error = $wpdb->last_error;
                $log = print_r("\r\n>>> ERROR: payment update failed for player_id = $player_id. ", true);
                $log .= print_r("Last SQL error = $error <<< \r\n\r\n", true);
                file_put_contents($logFile, $log, FILE_APPEND);
            }
        } else {
            $player_id = -1;
        }
    }
    return $player_id;
}

// from ness_functions: is_new_txn
function isNewPayment($logFile, $txid) {
    global $wpdb;
    $where = "WHERE r.payment='{$txid}' ";
    $results = $wpdb->get_results("SELECT * FROM ness_registrations r $where");
    $error = $wpdb->last_error;
    if (!empty($error)) {
        file_put_contents($logFile, "isNewPayament->get_results error: " . var_export($error, TRUE) . PHP_EOL, FILE_APPEND);    
    }
    foreach ($results as $k => $i) {
        return false;
    }
    return true;
}

// from ness_functions: originally alreadyRegistered
function isAlreadyRegistered($player, $season) {
    $regs = getPlayerRegistrations($player, $season);
    if ($regs == null) {
        sleep(3); // let's wait and try again to see if stoopid mysql will update
        global $wpdb;
        $wpdb->flush();
        // retry
        $regs = getPlayerRegistrations($player);
    }
    foreach ($regs as $k => $i) {
        if ($i->season == $season)
            return true;
    }
    return false;
}

// from ness-functions.php
function getPid($logFile, $txid) {
    global $wpdb;
    $where = "WHERE r.payment='{$txid}' ";
    $results = $wpdb->get_results("SELECT r.player_id as pid FROM ness_registrations r $where");
    $error = $wpdb->last_error;
    if (!empty($error)) {
        file_put_contents($logFile, "getPid->get_results error: " . var_export($error, TRUE) . PHP_EOL, FILE_APPEND);    
    }
    foreach ($results as $k => $i) {
        return $i->pid;
    }
    return false;
}

/*
 * Original Author: Unknown
 * Purpose: Instant Payment Notification (IPN) listener to receive and process
 *  the IPN messages sent from PayPal. 
 * 
 *  See: https://developer.paypal.com/docs/classic/ipn/ht_ipn/
 * 
 * Modifications:
 * 
 * 02/08/2018 - C. Cantoya
 * + updated all the txn_id section to generate uniform, consistent messages. 
 * 
 * 02/06/2018 - C. Cantoya 
 * + moved the log file to a dedicated "logs" folder
 * + added year prefix to the log filename: <YYYY>_ipn.txt 
 * + refactored all the log file creations outside the first "if"
 * + changed wp_mail notification address from Tworek to Weller.
 * + changed the "ts" date format to m/d/y on the delimeter line
 * + commented out logic to register the player if players pays before registering
 * 
 * 03/05/2025 - D. Sanderson
 * + Added web-administrator@neseniorsoftball.com to the To list
 */

// Use this to see something more than "500 - Internal Server Error"
ini_set('display_errors', 1);
error_reporting(E_ALL);

// set up the WordPress environment
if (filter_var(getenv('SERVER_NAME')) === 'localhost') {
    require_once('../../../wordpress/wp-load.php');
} else {
    require_once('../../../wp-load.php');
}
require_once('common/generic-functions.php');
require_once('common/db-functions.php');

$mailHeaders  = "MIME-Version: 1.0\r\n";
$mailHeaders .= "Content-type: text/plain; charset=iso-8859-1\r\n";
$mailHeaders .= "From: no-reply@neseniorsoftball.com\r\n";
$mailHeaders .= "X-Mailer: PHP/".phpversion()."\r\n";        

$mailTo = "director_finance@neseniorsoftball.com, "; // finance director
$mailTo .= "registration_mentor@neseniorsoftball.com, "; // registration mentor
$mailTo .= "web-administrator@neseniorsoftball.com"; // website administrator

$file = WP_CONTENT_DIR . "/logs/" . date('Y') . "_ipn.txt";
date_default_timezone_set("America/Chicago");

/*
 * 02/09/2018 - C. Cantoya, Feb
 * Notes: 
 * 1. I can't find anything in PayPal documentation about a 'tx' variable;
 * however; 'txn_id' is documented (see note 2).  So I think this first 
 * (isset($_GET['tx'])) section is dead code.
 * 2. Looking at the ipn logs, the following (isset($_REQUEST['txn_id'])
 * is the section that seems to be doing all the work; however, it doesn't 
 * seem to use any of the security mechanism suggested in the PayPal 
 * documentation.
 * 3. To implement the full security protocol, I'd need access to the
 * NSS PayPal account to turn the simulator on/off and change the location
 * of the IPN handler back and forth for testing.
 */
if (isset($_GET['tx'])) {
    // read the post from PayPal system and add 'cmd'
    $req = 'cmd=_notify-synch';

    $tx_token = $_GET['tx'];
    $auth_token = "ZRIiFSrn1g2isVTVwD3SCgv_374lEje7XVSjZbA9_I5sAag8IMbt8vsQaMy";
    $req .= "&tx=$tx_token&at=$auth_token";

    // post back to PayPal system to validate
    $header .= "POST /cgi-bin/webscr HTTP/1.0\r\n";
    $header .= "Content-Type: application/x-www-form-urlencoded\r\n";
    $header .= "Content-Length: " . strlen($req) . "\r\n\r\n";
    $fp = fsockopen('www.paypal.com', 80, $errno, $errstr, 30);

    if (!$fp) {
        // HTTP ERROR
    } else {
        fputs($fp, $header . $req);
        // read the body data
        $res = '';
        $headerdone = false;
        while (!feof($fp)) {
            $line = fgets($fp, 1024);
            if (strcmp($line, "\r\n") == 0) {
                // read the header
                $headerdone = true;
            } else if ($headerdone) {
                // header has been read. now read the contents
                $res .= $line;
            }
        }

        // parse the data
        $lines = explode("\n", $res);
        $keyarray = array();
        if (strcmp($lines[0], "SUCCESS") == 0) {
            for ($i = 1; $i < count($lines); $i++) {
                list($key, $val) = explode("=", $lines[$i]);
                $keyarray[urldecode($key)] = urldecode($val);
            }
            // check the payment_status is Completed
            // check that txn_id has not been previously processed
            // check that receiver_email is your Primary PayPal email
            // check that payment_amount/payment_currency are correct
            // process payment
            $status = $keyarray['payment_status'];
            $txid = $keyarray['txn_id'];
            $myemail = $keyarray['receiver_email'];
            $firstname = $keyarray['first_name'];
            $lastname = $keyarray['last_name'];
            $itemname = $keyarray['item_name'];
            $amount = $keyarray['payment_gross'];

            $message = "Payment info recieved from PayPal:\r\n" .
                    "payment_status:\t" . $status . "\r\n" .
                    "txn_id:\t" . $txid . "\r\n" .
                    "receiver_email:\t" . $myemail . "\r\n" .
                    "first_name:\t" . $firstname . "\r\n" .
                    "last_name:\t" . $lastname . "\r\n" .
                    "item_name:\t" . $itemname . "\r\n" .
                    "payment_gross:\t" . $amount . "\r\n";
            file_put_contents($file, $message, FILE_APPEND);
            $sent = wp_mail($mailTo, "NSS Payment Success ****", $message, $headers);
        } else if (strcmp($lines[0], "FAIL") == 0) {
            $message = "Payment info received from PayPal:\r\n" . $res;
            file_put_contents($file, $message, FILE_APPEND);
            $sent = wp_mail($mailTo, "NSS Payment Failure ****", $message, $headers);
        }
    }
    fclose($fp);
} else {
    if (isset($_REQUEST['txn_id'])) {
        
        // check the payment_status is Completed
        // check that txn_id has not been previously processed
        // check that receiver_email is your Primary PayPal email
        // check that payment_amount/payment_currency are correct        
        
        // For the first time ever in 2025S, 'item_name' was not present; but, 'item_name1' was.
        $itemname = $_REQUEST['item_name'];
        if (empty($itemname)) {
            $itemname = $_REQUEST['item_name1'];        
        }
        
        $ts = date("m/d/y H:i:s", time());
        if (empty($itemname)) {
            $debug = "\r\n+ + + + F A T A L  E R R O R at " . $ts . " + + + + \r\n";
            $debug .= "\r\nNeither 'item_name', nor 'item_name1' was found.\r\n";
            $debug .= "\r\n_REQUEST " . var_export($_REQUEST, true) . "\r\n";
            file_put_contents($file, $debug, FILE_APPEND);
            if ($_SERVER['SERVER_NAME'] !== 'localhost') {
                $subject = "FATAL PayPal IPN ERROR";
                $message = "Using the iPage FileManager, see /ness/wp-content/logs/<season>_ipn.txt for details.";
                $sent = mail($mailTo, $subject, $message, $mailHeaders);
                file_put_contents($file, "\r\nsent email status = $sent \r\n", FILE_APPEND);
            }
            return;
        }
        
        // process payment
        $status = $_REQUEST['payment_status'];
        $txid = $_REQUEST['txn_id'];
        $myemail = $_REQUEST['receiver_email'];
        $payerEmail = $_REQUEST['payer_email'];
        $firstname = $_REQUEST['first_name'];
        $lastname = $_REQUEST['last_name'];
        $street = $_REQUEST['address_street'];
        $amount = $_REQUEST['mc_gross'];

        $rqstid = rand(1000, 9999);

        $lock = ABSPATH . "locks/" . $txid . ".lock";
        if (file_exists($lock)) {
            file_put_contents($file, $lock . " exists! (transaction already being processed.)\r\n", FILE_APPEND);
            // lock file exists, must be processing this txn already, so get out
            return;
        } else {
            file_put_contents($lock, $txid);
            // creates the lock file, deleted by unlink() below when we are done
        }

        $subject = "NSS PayPal Notification for $firstname $lastname: ";
        $message = "================= " . $ts . " (" . $rqstid . ") ================= \r\n";
        if (isNewPayment($file, $txid)) {
            $message .= "New payment info received.\r\n";
//            if ($status != "Refunded" && strpos($itemname, 'Registration') > 0) {            
            if ($status != "Refunded") {
                $pid = updatePaymentInfo($file, $firstname, $lastname, $txid);
                switch ($pid) {
                    case 0:
                        $subject .= "ERROR - No Player Found\r\n";
                        $message .= "\r\n>>> ERROR - Could not find a player with this name! <<<\r\n";
                        break;
                    case -1:
                        $subject .= "ERROR - No Registration Found\r\n";
                        $message .= "\r\n>>> ERROR - Could not find a registration for this player! <<<\r\n";
                        break;
                    default:
                        $subject .= "SUCCESS\r\n";
                        $message .= "\r\nSUCCESS - Payment info updated for player_id = $pid.\r\n";
                        break;
                }
            }
            $message .= "\r\n" .
                    "payer: " . $firstname . " " . $lastname . "\r\n" .
                    "email: " . $payerEmail . "\r\n" .
                    "street: " . $street . "\r\n" .
                    "item_name: " . $itemname . "\r\n" .
                    "payment_gross: " . $amount . "\r\n" .
                    "payment_status: " . $status . "\r\n" .
                    "txn_id: " . $txid . "\r\n";
        } else {
            // txn has already been processed
            $pid = getPid($file, $txid);
            $subject .= "Redundant payment info\r\n";
            $message .= "Redundant payment info received for player_id = $pid.\r\n";
            $message .= "\r\nNo changes made.\r\n";
            $message .= "\r\n_REQUEST " . var_export($_REQUEST, true) . "\r\n";
        }

        unlink($lock);
    } else {
        $subject = "NSS PayPal Notification Test\r\n";
        $ts = date("m/d/y H:i:s", time());
        $message = "================= " . $ts . " ================= \r\n";
        $message .= "Spurious request received. (no 'tx' or 'txn_id' in _REQUEST)\r\n";
        $message .= "\r\n>>> No action taken. <<<\r\n";
        $message .= "\r\n_REQUEST " . var_export($_REQUEST, true) . "\r\n";
    }
    
    file_put_contents($file, "- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - -\r\n", FILE_APPEND);
    file_put_contents($file, "Subject: $subject", FILE_APPEND);
    file_put_contents($file, "Message...\r\n" . $message, FILE_APPEND);
    if ($_SERVER['SERVER_NAME'] !== 'localhost') {
        $sent = mail($mailTo, $subject, $message, $mailHeaders);
        file_put_contents($file, "sent email status = $sent \r\n", FILE_APPEND);
    }
}
?>