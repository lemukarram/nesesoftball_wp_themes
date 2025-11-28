<?php
/**
 * Modernized Delete Registration Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Styled Confirmation Card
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
require_once(dirname(__FILE__) . "/common.php");

// --- CSS & JS Injection ---
?>
<style>
    :root {
        --theme-color: #588157;
        --theme-hover: #3a5a3a;
        --light-bg: #f9f9f9;
        --danger-color: #dc3545;
        --danger-hover: #c82333;
        --text-color: #333;
    }

    /* General Container */
    .ness-container {
        padding: 20px;
        background: #fff;
        max-width: 800px;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        color: var(--text-color);
    }

    h2 { color: var(--theme-color) !important; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px;}
    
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

    .ness-btn-danger {
        background-color: var(--danger-color) !important;
    }
    .ness-btn-danger:hover {
        background-color: var(--danger-hover) !important;
    }

    .ness-btn-secondary {
        background-color: #6c757d !important;
    }
    .ness-btn-secondary:hover {
        background-color: #5a6268 !important;
    }

    /* Confirmation Card */
    .confirm-card {
        background: #fff;
        border: 1px solid #ddd;
        border-left: 5px solid var(--danger-color);
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .info-row {
        display: flex;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }
    .info-row:last-child { border-bottom: none; }
    
    .info-label {
        font-weight: bold;
        width: 140px;
        color: #555;
    }
    
    .info-value {
        flex: 1;
        font-weight: 500;
    }

    /* Advisory Box */
    .advisory-box {
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border-left: 5px solid;
    }
    .advisory-info { background: #e7f3fe; border-color: #2196F3; color: #0c5460; }
    .advisory-success { background: #d4edda; border-color: #28a745; color: #155724; }
    .advisory-error { background: #f8d7da; border-color: #dc3545; color: #721c24; }
    .advisory-warning { background: #fff3cd; border-color: #ffc107; color: #856404; }

    /* Mobile Responsive */
    @media screen and (max-width: 600px) {
        .info-row { flex-direction: column; }
        .info-label { margin-bottom: 5px; color: var(--theme-color); }
        .ness-btn { width: 100%; margin-top: 10px; }
    }
</style>

<?php

// --- Logic Functions ---

$debugMode = FALSE;

function getPayment($season, $playerId) {
    global $wpdb;
    // Safe SQL prepare is good practice even for internal vars
    $query = $wpdb->prepare("SELECT payment, pay_time 
                             FROM ness_registrations 
                             WHERE season = %s 
                             AND player_id = %d", $season, $playerId);
    $paymentInfo = $wpdb->get_row($query);
    
    if ($wpdb->last_error) {
        // Log error instead of echoing directly if possible, or return error string
        return null;
    }
    return $paymentInfo;
}

function displayConfirmationScreen($season, $playerName, $playerId) {
    $payment = getPayment($season, $playerId);
    $paymentMethod = $payment ? $payment->payment : 'N/A';
    $paymentTime = $payment ? $payment->pay_time : 'N/A';
    
    ?>
    <div class="confirm-card">
        <h3 style="margin-top:0; color:var(--danger-color) !important;">⚠ Confirm Deletion</h3>
        <p>Are you sure you want to permanently delete this registration? This action cannot be undone.</p>
        
        <div class="info-row">
            <div class="info-label">Season:</div>
            <div class="info-value"><?php echo $season; ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">Player Name:</div>
            <div class="info-value"><?php echo $playerName; ?> (ID: <?php echo $playerId; ?>)</div>
        </div>
        <div class="info-row">
            <div class="info-label">Payment Method:</div>
            <div class="info-value"><?php echo $paymentMethod; ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">Payment Time:</div>
            <div class="info-value"><?php echo $paymentTime; ?></div>
        </div>

        <form id="delete_registration" method="post" style="margin-top:20px; display:flex; gap:10px; flex-wrap:wrap;">
            <input type="hidden" name="player_name" value="<?php echo esc_attr($playerName); ?>"/>
            <input type="hidden" name="action" value="confirm_delete_registration"/>
            
            <input class="ness-btn ness-btn-danger" type="submit" value="Confirm Deletion"/>
            <button class="ness-btn ness-btn-secondary" type="button" onclick="window.history.back()">Cancel</button>
        </form>
    </div>
    <?php
}

function deleteRegistration($season, $playerName, $playerId) {
    global $wpdb;
    
    // Logging logic
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $logFile = $dir . $season . "_delete_registration.log";
    
    $user = wp_get_current_user();
    $log = "---------- " . date('Y-m-d H:i:s') . " ----------" . PHP_EOL;
    $log .= "Delete registration for $playerName ($playerId) initiated by " . $user->user_login . PHP_EOL;
    
    $where = array('season' => $season, 'player_id' => $playerId);        
    $result = $wpdb->delete("ness_registrations", $where);    

    if (FALSE === $result) {
        $msg = "Delete failed: " . $wpdb->last_error;
        $log .= "$msg" . PHP_EOL;
        file_put_contents($logFile, $log, FILE_APPEND);
        return array('type' => 'error', 'msg' => $msg);
    } else {
        $log .= "Registration successfully deleted from $season" . PHP_EOL;
        file_put_contents($logFile, $log, FILE_APPEND);
        return array('type' => 'success', 'msg' => "Registration for <strong>$playerName</strong> successfully deleted from $season.");
    }
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL);

$userAllowed = false;
if (is_user_logged_in()) {
    $userAllowed = userIsEditorOrHigher(); // Assuming this function exists in common
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Delete Registration</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Delete Registration</h2>

    <?php if (!$userAllowed) { ?>
        <div class="advisory-box advisory-error">
            <h3>Access Denied</h3>
            <p>Only super-users can delete a registration.</p>
            <p>You must <a href="<?php echo wp_login_url(get_permalink()); ?>">log in</a> with appropriate permissions.</p>
        </div>
    <?php 
    get_footer();
    exit;
    } ?>

    <?php
    $season = getSeasonInProgress();
    $playerName = filter_input(INPUT_POST, "player_name");
    
    // Handle flow
    $action = filter_input(INPUT_POST, "action");
    
    // Logic to determine player ID - existing code assumed logic is in getPlayerId
    $playerId = 0;
    if (function_exists('getPlayerId') && $playerName) {
        $playerId = getPlayerId($playerName);
    }

    switch ($action) {
        case 'delete_registration':
            // Step 1: Confirmation
            if (!empty($playerId) && isRegistered($season, $playerId)) {
                displayConfirmationScreen($season, $playerName, $playerId);
            } else {
                echo '<div class="advisory-box advisory-warning">';
                echo "<p>No player with a name of '<strong>$playerName</strong>' is registered for season $season.</p>";
                echo '</div>';
                echo '<button class="ness-btn" onclick="window.location.href=\'manage-player.php\';">Return to Manage Player</button>';
            }
            break;
            
        case 'confirm_delete_registration':
            // Step 2: Execution
            if($playerId) {
                $result = deleteRegistration($season, $playerName, $playerId);
                
                if ($result['type'] == 'success') {
                    echo '<div class="advisory-box advisory-success">' . $result['msg'] . '</div>';
                } else {
                    echo '<div class="advisory-box advisory-error">' . $result['msg'] . '</div>';
                }
            } else {
                 echo '<div class="advisory-box advisory-error">Error: Invalid Player ID.</div>';
            }
            echo '<button class="ness-btn" onclick="window.location.href=\'manage-player.php\';">Return to Manage Player</button>';
            break;
            
        default:
            echo '<div class="advisory-box advisory-error">Fatal Error: Unrecognized action or direct access is not allowed.</div>';
            echo '<button class="ness-btn" onclick="window.location.href=\'manage-player.php\';">Return</button>';
            break;
    }
    ?>

</div>

<?php get_footer(); ?>
</body>
</html>