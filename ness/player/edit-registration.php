<?php
/**
 * Modernized Edit Registration Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Modern Card Layout
 * 3. Responsive UI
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
// Adjust paths based on location: themes/ness/player/
$common_dir = dirname(__FILE__) . "/../common/";
require_once($common_dir . "generic-functions.php");
require_once($common_dir . "db-functions.php");
require_once(dirname(__FILE__) . "/common.php");

// Constants
define("DRAFT_ROUND", 'draft_round');
define("OVERALL_PICK", 'overall_pick');
define("PAY_TIME", 'pay_time');
define("PAYMENT", 'payment');
define("PLAYER_ID", 'player_id');
define("REGISTRATION_ID", 'id');
define("TEAM_ID", 'team_id');

// --- CSS & JS Injection ---
?>
<style>
    :root {
        --theme-color: #588157;
        --theme-hover: #3a5a3a;
        --light-bg: #f9f9f9;
        --border-color: #ddd;
    }

    /* General Container */
    .ness-container {
        padding: 20px;
        background: #fff;
        max-width: 700px; /* Narrower max-width for focused editing */
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        color: #333;
    }

    h2, h3, h4 { color: var(--theme-color) !important; margin-top: 0; }
    
    /* Buttons */
    .ness-btn {
        background-color: var(--theme-color) !important;
        color: white !important;
        border: none;
        padding: 10px 25px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        transition: background 0.3s;
        text-transform: uppercase;
        font-size: 0.9rem;
        display: inline-block;
        text-decoration: none;
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
        color: white;
    }

    .ness-btn-secondary {
        background-color: #6c757d !important;
    }
    .ness-btn-secondary:hover {
        background-color: #5a6268 !important;
    }

    /* Form Layout */
    .edit-card {
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-top: 20px;
    }

    .form-section {
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .form-section h4 {
        margin-bottom: 15px;
        font-size: 1.1rem;
        border-left: 4px solid var(--theme-color);
        padding-left: 10px;
    }

    .form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 15px;
    }

    .form-group {
        flex: 1;
        min-width: 200px;
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-weight: 600;
        margin-bottom: 5px;
        font-size: 0.9rem;
        color: #555;
    }

    .form-group input {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 1rem;
        width: 100%;
        box-sizing: border-box;
    }
    
    .form-group input:focus {
        border-color: var(--theme-color);
        outline: none;
    }

    /* Advisory Box */
    .advisory-box {
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border-left: 5px solid;
    }
    .advisory-success { background: #d4edda; border-color: #28a745; color: #155724; }
    .advisory-error { background: #f8d7da; border-color: #dc3545; color: #721c24; }
    .advisory-info { background: #e7f3fe; border-color: #2196F3; color: #0c5460; }

    /* Mobile Responsive */
    @media screen and (max-width: 768px) {
        .form-row { flex-direction: column; gap: 15px; }
        .ness-btn { width: 100%; margin-top: 10px; }
        .action-buttons { flex-direction: column-reverse; }
    }
</style>

<?php

// --- Logic Functions ---

function saveRegistration($season, $registration) {
    $where = array('id' => $registration[REGISTRATION_ID]);
    
    global $wpdb;
    $updateSuccessful = $wpdb->update("ness_registrations", $registration, $where);

    // Logging
    date_default_timezone_set("America/Chicago");
    $ts = date("Y-m-d H:i:s", time());
    $user = wp_get_current_user()->user_login;
    
    $log = "";
    if ($updateSuccessful === false) {
        $log .= "[" . $ts . " " . $user. "] Registration Update Failure" . PHP_EOL;
        $log .= "DB Error: " . $wpdb->last_error . PHP_EOL;
        $log .= "ID: " . print_r($where, true);
    } else {
        $log .= "[" . $ts . " " . $user. "] Registration Update Success" . PHP_EOL;
    }
    $log .= print_r($registration, true) . PHP_EOL;
    
    // Ensure log directory exists
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $file = $dir . $season . "_registration_updates.txt";
    
    file_put_contents($file, $log, FILE_APPEND);

    if ($updateSuccessful === false) {
        return array('type' => 'error', 'msg' => "Registration update failed: " . $wpdb->last_error);
    } else {
        $playerName = getPlayerName($registration[PLAYER_ID]);
        return array('type' => 'success', 'msg' => "$season registration successfully updated for <strong>$playerName</strong>");
    }
}

function getRegistration($season, $playerId) {
    global $wpdb;
    $query = $wpdb->prepare("SELECT * FROM ness_registrations WHERE season = %s AND player_id = %d", $season, $playerId);
    $registration = $wpdb->get_row($query);
    return $registration;
}

function extractRegistration() {
    $registration = array();
    $registration[REGISTRATION_ID] = filter_input(INPUT_POST, REGISTRATION_ID);
    $registration[PAYMENT] = filter_input(INPUT_POST, PAYMENT);
    $registration[PAY_TIME] = filter_input(INPUT_POST, PAY_TIME);
    $registration[DRAFT_ROUND] = filter_input(INPUT_POST, DRAFT_ROUND, FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE);
    $registration[OVERALL_PICK] = filter_input(INPUT_POST, OVERALL_PICK, FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE);
    $registration[TEAM_ID] = filter_input(INPUT_POST, TEAM_ID);
    $registration[PLAYER_ID] = filter_input(INPUT_POST, PLAYER_ID);
    return $registration;
}

function displayEditForm($registration) {
    $payTime = $registration->pay_time;
    if ($payTime == "0000-00-00 00:00:00") {
        $payTime = "";
    }
    ?>        
    <div class="edit-card">
        <form method="post">
            <input type="hidden" name="action" value="confirm_save_registration">
            <input type="hidden" name="id" value="<?php echo $registration->id; ?>">
            <input type="hidden" name="player_id" value="<?php echo $registration->player_id; ?>">
            <input type="hidden" name="team_id" value="<?php echo $registration->team_id; ?>">    
            
            <!-- Payment Info -->
            <div class="form-section">
                <h4>Payment Information</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Payment Method</label>
                        <input type="text" name='payment' value="<?php echo $registration->payment; ?>" placeholder="e.g. PayPal, Check #123">
                    </div>
                    <div class="form-group">
                        <label>Payment Time</label>
                        <input type="text" name='pay_time' value="<?php echo $payTime; ?>" placeholder="YYYY-MM-DD">
                    </div>
                </div>
            </div>

            <!-- Draft Info -->
            <div class="form-section" style="border-bottom:none;">
                <h4>Draft Details</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Draft Round</label>
                        <input type="number" name="draft_round" min="0" max="99" value="<?php echo $registration->draft_round; ?>">
                    </div>
                    <div class="form-group">
                        <label>Overall Pick</label>
                        <input type="number" name="overall_pick" min="0" max="999" value="<?php echo $registration->overall_pick; ?>">
                    </div>
                </div>
            </div>
            
            <div class="action-buttons" style="display:flex; gap:10px; margin-top:20px;">
                <input class="ness-btn" type="submit" value="Save Changes">
                <button type="button" class="ness-btn ness-btn-secondary" onclick="window.history.back()">Cancel / Quit</button>
            </div>
        </form>
    </div>
    <?php
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL);

$userAllowed = false;
if (is_user_logged_in()) {
    $userAllowed = userIsEditorOrHigher();
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Registration</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <?php if (!$userAllowed) { ?>
        <div class="advisory-box advisory-error">
            <h3>Access Denied</h3>
            <p>Only super-users can edit registration info.</p>
            <p>You must <a href="<?php echo wp_login_url(get_permalink()); ?>">log in</a> with appropriate permissions.</p>
        </div>
    <?php 
    get_footer();
    exit;
    } ?>

    <h2>Edit Registration</h2>

    <?php
    $season = computeRegistrationSeason();        
    $playerName = filter_input(INPUT_POST, "player_name");
    
    // Logic to determine player ID (assuming function exists in dependencies)
    $playerId = 0;
    if (function_exists('getPlayerId') && $playerName) {
        $playerId = getPlayerId($playerName);
    } else {
        // Fallback for direct testing if name passed but no lookup fn
        $playerId = filter_input(INPUT_POST, "player_id");
    }

    $action = filter_input(INPUT_POST, "action");

    switch ($action) {
        case 'edit_registration':
            if (!empty($playerId) && isRegistered($season, $playerId)) {
                echo "<h3 style='color:#555 !important;'>For Player: <strong>$playerName</strong> ($season)</h3>";
                $registration = getRegistration($season, $playerId);
                if($registration) {
                    displayEditForm($registration);
                } else {
                    echo '<div class="advisory-box advisory-error">Registration data could not be retrieved.</div>';
                    echo '<button class="ness-btn" onclick="window.location.href=\'manage-player.php\';">Return</button>';
                }
            } else {
                echo '<div class="advisory-box advisory-info">';
                echo "<p>No player with a name of '<strong>$playerName</strong>' is registered for season $season.</p>";
                echo '</div>';
                echo '<button class="ness-btn" onclick="window.location.href=\'manage-player.php\';">Return</button>';
            }
            break;
            
        case 'confirm_save_registration':
            $updatedRegistration = extractRegistration();
            $result = saveRegistration($season, $updatedRegistration);
            
            if ($result['type'] == 'success') {
                echo '<div class="advisory-box advisory-success">' . $result['msg'] . '</div>';
            } else {
                echo '<div class="advisory-box advisory-error">' . $result['msg'] . '</div>';
            }
            echo '<button class="ness-btn" onclick="window.location.href=\'manage-player.php\';">Return to Manage Player</button>';
            break;
            
        default:
            echo '<div class="advisory-box advisory-error">Fatal Error: Unrecognized action. Please access this page via the Manage Player screen.</div>';
            echo '<button class="ness-btn" onclick="window.location.href=\'manage-player.php\';">Return</button>';
            break;
    }
    ?>

</div>

<?php get_footer(); ?>
</body>
</html>