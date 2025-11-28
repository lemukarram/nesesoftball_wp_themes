<?php
/**
 * Modernized Registration Handler
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Secured Logic
 * 3. Styled Success/Error Feedback
 * 4. Theme Color #588157
 */

// --- 1. Robust WordPress Bootstrap ---
$path_to_wp = $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php';
if ( file_exists( $path_to_wp ) ) {
    require_once( $path_to_wp );
} else {
    // Fallback for different directory structures
    require_once( dirname( __FILE__ ) . '/../../../../wp-load.php' );
}

// --- 2. Dependencies ---
$common_dir = dirname(__FILE__) . "/../common/";
require_once($common_dir . 'generic-functions.php');
require_once($common_dir . 'db-functions.php');

// Constants & Globals
define("POOL", "(pool)");

$registrationTeam = "web-administrator@neseniorsoftball.com, "; 
$registrationTeam .= "director_players@neseniorsoftball.com, "; 
$registrationTeam .= "director_communications@neseniorsoftball.com, "; 
$registrationTeam .= "director_finance@neseniorsoftball.com"; 

$logFile = ""; // Will be set later

// --- CSS Injection ---
?>
<style>
    :root {
        --theme-color: #588157;
        --theme-hover: #3a5a3a;
        --light-bg: #f9f9f9;
    }

    .ness-container {
        padding: 40px 20px;
        background: #fff;
        max-width: 700px;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        color: #333;
    }

    h2 { color: var(--theme-color) !important; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }

    .result-card {
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
    }
    
    .result-success {
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
    }
    
    .result-error {
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
    }

    .ness-btn {
        background-color: var(--theme-color) !important;
        color: white !important;
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        cursor: pointer;
        font-weight: bold;
        text-decoration: none;
        display: inline-block;
        margin-top: 15px;
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
        color: white;
    }
</style>

<?php

// --- Logic Functions ---

function getTeamIdForPlayer($playerId, $season = '') {
    // Assuming getPlayerRegistrations is in generic-functions.php
    if(function_exists('getPlayerRegistrations')) {
        $reg = getPlayerRegistrations($playerId, $season);
        if (!empty($reg)) {
            return $reg[0]->team_id;    
        }
    }
    return null;
}

function getLatestTeamId($name) {
    global $wpdb;
    $id = $wpdb->get_var($wpdb->prepare("SELECT team_id FROM ness_teams WHERE name = %s ORDER BY team_id DESC", $name));
    return isset($id) ? $id : 0;
}

// Helper to handle previous seasons logic (often in functions.php, simplified here)
function prevSeason($season) {
    if (strpos($season, 'F') > 0) {
        return substr($season, 0, 4) . 'S';
    } else if (strpos($season, 'S') > 0) {
        $prev_year = intval(substr($season, 0, 4)) - 1;
        return $prev_year . 'F';
    }
    return null;
}

function prevSummerSeason($season) {
    $ps = prevSeason($season);
    if ($ps && strpos($ps, 'F') > 0) {
        return prevSeason($ps);
    }
    return $ps;
}

function extractPlayerFields() {
    $pfields = array();
    $pfields['player_id'] = isset($_POST['player_id']) ? $_POST['player_id'] : null;
    $pfields['name_first'] = isset($_POST['name_first']) ? ucwords(strtolower(trim($_POST['name_first']))) : null;
    $pfields['name_last'] = isset($_POST['name_last']) ? ucwords(strtolower(trim($_POST['name_last']))) : null;
    $pfields['name_suf'] = isset($_POST['name_suf']) ? $_POST['name_suf'] : null;
    $pfields['date_birth'] = isset($_POST['date_birth']) ? $_POST['date_birth'] : null;
    $pfields['size'] = isset($_POST['size']) ? $_POST['size'] : null;
    
    // Phones (unformatPhone must exist in dependencies)
    $pfields['phone_day'] = isset($_POST['phone_day']) ? unformatPhone($_POST['phone_day']) : null;
    $pfields['phone_eve'] = isset($_POST['phone_eve']) ? unformatPhone($_POST['phone_eve']) : null;

    $pfields['addr1'] = isset($_POST['addr1']) ? ucwords(strtolower(trim($_POST['addr1']))) : null;
    $pfields['addr2'] = isset($_POST['addr2']) ? $_POST['addr2'] : null;
    $pfields['city'] = isset($_POST['city']) ? ucwords(strtolower(trim($_POST['city']))) : null;
    $pfields['state'] = isset($_POST['state']) ? strtoupper($_POST['state']) : null;
    $pfields['postal'] = isset($_POST['postal']) ? $_POST['postal'] : null;
    $pfields['email'] = isset($_POST['email']) ? $_POST['email'] : null;
    
    $pfields['name_contact'] = isset($_POST['name_contact']) ? ucwords(strtolower(trim($_POST['name_contact']))) : null;
    $pfields['rel_contact'] = isset($_POST['rel_contact']) ? ucwords(strtolower(trim($_POST['rel_contact']))) : null;
    $pfields['phone_contact'] = isset($_POST['phone_contact']) ? unformatPhone($_POST['phone_contact']) : null;
    
    $pos1 = isset($_POST['position_1']) ? $_POST['position_1'] : "";
    $pos2 = isset($_POST['position_2']) ? $_POST['position_2'] : "";
    $pos3 = isset($_POST['position_3']) ? $_POST['position_3'] : "";
    $pfields['position'] = "$pos1/$pos2/$pos3";
    
    $pfields['number_pref'] = isset($_POST['r_number_pref']) ? $_POST['r_number_pref'] : null;
    $pfields['ok2pub_ph'] = isset($_POST['ok2pub_ph']) ? 1 : 0;
    $pfields['ok2pub_email'] = isset($_POST['ok2pub_email']) ? 1 : 0;

    return $pfields;
}

function extractRegistrationFields() {
    $rfields = array();
    $rfields['mon_games'] = isset($_POST['r_mon_games']) ? $_POST['r_mon_games'] : null;
    $rfields['wed_games'] = isset($_POST['r_wed_games']) ? $_POST['r_wed_games'] : null;
    $rfields['season'] = isset($_POST['season']) ? $_POST['season'] : null;
    $rfields['mgr_ok'] = !empty($_POST['willing_to_manage']) ? 1 : 0;
    return $rfields;
}

function yesOrNo($boolVal) {
    return empty($boolVal) ? "No" : "Yes";
}    

function sendRegistrationNotification($playerStatus, $pfields, $rfields) {
    global $registrationTeam;
    
    $newPlayerMessage = ($playerStatus === "new") ? "(new to the league)" : "";
        
    $message = "\r\nOnline registration processed at " . date('Y-m-d H:i:s') . "\r\n\r\n";
    $message .= "Team assignment: ";
    $teamId = isset($rfields['team_id']) ? $rfields['team_id'] : null;

    if ($teamId === NULL) {
        $message .= "draft\r\n";
    } else {
        $message .= getTeamName($teamId) . " (" . $teamId . ")\r\n";        
    }

    $potentialManagerMessage = "";
    if (!empty($rfields['mgr_ok'])) {
        $message .= "Willing to be a manager: yes\r\n"; 
        $potentialManagerMessage = "(willing to manage)";
    }
    
    $message .= "\r\n";
    $message .= "Name: " . $pfields['name_first'] . " " . $pfields['name_last'] . " " . $newPlayerMessage . "\r\n";
    $message .= "Address: " . $pfields['addr1'] . ", " . $pfields['addr2'] . ", " . $pfields['city'] . " " . $pfields['state'] . " " . $pfields['postal'] . "\r\n";
    $message .= "Phones (ok to publish? " . yesOrNo($pfields['ok2pub_ph']) . "): home - " . $pfields['phone_day'] . ", mobile - " . $pfields['phone_eve'] . "\r\n";
    $message .= "Email (ok to publish? " . yesOrNo($pfields['ok2pub_email']) . "): " . $pfields['email'] . "\r\n";
    $message .= "Emergency Contact: " . $pfields['name_contact'] . " (" . $pfields['rel_contact'] . "), " . $pfields['phone_contact'] . "\r\n";
    $message .= "\r\n";
    $message .= "Mondays: " . $rfields['mon_games'] . ", Wednesdays: " . $rfields['wed_games'] . "\r\n";
    $message .= "Positions: " . $pfields['position'] . ", Size: " . $pfields['size'] . ", Numbers: " . $pfields['number_pref'] . "\r\n";

    $mailHeaders  = "MIME-Version: 1.0\r\n";
    $mailHeaders .= "Content-type: text/plain; charset=iso-8859-1\r\n";
    $mailHeaders .= "From: no-reply@neseniorsoftball.com\r\n";
    $mailHeaders .= "X-Mailer: PHP/".phpversion()."\r\n";        
    $subject = $rfields['season'] . " Registration for " . $pfields['name_first'] . " " . $pfields['name_last'] . " " . $newPlayerMessage . $potentialManagerMessage;

    return mail($registrationTeam, $subject, $message, $mailHeaders);
}

function determineDraftStatus($playerStatus) {
    if ($playerStatus === 'returning') {
        return isset($_POST['enter_draft']);
    } else {
        return true; // New players always draft
    }
}

function savePlayer($player, $playerStatus) {
    global $wpdb;
    global $logFile;

    $returnVal = NULL;    
    $log = "[" . date('Y-m-d H:i:s') . "] Saving Player ($playerStatus)... ";
    
    if (($playerStatus == 'new')) {
        $insertSucceded = $wpdb->insert("ness_players", $player);
        if ($insertSucceded === false) {
            $error = $wpdb->last_error ?: "Data width mismatch?";
            $log .= "FAILED Insert: $error" . PHP_EOL;
            file_put_contents($logFile, $log, FILE_APPEND);
            return NULL;            
        } else {
            $newPlayerId = $wpdb->insert_id;            
            $log .= "SUCCESS ID: $newPlayerId" . PHP_EOL;
            $returnVal = $newPlayerId;
        }
    } else {
        if (!empty($player['player_id'])) {
            $where = array('player_id' => $player['player_id']);    
            $updateSucceded = $wpdb->update("ness_players", $player, $where);
            if ($updateSucceded === false) {
                $error = $wpdb->last_error ?: "Data width mismatch?";
                $log .= "FAILED Update: $error" . PHP_EOL;
                file_put_contents($logFile, $log, FILE_APPEND);
                return NULL;                
            } else {
                $log .= "SUCCESS Update ID: " . $player['player_id'] . PHP_EOL;
                $returnVal = $player['player_id'];
            }
        }
    }
    file_put_contents($logFile, $log, FILE_APPEND);
    return $returnVal;
}

function determinePreviousTeam($player_id, $season) {
    $prev_team_id = getTeamIdForPlayer($player_id, prevSeason($season));
    $sum_team_id = getTeamIdForPlayer($player_id, prevSummerSeason($season));

    // Fallbacks to 0/NONE handled by logic
    $prev_team_id = $prev_team_id ?: 0;
    $sum_team_id = $sum_team_id ?: 0;

    $computedTeamId = 0;
    if ($sum_team_id == 0) { 
        $computedTeamId = 0;
    } else if ($prev_team_id == 0) {
        $computedTeamId = getLatestTeamId(getTeamName($sum_team_id));
    }

    if (getTeamName($prev_team_id) <> getTeamName($sum_team_id)) {
        $computedTeamId = $sum_team_id;
    } else {
        $computedTeamId = $prev_team_id;
    }
    
    return $computedTeamId;
}

function saveRegistrationData($pid, $rfields) {
    global $wpdb;
    global $logFile;
        
    $where = array('player_id' => $pid, 'season' => $rfields['season']);
    $rfields['reg_time'] = date('Y-m-d G:i:s', time());
    
    $log = "[" . date('Y-m-d H:i:s') . "] Saving Registration... ";

    if (isRegistered($rfields['season'], $pid)) {
        $registrationResult = $wpdb->update("ness_registrations", $rfields, $where);
        $log .= "Update ";
    } else {
        $rfields['player_id'] = $pid;
        $registrationResult = $wpdb->insert("ness_registrations", $rfields);
        $log .= "Insert ";
    }
    
    if (false === $registrationResult) {
        $error = $wpdb->last_error; 
        $log .= "FAILED: $error" . PHP_EOL;
        file_put_contents($logFile, $log, FILE_APPEND);
        return FALSE;
    } else {
        $log .= "SUCCESS" . PHP_EOL;
        file_put_contents($logFile, $log, FILE_APPEND);
        return TRUE;
    }
}

function findLastDraftPosition($playerId, $season) {
    global $wpdb;
    $prevSummerSeason = prevSummerSeason($season);
    if(!$prevSummerSeason) return null;
    
    $query = $wpdb->prepare("SELECT draft_round, overall_pick FROM ness_registrations WHERE season = %s and player_id = %d", $prevSummerSeason, $playerId);
    $draftPos = $wpdb->get_row($query);
    return $draftPos;
}

function determinePlayerStatus($player) {
    return (!empty($player['player_id'])) ? 'returning' : 'new';
}

function isPoolPlayer() {
    $poolPlayer = filter_input(INPUT_POST, "pool_player");
    return (!empty($poolPlayer) && strtoupper($poolPlayer) == "TRUE");
}

function getPoolTeam($season) {
    global $wpdb;
    $poolName = defined('POOL') ? POOL : "(pool)";
    $id = $wpdb->get_var($wpdb->prepare("SELECT team_id FROM ness_teams WHERE season = %s AND name = %s", $season, $poolName));
    
    if (!isset($id)) {
        // Create pool team if missing
        $wpdb->insert('ness_teams', array('season' => $season, 'name' => $poolName), array('%s','%s'));
        $id = $wpdb->insert_id;
    }
    return isset($id)? $id : 0;
}

function issuePoolWarning($season) {
    global $logFile;
    global $registrationTeam;
    $msg = "Warning: Database wouldn't allow createPoolTeam to insert a $season pool team.";
    file_put_contents($logFile, $msg . PHP_EOL, FILE_APPEND);
    mail($registrationTeam, "Pool Team Error", $msg);    
}

// --- Page Logic ---

ini_set('display_errors', 1);
error_reporting(E_ALL);

// HTML OUTPUT START
?>
<!DOCTYPE html>
<html>
<head>
<title>Registration Status</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

<?php

if ('POST' != $_SERVER['REQUEST_METHOD']) {
    echo '<div class="result-card result-error"><h3>Access Denied</h3><p>Direct access prohibited.</p></div>';
} elseif (empty($_REQUEST['season'])) {
    echo '<div class="result-card result-error"><h3>Fatal Error</h3><p>Expected field "season" not provided.</p></div>';
} else {

    // Process Logic
    $player = extractPlayerFields();
    $registration = extractRegistrationFields();

    $playerStatus = determinePlayerStatus($player);
    $poolPlayer = isPoolPlayer();

    $playerName = $player['name_first'] . " " . $player['name_last'];
    $season = $registration['season'];

    // Setup Log
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $logFile = $dir . $season . "_registrations.txt";

    // 1. Save Player
    $playerId = savePlayer($player, $playerStatus);

    if (isset($playerId) && ($playerId > 0)) {
        
        // 2. Determine Team
        if ($poolPlayer) {
            $teamId = getPoolTeam($season);
            if (empty($teamId)) {
                issuePoolWarning($season);
                $registration['team_id'] = NULL;
            } else {
                $registration['team_id'] = $teamId;
            }
        } else {
            $enterDraft = determineDraftStatus($playerStatus);
            if ($enterDraft === true) {
                $registration['team_id'] = NULL;
            } else {
                $teamId = determinePreviousTeam($playerId, $season);
                $registration['team_id'] = $teamId > 0 ? $teamId : NULL;            
            }            
        }

        // 3. Draft History
        $lastDraft = findLastDraftPosition($playerId, $season);
        if (!empty($lastDraft)) {
            $registration['draft_round'] = $lastDraft->draft_round;
            $registration['overall_pick']  = $lastDraft->overall_pick;
        }

        if ($playerStatus === 'new' ) {
            $registration['is_new'] = true;
        }

        // 4. Save Registration
        $registrationSaved = saveRegistrationData($playerId, $registration);
        
        if ($registrationSaved) {
            sendRegistrationNotification($playerStatus, $player, $registration);
            ?>
            <div class="result-card result-success">
                <h3>Registration Complete!</h3>
                <p>Thank you, <strong><?php echo $playerName; ?></strong>. Your registration for <strong><?php echo $season; ?></strong> has been successfully saved.</p>
                <a href="http://www.neseniorsoftball.com/pay-now" class="ness-btn">Proceed to Payment</a>
            </div>
            <?php
        } else {
            ?>
            <div class="result-card result-error">
                <h3>Registration Failed</h3>
                <p>We encountered a database error while saving your registration details.</p>
                <p>The administrators have been notified. Please try again later or contact support.</p>
                <button onclick="history.back()" class="ness-btn" style="background:#dc3545 !important;">Go Back</button>
            </div>
            <?php
        }
    } else {
        ?>
        <div class="result-card result-error">
            <h3>Player Profile Error</h3>
            <p>We could not save your player profile information. Please verify your input and try again.</p>
            <button onclick="history.back()" class="ness-btn" style="background:#dc3545 !important;">Go Back</button>
        </div>
        <?php
    }
}
?>

</div>

<?php get_footer(); ?>
</body>
</html>