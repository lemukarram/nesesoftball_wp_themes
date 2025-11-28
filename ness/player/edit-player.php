<?php
/**
 * Modernized Edit Player Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Modern Grid Layout Form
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
define("PLAYER_ID", 'player_id');
define("FIRST_NAME", 'name_first');
define("LAST_NAME", 'name_last');
define("NAME_SUFFIX", 'name_suf');
define("BIRTH_DATE", 'date_birth');
define("MOBILE_PHONE", 'phone_eve');
define("HOME_PHONE", 'phone_day');
define("EMAIL", 'email');
define("ADDR1", 'addr1');
define("ADDR2", 'addr2');
define("CITY", 'city');
define("STATE", 'state');
define("POSTAL", 'postal');
define("CONTACT_NAME", 'name_contact');
define("CONTACT_RELATIONSHIP", 'rel_contact');
define("CONTACT_PHONE", 'phone_contact');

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
        max-width: 900px;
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
        width: 75%;
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
        color: white;
    }

    .ness-btn-secondary {
        background-color: #6c757d !important;
        width: 25%;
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
        gap: 15px;
        margin-bottom: 15px;
    }

    .form-group {
        flex: 1;
        min-width: 200px;
        display: flex;
        flex-direction: column;
    }
    
    /* Specific widths for small fields */
    .form-group.small { flex: 0 0 80px; min-width: 80px; }
    .form-group.medium { flex: 0 0 150px; min-width: 150px; }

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
        box-sizing: border-box; /* Crucial for inputs staying in bounds */
    }
    
    .form-group input:focus {
        border-color: var(--theme-color);
        outline: none;
    }

    /* Player Image */
    .player-image-container {
        text-align: center;
        margin-bottom: 20px;
    }
    .player-image-container img {
        max-height: 256px;
        width: auto;
        border-radius: 10%;
        border: 4px solid var(--light-bg);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        object-fit: cover;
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
        .form-row { flex-direction: column; gap: 10px; }
        .form-group { width: 100%; }
        .form-group.small, .form-group.medium { flex: 1; min-width: 100%; }
        .ness-btn { width: 100%; margin-top: 10px; }
        .action-buttons { flex-direction: column-reverse; }
    }
</style>

<?php

// --- Logic Functions ---

function savePlayer($player) {
    $where = array('player_id' => $player[PLAYER_ID]);
    
    global $wpdb;
    $updateSuccessful = $wpdb->update("ness_players", $player, $where);

    // Logging
    date_default_timezone_set("America/Chicago");
    $ts = date("Y-m-d H:i:s", time());
    $user = wp_get_current_user()->user_login;
    
    $log = "";
    if ($updateSuccessful === false) {
        $log .= "[" . $ts . " " . $user. "] Player Update Failure" . PHP_EOL;
        $log .= "DB Error: " . $wpdb->last_error . PHP_EOL;
        $log .= "ID: " . print_r($where, true);
    } else {
        $log .= "[" . $ts . " " . $user. "] Player Update Success" . PHP_EOL;
    }
    $log .= print_r($player, true) . PHP_EOL;
    
    // Ensure log directory exists
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $file = $dir . date("Y") . "_player_updates.txt";
    
    file_put_contents($file, $log, FILE_APPEND);

    if ($updateSuccessful === false) {
        return array('type' => 'error', 'msg' => "Player update failed: " . $wpdb->last_error);
    } else {
        return array('type' => 'success', 'msg' => "Player info updated for <strong>" . getPlayerName($player[PLAYER_ID]) . "</strong>");
    }
}

function getPlayer($playerId) {
    global $wpdb;
    // Prepare for safety
    $query = $wpdb->prepare("SELECT * FROM ness_players WHERE player_id = %d", $playerId);
    $player = $wpdb->get_row($query);
    return $player;
}

function extractPlayer() {
    $player = array();
    $player[PLAYER_ID] = filter_input(INPUT_POST, PLAYER_ID);
    $player[FIRST_NAME] = filter_input(INPUT_POST, FIRST_NAME);
    $player[LAST_NAME] = filter_input(INPUT_POST, LAST_NAME);
    $player[NAME_SUFFIX] = filter_input(INPUT_POST, NAME_SUFFIX);
    $player[BIRTH_DATE] = filter_input(INPUT_POST, BIRTH_DATE);
    $player[MOBILE_PHONE] = filter_input(INPUT_POST, MOBILE_PHONE);
    $player[HOME_PHONE] = filter_input(INPUT_POST, HOME_PHONE);
    $player[EMAIL] = filter_input(INPUT_POST, EMAIL);
    $player[ADDR1] = filter_input(INPUT_POST, ADDR1);
    $player[ADDR2] = filter_input(INPUT_POST, ADDR2);
    $player[CITY] = filter_input(INPUT_POST, CITY);
    $player[STATE] = filter_input(INPUT_POST, STATE);
    $player[POSTAL] = filter_input(INPUT_POST, POSTAL);
    $player[CONTACT_NAME] = filter_input(INPUT_POST, CONTACT_NAME);
    $player[CONTACT_RELATIONSHIP] = filter_input(INPUT_POST, CONTACT_RELATIONSHIP);
    $player[CONTACT_PHONE] = filter_input(INPUT_POST, CONTACT_PHONE);
    return $player;
}

function displayEditForm($player) {
    $phonePattern = 'pattern="\([0-9]{3}\) [0-9]{3}-[0-9]{4}" placeholder="(123) 465-7890"';
    $playerName = $player->name_first . ' ' . $player->name_last;
    
    // Image handling
    $imgSrc = (function_exists('imageName')) ? imageName($playerName) : '';
    ?>        
    <div class="edit-card">
        
        <div class="player-image-container">
            <?php if($imgSrc) { ?>
                <img src="<?php echo $imgSrc ?>" alt="<?php echo $playerName?>" onerror="this.style.display='none'">
            <?php } ?>
            <h3 style="margin-top:10px; color:#333 !important;"><?php echo $playerName; ?> (ID: <?php echo $player->player_id; ?>)</h3>
        </div>

        <form method="post">
            <input type="hidden" name="action" value="confirm_save_player">
            <input type="hidden" name="player_id" value="<?php echo $player->player_id; ?>">

            <!-- Personal Info -->
            <div class="form-section">
                <h4>Personal Information</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input name='name_first' value="<?php echo $player->name_first; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input name='name_last' value="<?php echo $player->name_last; ?>" required>
                    </div>
                    <div class="form-group small">
                        <label>Suffix</label>
                        <input name='name_suf' value="<?php echo $player->name_suf; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group medium">
                        <label>Birth Date</label>
                        <input name='date_birth' type="date" value="<?php echo $player->date_birth; ?>">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input name="email" type="email" value="<?php echo $player->email; ?>">
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="form-section">
                <h4>Contact Details</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Mobile Phone</label>
                        <input type="tel" name="phone_eve" <?php echo $phonePattern?> value="<?php echo formatPhone($player->phone_eve); ?>">
                    </div>
                    <div class="form-group">
                        <label>Home Phone</label>
                        <input type="tel" name="phone_day" <?php echo $phonePattern?> value="<?php echo formatPhone($player->phone_day); ?>">
                    </div>
                </div>
            </div>

            <!-- Address -->
            <div class="form-section">
                <h4>Address</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Street Address 1</label>
                        <input type="text" name="addr1" value="<?php echo $player->addr1; ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Street Address 2</label>
                        <input type="text" name="addr2" value="<?php echo $player->addr2; ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" value="<?php echo $player->city; ?>">
                    </div>
                    <div class="form-group small">
                        <label>State</label>
                        <input type="text" name="state" maxlength="2" value="<?php echo $player->state; ?>">
                    </div>
                    <div class="form-group medium">
                        <label>Zip Code</label>
                        <input type="text" name="postal" value="<?php echo $player->postal; ?>">
                    </div>
                </div>
            </div>

            <!-- Emergency Contact -->
            <div class="form-section" style="border-bottom:none;">
                <h4>Emergency Contact</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Contact Name</label>
                        <input type="text" name="name_contact" value="<?php echo $player->name_contact; ?>">
                    </div>
                    <div class="form-group">
                        <label>Relationship</label>
                        <input type="text" name="rel_contact" value="<?php echo $player->rel_contact; ?>">
                    </div>
                    <div class="form-group">
                        <label>Contact Phone</label>
                        <input type="tel" name="phone_contact" <?php echo $phonePattern?> value="<?php echo formatPhone($player->phone_contact); ?>">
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
<title>Edit Player</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <?php if (!$userAllowed) { ?>
        <div class="advisory-box advisory-error">
            <h3>Access Denied</h3>
            <p>Only super-users can edit player info.</p>
            <p>You must <a href="<?php echo wp_login_url(get_permalink()); ?>">log in</a> with appropriate permissions.</p>
        </div>
    <?php 
    get_footer();
    exit;
    } ?>

    <h2>Edit Player Profile</h2>

    <?php
    $season = getSeasonInProgress();        
    $playerName = filter_input(INPUT_POST, "player_name");
    
    // Logic to get ID from name if not provided directly
    $playerId = filter_input(INPUT_POST, "player_id");
    if(empty($playerId) && !empty($playerName)) {
        $playerId = getPlayerId($playerName);
    }

    $action = filter_input(INPUT_POST, "action");

    switch ($action) {
        case 'edit_player':
            if (!empty($playerId)) {
                $player = getPlayer($playerId);
                if($player) {
                    displayEditForm($player);
                } else {
                    echo '<div class="advisory-box advisory-error">Player ID found but data could not be retrieved.</div>';
                    echo '<button class="ness-btn" onclick="window.location.href=\'manage-player.php\';">Return</button>';
                }
            } else {
                echo '<div class="advisory-box advisory-info">';
                echo "<p>Can't find a player by the name of '<strong>$playerName</strong>'.</p>";
                echo '</div>';
                echo '<button class="ness-btn" onclick="window.location.href=\'manage-player.php\';">Return</button>';
            }
            break;
            
        case 'confirm_save_player':
            $updatedPlayer = extractPlayer();
            $result = savePlayer($updatedPlayer);
            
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