<?php
/**
 * Modernized Change Game Report Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Multi-step Responsive UI
 * 3. Styled Edit Form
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
require_once(dirname(__FILE__) . '/common.php');

// Define constants if not already defined (safety check)
if (!defined("DAY_INTERVAL")) define("DAY_INTERVAL", 2); 

// --- CSS & JS Injection ---
?>
<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css">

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
        max-width: 100%;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    h2, h3, h4 { color: var(--theme-color) !important; margin-top: 0; }
    
    /* Buttons */
    .ness-btn {
        background-color: var(--theme-color) !important;
        color: white !important;
        border: none;
        padding: 10px 20px;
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
        align-items: center;
        gap: 15px;
        background: var(--light-bg);
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        border-left: 5px solid var(--theme-color);
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    
    .filter-form select {
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        min-width: 200px;
        height: 40px;
    }

    /* Edit Form Card */
    .edit-card {
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 25px;
        max-width: 500px;
        margin: 0 auto; /* Center it */
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .form-group {
        margin-bottom: 15px;
    }
    
    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
        color: #555;
    }
    
    .form-group input[type="number"] {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 1rem;
    }
    
    .time-inputs {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .time-inputs input {
        width: 70px !important;
        text-align: center;
    }

    /* DataTables Customization */
    table.dataTable thead th {
        background-color: var(--theme-color) !important;
        color: white !important;
        padding: 12px;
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

    /* Mobile Card View */
    @media screen and (max-width: 768px) {
        table.dataTable thead { display: none; }
        
        table.dataTable tbody tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-top: 4px solid var(--theme-color) !important;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            background: #fff;
            padding: 15px;
        }
        
        table.dataTable tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding: 10px 0;
            text-align: right;
        }
        
        table.dataTable tbody td:last-child { border-bottom: none; }

        /* Label injection */
        table.dataTable tbody td:before {
            content: attr(data-label);
            font-weight: bold;
            color: #555;
            text-align: left;
            margin-right: 15px;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        
        /* Action Button centering */
        table.dataTable tbody td[data-label="Action"] {
            justify-content: center;
            padding-top: 15px;
        }
        table.dataTable tbody td[data-label="Action"]:before { display: none; }
        
        .ness-btn { width: 100%; margin-top: 5px; }
        .time-inputs { justify-content: space-between; }
        .time-inputs input { width: 45% !important; }
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    $('#gamesTable').DataTable({
        responsive: true,
        paging: false,
        searching: false,
        info: false,
        ordering: false // Keep original order
    });
});
</script>

<?php

// --- Logic Functions ---

function logGameReportChange($gameId, $visitorScore, $homeScore, $startTime) {    
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    
    $file = $dir . date("Y") . "_game_report_changes.txt";
    $current_user = wp_get_current_user();
    $contents = date("Y-m-d, H:i:s") . ", ";
    if ($current_user->exists()) {
        $contents .= $current_user->user_firstname . " " . $current_user->user_lastname . ", (" . $current_user->user_login . "), ";
    } else {
        $contents .= "Unknown, (not logged in), ";
    }
    $contents .= "report for game_id = $gameId updated: visitor = $visitorScore, home = $homeScore, actual_start_time = $startTime" . PHP_EOL;
    file_put_contents($file, $contents, FILE_APPEND);  
}

function updateScore($season, $inputPost) {
    global $wpdb;
    
    $gameId = $inputPost['game_id'];
    $vistorScore = $inputPost['visitor_score'];
    $homeScore = $inputPost['home_score'];
    $startHours = $inputPost['actual_start_hours'];
    $startMinutes = $inputPost['actual_start_minutes'];
    $startTime = date("H:i", strtotime($startHours . ":" . $startMinutes . " PM"));
    
    logGameReportChange($gameId, $vistorScore, $homeScore, $startTime);
    
    $result = $wpdb->query($wpdb->prepare("
                        UPDATE ness_games
                        SET visitor_score = %d, 
                            home_score = %d,
                            actual_start = %s 
                        WHERE season = %s AND game_id = %d",
                        $vistorScore, $homeScore, $startTime, 
                        $season, $gameId));

    if ($result === false) {
        return array("type" => "error", "msg" => "Score update failed: " . $wpdb->last_error);
    } else {
        return array("type" => "success", "msg" => "Game score updated successfully (V: $vistorScore - H: $homeScore)."); 
    }
}

function generateGameRows($gameDate) {
    global $wpdb;
    $gamesRows = "";
    
    // Ensure constants are defined
    $not_bye = defined('NOT_A_BYE') ? NOT_A_BYE : "home_id != 0";
    $not_canceled = defined('NOT_ALREADY_CANCELED') ? NOT_ALREADY_CANCELED : "(is_cancelled IS NULL OR is_cancelled = 0)";

    $sql = "
        SELECT
            game_id,
            visitor_id,
            home_id,
            field_num,
            TIME_FORMAT(date_time, '%l:%i') as scheduled_start,
            TIME_FORMAT(actual_start, '%l:%i') as actual_start,
            visitor_score,
            home_score
        FROM ness_games 
        WHERE DATE(date_time) = '$gameDate'
        AND $not_bye
        AND $not_canceled";
        
    $results = $wpdb->get_results($sql);
    
    foreach($results as $game) {
        $score = "$game->visitor_score-$game->home_score";
        $visitor = getTeamName($game->visitor_id);
        $home = getTeamName($game->home_id);
        
        $gamesRows .= "<tr>";
        $gamesRows .= "<td data-label='Date'>$gameDate</td>";
        $gamesRows .= "<td data-label='Sched'>$game->scheduled_start</td>";
        $gamesRows .= "<td data-label='Actual'>$game->actual_start</td>";
        $gamesRows .= "<td data-label='Visitor'>$visitor</td>";
        $gamesRows .= "<td data-label='Home'>$home</td>";
        $gamesRows .= "<td data-label='Field'>$game->field_num</td>";
        $gamesRows .= "<td data-label='Score'>$score</td>";
        $gamesRows .= "<td data-label='Action'>
                        <form method='post' action='' style='margin:0;'>
                            <input type='hidden' name='game_id' value='". $game->game_id . "'>
                            <input type='hidden' name='game_date' value='". $gameDate . "'>
                            <input class='ness-btn' type='submit' value='Change'>
                        </form>
                     </td>";
        $gamesRows .= "</tr>". PHP_EOL;
    }
    return $gamesRows;
}

function createCompletedGameDateOptions($selectedDate = NULL) {
    global $wpdb;
    $options = "";
    
    $query = "
        SELECT DISTINCT(DATE(date_time)) game_date
        FROM ness_games
        WHERE season = '" . getSeasonInProgress() . "'
        AND visitor_score >= 0 and home_score >=0
        ORDER BY 1 DESC";
        
    $results = $wpdb->get_results("$query");
    
    if (empty($results)) return "";

    foreach($results as $result) {
        $date = $result->game_date;
        $selectedClause = (!empty($selectedDate) && $date === $selectedDate) ? "selected" : "";
        $options .= "<option value=\"$date\" $selectedClause>$date</option>" . PHP_EOL;
    }
    return $options;
}

function getGameDetails($season, $gameId) {
    global $wpdb;
    $sql = "
        SELECT
            visitor_id,
            home_id,
            TIME_FORMAT(actual_start, '%h:%i') as actual_start,
            visitor_score,
            home_score
        FROM ness_games 
        WHERE season = '$season'
        AND game_id = $gameId ";
        
    $result = $wpdb->get_row($sql);
    $actualStart = $result->actual_start;
    $actualHour = ltrim(substr($actualStart, 0, 2), '0');
    $actualMinute = substr($actualStart, 3, 2);
    
    // Return form HTML
    $game = "<div class='edit-card'>
                <form method='post' action=''>
                    <h3 style='border-bottom:1px solid #eee; padding-bottom:10px; margin-bottom:20px;'>Edit Game Score</h3>
                    <input type='hidden' name='game_id' value='". $gameId . "'>
                    
                    <div class='form-group'>
                        <label for='visitor_score'>" . getTeamName($result->visitor_id) . " (Visitor)</label>
                        <input type='number' name='visitor_score' min='0' max='99' value='". $result->visitor_score . "'>
                    </div>
                    
                    <div class='form-group'>
                        <label for='home_score'>" . getTeamName($result->home_id) . " (Home)</label>
                        <input type='number' name='home_score' min='0' max='99' value='". $result->home_score . "'>
                    </div>
                    
                    <div class='form-group'>
                        <label>Actual Start Time (PM)</label>
                        <div class='time-inputs'>
                            <input name='actual_start_hours' type='number' min='1' max='12' value='{$actualHour}' />
                            <span style='font-weight:bold;'>:</span>
                            <input name='actual_start_minutes' type='number' min='0' max='59' value='{$actualMinute}' />
                            <span>PM</span>
                        </div>
                    </div>
                    
                    <div style='margin-top:25px; display:flex; gap:10px; justify-content: flex-end;'>
                        <button class='ness-btn' type='submit'>Update</button>
                        <button class='ness-btn ness-btn-secondary' type='button' onclick='window.history.back()'>Cancel</button>
                    </div>
                </form>
            </div>";
    return $game;
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL);

$advisoryMessage = "No games were completed within the past " . DAY_INTERVAL . " days.";
$advisoryClass = "advisory-info";
$season = getSeasonInProgress();
$userAllowed = false;

// State Variables
$viewState = 'initial'; // initial, select_game, edit_game
$candidateGamesRows = "";
$editFormHTML = "";
$dateOptions = "";

if (is_user_logged_in()) {
    $userAllowed = userIsBoardOrHigher();
    if ($userAllowed) {
        $inputPost = filter_input_array(INPUT_POST);
        
        // 1. Check if Update Submitted
        if (!empty($inputPost) && isset($inputPost['visitor_score'])) {
             $result = updateScore($season, $inputPost);
             if ($result['type'] === 'error') {
                 $advisoryClass = "advisory-error";
                 $advisoryMessage = $result['msg'];
             } else {
                 $advisoryClass = "advisory-success";
                 $advisoryMessage = $result['msg'];
             }
             $viewState = 'initial'; // Return to start
        }
        // 2. Check if Game Selected for Editing
        elseif (!empty($inputPost) && isset($inputPost['game_id']) && isset($inputPost['game_date'])) {
             $gameId = $inputPost['game_id'];
             $advisoryMessage = "Enter the correct values below:";
             $editFormHTML = getGameDetails($season, $gameId);
             $viewState = 'edit_game';
        }
        // 3. Check if Date Selected
        elseif (!empty($inputPost) && isset($inputPost['game_date'])) {
             $gameDate = $inputPost['game_date'];
             $advisoryMessage = "Select the game you want to modify:";
             $candidateGamesRows = generateGameRows($gameDate);
             $dateOptions = createCompletedGameDateOptions($gameDate);
             $viewState = 'select_game';
        }
        // 4. Initial State
        else {
             $dateOptions = createCompletedGameDateOptions();
             if (!empty($dateOptions)) {
                 $advisoryMessage = "Select the date the game was played:";
                 $viewState = 'initial';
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
<title>Change Game Report</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Change Game Report</h2>
    
    <?php if (!empty($advisoryMessage)) { ?>
        <div class="advisory-box <?php echo $advisoryClass; ?>">
            <?php echo $advisoryMessage; ?>
        </div>
    <?php } ?>

    <?php if ($userAllowed) { ?>

        <!-- VIEW: Edit Game Form -->
        <?php if ($viewState === 'edit_game') { ?>
            <?php echo $editFormHTML; ?>
        
        <!-- VIEW: Select Date (Initial) OR Select Game -->
        <?php } else { ?>
            
            <!-- Date Selector -->
            <form method="post" action="" class="filter-form">
                <div>
                    <label style="font-weight:bold; margin-right:10px;">Game Date:</label>
                    <select name="game_date">
                        <?php echo($dateOptions);?>
                    </select>
                </div>
                <div style="margin-left:15px;">
                    <input class="ness-btn" type="submit" value="Find Games">
                </div>
            </form>

            <!-- Games Table (Only shown after date selection) -->
            <?php if ($viewState === 'select_game' && !empty($candidateGamesRows)) { ?>
                <table id="gamesTable" class="display responsive nowrap" style="width:100%">
                  <thead>
                    <tr>
                        <th>Date</th>
                        <th>Scheduled</th>
                        <th>Actual</th>
                        <th>Visitor</th>
                        <th>Home</th>
                        <th>Field</th>
                        <th>Score</th>
                        <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                      <?php echo $candidateGamesRows; ?>
                  </tbody>
                </table>
                <div style="margin-top:20px;">
                    <button class="ness-btn ness-btn-secondary" onclick="window.location.href='change-game-report.php'">Reset / Start Over</button>
                </div>
            <?php } ?>

        <?php } ?>
    
    <?php } ?>

</div>

<?php get_footer(); ?>
</body>
</html>