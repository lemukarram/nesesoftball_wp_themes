<?php
/**
 * Modernized Replace TBD Team Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Multi-step Responsive UI
 * 3. Theme Color #588157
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
require_once(dirname(__FILE__) . '/common.php');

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
        max-width: 800px;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    h2 { color: var(--theme-color) !important; margin-top: 0; }
    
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
        text-decoration: none;
        display: inline-block;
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

    /* Flexbox Search Form */
    .filter-form {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 15px;
        background: var(--light-bg);
        padding: 25px;
        border-radius: 8px;
        margin-bottom: 25px;
        border-left: 5px solid var(--theme-color);
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    
    .form-group {
        flex: 1;
        min-width: 250px;
        display: flex;
        flex-direction: column;
    }
    
    .form-group label {
        font-weight: bold;
        margin-bottom: 8px;
        color: #555;
    }
    
    .filter-form select {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        width: 100%;
        height: 42px;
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

    /* Mobile Responsive */
    @media screen and (max-width: 768px) {
        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }
        .ness-btn { width: 100%; margin-top: 10px; }
    }
</style>

<?php

// --- Logic Functions ---

function logTbdChange($gameId, $visitorId, $homeId) {    
    date_default_timezone_set("America/Chicago");
    
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    
    $file = $dir . date("Y") . "_TBD_replacements.txt";
    $current_user = wp_get_current_user();
    $contents = date("Y-m-d, H:i:s") . ", ";
    if ($current_user->exists()) {
        $contents .= $current_user->user_firstname . " " . $current_user->user_lastname . ", (" . $current_user->user_login . "), ";
    } else {
        $contents .= "Unknown, (not logged in), ";
    }
    
    $visitor = getTeamName($visitorId);
    $home = getTeamName($homeId);
    $contents .= "TBD vs $home (game_id = $gameId) changed to $visitor vs $home" . PHP_EOL;
    file_put_contents($file, $contents, FILE_APPEND);  
}

function updateVisitorId($season, $gameId, $visitorId) {
    global $wpdb;
    
    $homeId = $wpdb->get_var( "SELECT home_id FROM ness_games WHERE season = '$season' AND game_id = $gameId" );
    
    logTbdChange($gameId, $visitorId, $homeId);
    
    $result = $wpdb->query($wpdb->prepare("
                        UPDATE ness_games
                        SET visitor_id = %d 
                        WHERE season = %s AND game_id = %d",
                        $visitorId, $season, $gameId));

    if ($result === false) {
        return array("type" => "error", "msg" => "TBD update failed: " . $wpdb->last_error);
    } else {
        $visitor = getTeamName($visitorId);
        $home = getTeamName($homeId);
        return array("type" => "success", "msg" => "Successfully changed TBD vs $home to <strong>$visitor</strong> vs $home"); 
    }
}

function createTbdOptions($season) {
    global $wpdb;
    $options = "";
    
    // Find all games where visitor is 'TBD'
    $query = "
        SELECT game_id,
               DATE_FORMAT(date_time, '%W %c/%d @ %l:%i PM') as date_time, 
               home_id
        FROM `ness_games` 
        WHERE season = '$season' AND visitor_id = 
            (select team_id from ness_teams where season = '$season' and name = 'TBD')
        ORDER BY date_time ASC";
        
    $results = $wpdb->get_results("$query");
    
    if (empty($results)) return "";

    foreach($results as $result) {
        $date = $result->date_time;
        $homeName = getTeamName($result->home_id);
        $gameId = $result->game_id;
        $options .= "<option value=\"$gameId\">$date, TBD vs $homeName</option>" . PHP_EOL;
    }
    return $options;
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL);

$advisoryMessage = "No TBD games were found for this season.";
$advisoryClass = "advisory-info";
$season = getSeasonInProgress();
$userAllowed = false;

// State Variables
$viewState = 'initial'; // initial, select_team
$tdbOptions = "";
$gameId = "";

if (is_user_logged_in()) {
    $userAllowed = userIsEditorOrHigher();
    if ($userAllowed) {
        $inputPost = filter_input_array(INPUT_POST);
        
        // 1. Process Update (Step 2 Complete)
        if (!empty($inputPost) && isset($inputPost['team_id']) && isset($inputPost['game_id'])) {
            $gameId = $inputPost['game_id'];
            $teamId = $inputPost['team_id'];
            
            $result = updateVisitorId($season, $gameId, $teamId);
            
            if ($result['type'] === 'error') {
                $advisoryClass = "advisory-error";
                $advisoryMessage = $result['msg'];
            } else {
                $advisoryClass = "advisory-success";
                $advisoryMessage = $result['msg'];
            }
            
            // Check if there are more TBD games left
            $tdbOptions = createTbdOptions($season);
            if (!empty($tdbOptions)) {
                $viewState = 'initial';
                // Append instruction to success message
                $advisoryMessage .= "<br>Select another TBD game below to continue.";
            } else {
                $viewState = 'done';
                $advisoryMessage .= "<br>All TBD games for this season have been assigned!";
            }
        }
        
        // 2. Process Game Selection (Step 1 Complete -> Show Step 2)
        elseif (!empty($inputPost) && isset($inputPost['game_id'])) {
            $gameId = $inputPost['game_id'];
            $advisoryMessage = "Which team should replace 'TBD' in this game?";
            $teamOptions = createTeamOptions($season);
            $viewState = 'select_team';
        }
        
        // 3. Initial Display (Step 1)
        else {
            $tdbOptions = createTbdOptions($season);
            if (!empty($tdbOptions)) {
                $advisoryMessage = "Which TBD game do you want to replace?";
                $viewState = 'initial';
            } else {
                $viewState = 'done'; // No TBD games found
            }
        }
    } else {
        $advisoryClass = "advisory-error";
        $advisoryMessage = "You do not have privileges to use this page.";
    }
} else {
    $advisoryClass = "advisory-error";
    $advisoryMessage = "You must <a href=\"" . wp_login_url(get_permalink()) . "\">log in</a> to use this page.";
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Replace TBD Team</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Replace TBD Team</h2>
    
    <?php if (!empty($advisoryMessage)) { ?>
        <div class="advisory-box <?php echo $advisoryClass; ?>">
            <?php echo $advisoryMessage; ?>
        </div>
    <?php } ?>

    <?php if ($userAllowed) { ?>

        <!-- VIEW: Step 1 - Select Game -->
        <?php if ($viewState === 'initial') { ?>
            <form method="post" action="" class="filter-form">
                <div class="form-group">
                    <label>Select TBD Game:</label>
                    <select name="game_id">
                        <?php echo($tdbOptions);?>
                    </select>
                </div>
                <div>
                    <button class="ness-btn" type="submit">Proceed to Selection</button>
                </div>
            </form>
        
        <!-- VIEW: Step 2 - Select Team -->
        <?php } elseif ($viewState === 'select_team') { ?>
            <form method="post" action="" class="filter-form">
                <input type='hidden' name='game_id' value='<?php echo $gameId ?>'>
                <div class="form-group">
                    <label>Select Replacement Team:</label>
                    <select name="team_id">
                        <option value="">-- Choose Team --</option>
                        <?php echo($teamOptions);?>
                    </select>
                </div>
                <div style="display:flex; gap:10px;">
                    <button class="ness-btn" type="submit">Replace TBD</button>
                    <button type="button" class="ness-btn ness-btn-secondary" onclick="window.history.back()">Cancel</button>
                </div>
            </form>
            
        <?php } ?>
        
    <?php } ?>

</div>

<?php get_footer(); ?>
</body>
</html>