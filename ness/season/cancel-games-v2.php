<?php
/**
 * Modernized Cancel Games Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Responsive UI
 * 3. Mobile Card View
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
require_once(dirname(__FILE__) . '/common.php');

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
        --warning-color: #ffc107;
        --warning-hover: #e0a800;
    }

    /* General Container */
    .ness-container {
        padding: 20px;
        background: #fff;
        max-width: 100%;
        margin: 0 auto;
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

    /* DataTables Customization */
    table.dataTable thead th {
        background-color: var(--theme-color) !important;
        color: white !important;
        padding: 12px;
    }
    
    /* Checkbox Styling */
    input[type="checkbox"] {
        transform: scale(1.2);
        cursor: pointer;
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

        /* Make checkbox row stand out */
        table.dataTable tbody td[data-label="Select"] {
            background: #fdfdfd;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #eee;
            color: var(--theme-color);
            font-weight: bold;
        }
        
        input[type="checkbox"] {
            transform: scale(1.5);
        }
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    $('#cancelTable').DataTable({
        responsive: true,
        paging: false,
        searching: false,
        info: false,
        ordering: true,
        columnDefs: [
            { orderable: false, targets: 0 } // Disable sorting on checkbox column
        ]
    });
});
</script>

<?php

// --- Logic Functions ---

function logGameCancellation($gameDate, $gameIds, $gameCount) {    
    date_default_timezone_set('America/Chicago');
    
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    
    $file = $dir . date("Y") . "_game_cancellations.txt";
    $current_user = wp_get_current_user();
    $contents = "[" . date("Y-m-d H:i:s") . "] ";
    if ($current_user->exists()) {
        $contents .= $current_user->user_login . "";
    } else {
        $contents .= "Unknown, (not logged in), ";
    }
    $contents .= " canceled $gameCount games from $gameDate WHERE game_id IN ($gameIds)" . PHP_EOL;
    file_put_contents($file, $contents, FILE_APPEND);  
}

function delimitGameIds($gameIds) {
    // If generic-functions has a helper, use it, otherwise use this logic
    $gameIdString = implode(',', array_map('intval', $gameIds));
    return $gameIdString;
}

function cancelGames($gameDate, $gameIds) {
    global $wpdb;
    
    // Safety check for empty array
    if (empty($gameIds)) return array("type" => "error", "msg" => "No games selected.");

    $delimitedGameIds = delimitGameIds($gameIds);
    $query = "UPDATE ness_games
              SET is_cancelled = true 
              WHERE game_id IN ($delimitedGameIds)";

    $gameCount = $wpdb->query($query);
    $error = $wpdb->last_error;
    
    if (!empty($error)) {
        return array("type" => "error", "msg" => "[cancelGames] UPDATE failed: $error");
    } else {
        logGameCancellation($gameDate, $delimitedGameIds, $gameCount);    
        return array("type" => "success", "msg" => "$gameCount unplayed games were cancelled successfully.");        
    }
}

function findGames($gameDate) {
    global $wpdb;
    $gamesRows = "";
    
    // Ensure constants are defined (usually in common.php), otherwise use defaults
    $not_bye = defined('NOT_A_BYE') ? NOT_A_BYE : "home_id != 0";
    $not_canceled = defined('NOT_ALREADY_CANCELED') ? NOT_ALREADY_CANCELED : "(is_cancelled IS NULL OR is_cancelled = 0)";
    $no_score = defined('NO_SCORE_RECORDED') ? NO_SCORE_RECORDED : "(home_score IS NULL AND visitor_score IS NULL)";

    $sql = "
        SELECT
            IFNULL(visitor_id,0) as visitor_id,
            IFNULL(home_id,0) as home_id,
            field_num,
            TIME_FORMAT(date_time, '%l:%i') game_time,
            game_id
        FROM ness_games 
        WHERE DATE(date_time) = '$gameDate'
        AND $not_bye
        AND $not_canceled
        AND $no_score
        ORDER by game_time ASC";
        
    $results = $wpdb->get_results($sql);    
    
    foreach($results as $game) {
        $visitor = determineTeamName($game->visitor_id);
        $home = determineTeamName($game->home_id);
        $gameId = $game->game_id;
        $gameTime = $game->game_time;
        
        $gamesRows .= "<tr>";
        $gamesRows .= "<td data-label='Select'>Cancel? <input type='checkbox' name='game_id[]' value='$gameId'></td>";
        $gamesRows .= "<td data-label='Time'>$gameTime</td>";
        $gamesRows .= "<td data-label='Visitor'>$visitor</td>";
        $gamesRows .= "<td data-label='Home'>$home</td>";
        $gamesRows .= "<td data-label='Field'>$game->field_num</td>";
        $gamesRows .= "</tr>" . PHP_EOL;
    }
    return $gamesRows;
}

function createUncancelledGameDateOptions($selectedDate) {
    global $wpdb;
    
    $not_bye = defined('NOT_A_BYE') ? NOT_A_BYE : "home_id != 0";
    $not_canceled = defined('NOT_ALREADY_CANCELED') ? NOT_ALREADY_CANCELED : "(is_cancelled IS NULL OR is_cancelled = 0)";
    $no_score = defined('NO_SCORE_RECORDED') ? NO_SCORE_RECORDED : "(home_score IS NULL AND visitor_score IS NULL)";

    $options = NULL;
    $query = "
        SELECT DISTINCT(DATE(date_time)) game_date
        FROM ness_games
        WHERE date_time >= SUBDATE(CURDATE(), 2)
        AND $not_bye
        AND $not_canceled
        AND $no_score
        ORDER BY 1";
        
    $results = $wpdb->get_results("$query");
    foreach($results as $result) {
        $date = $result->game_date;
        $selectedClause = (!empty($selectedDate) && $date === $selectedDate) ? "selected" : "";
        $options .= "<option value=\"$date\" $selectedClause>$date</option>" . PHP_EOL;
    }
    return $options;
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL);

$advisoryMessage = "Select the date of the games you want cancel";
$advisoryClass = "advisory-info";
$userAllowed = false;
$gameDate = NULL;
$gamesRows = "";

if (is_user_logged_in()) {
    $userAllowed = userIsBoardOrHigher();
    if ($userAllowed) {
        $gameDate = filter_input(INPUT_POST, "game_date");
        $cancelRequested = filter_input(INPUT_POST, "cancel_requested");
        
        // Step 2: Show Games List
        if (empty($cancelRequested) && !empty($gameDate)) {
            $advisoryMessage = "Select the <strong>$gameDate</strong> unplayed games you want to cancel.";
            $gamesRows = findGames($gameDate);
        } 
        // Step 3: Execute Cancellation
        else {
            $gamesToCancel = filter_input(INPUT_POST, "game_id", FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
            if (!empty($gamesToCancel)) {
                $result = cancelGames($gameDate, $gamesToCancel);            
                if ($result['type'] === 'error') {
                    $advisoryClass = "advisory-error";
                    $advisoryMessage = $result['msg'];
                } else {
                    $advisoryClass = "advisory-success";
                    $advisoryMessage = $result['msg'];
                }
                // Reset to start over
                $gamesRows = "";
                $gameDate = NULL;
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

$dateOptions = createUncancelledGameDateOptions($gameDate);

?>
<!DOCTYPE html>
<html>
<head>
<title>Cancel Games</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Cancel Games</h2>
    
    <?php if (!empty($advisoryMessage)) { ?>
        <div class="advisory-box <?php echo $advisoryClass; ?>">
            <?php echo $advisoryMessage; ?>
        </div>
    <?php } ?>

    <?php if ($userAllowed) { ?>

        <!-- STEP 1: Select Date -->
        <?php if (empty($gamesRows)) { ?>
            <form method="POST" class="filter-form">
                <div>
                    <label style="font-weight:bold; margin-right:10px;">Select Game Date:</label>
                    <select name="game_date">
                        <option value="">-- Choose Date --</option>
                        <?php echo($dateOptions);?>
                    </select>
                </div>
                <div style="margin-left:15px;">
                    <input class="ness-btn" type="submit" value="Find Games">
                </div>
            </form> 
        
        <!-- STEP 2: Select Games to Cancel -->
        <?php } else { ?>
            <form method="POST">
                <table id="cancelTable" class="display responsive nowrap" style="width:100%">
                  <thead>
                    <tr>
                        <th style="width:60px;">Select</th>
                        <th>Time</th>
                        <th>Visitor</th>
                        <th>Home</th>
                        <th>Field</th>
                    </tr>
                  </thead>
                  <tbody>
                      <?php echo($gamesRows) ?>
                  </tbody>
                </table>
                
                <div style="margin-top:20px; display:flex; gap:10px;">
                    <input type="hidden" name="game_date" value="<?php echo($gameDate) ?>">
                    <input type="hidden" name="cancel_requested" value="true">
                    
                    <input class="ness-btn" type="submit" value="Proceed with Cancellation" onclick="return confirm('Are you sure you want to cancel these games?');">
                    <button type="button" class="ness-btn ness-btn-secondary" onclick="window.history.back()">Cancel / Go Back</button>
                </div>
            </form> 
        <?php } ?>
    
    <?php } ?>

</div>

<?php get_footer(); ?>
</body>
</html>