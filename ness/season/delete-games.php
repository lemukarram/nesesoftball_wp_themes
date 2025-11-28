<?php
/**
 * Modernized Delete Games Page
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
        --danger-color: #dc3545;
        --danger-hover: #c82333;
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
            color: var(--danger-color);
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
    $('#deleteTable').DataTable({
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

function logGameDeletion($gameDate, $gameIds, $gameCount) {    
    date_default_timezone_set('America/Chicago');
    
    // Create logs directory if missing
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    
    $file = $dir . date("Y") . "_game_deletions.txt";
    $current_user = wp_get_current_user();
    $contents = "[" . date("Y-m-d H:i:s") . "] ";
    if ($current_user->exists()) {
        $contents .= $current_user->user_login . "";
    } else {
        $contents .= "Unknown, (not logged in), ";
    }
    $contents .= " deleted $gameCount games from $gameDate WHERE game_id IN ($gameIds)" . PHP_EOL;
    file_put_contents($file, $contents, FILE_APPEND);  
}

function deleteGames($gameDate, $gameIds) {
    global $wpdb;
    
    // generic-functions.php must provide delimitGameTimes, assuming it handles array to comma-string
    if (function_exists('delimitGameTimes')) {
        $delimitedGameTimes = delimitGameTimes($gameIds);
    } else {
        // Fallback if function missing
        $delimitedGameTimes = implode(',', array_map('intval', $gameIds));
    }

    $query = "DELETE FROM ness_games
              WHERE DATE(date_time) = '$gameDate' 
              AND game_id IN ($delimitedGameTimes)";
              
    $gameCount = $wpdb->query($query);
    $error = $wpdb->last_error;
    
    if (!empty($error)) {
        return array("type" => "error", "msg" => "[deleteGames] DELETE failed: $error");
    } else {
        logGameDeletion($gameDate, $delimitedGameTimes, $gameCount);    
        return array("type" => "success", "msg" => "$gameCount game(s) on $gameDate were deleted.");        
    }
}

function findGamesToDelete($gameDate) { 
    global $wpdb;
    $gamesRows = "";
    $sql = "
        SELECT
            game_id,
            visitor_id,
            home_id,
            field_num,
            TIME_FORMAT(date_time, '%l:%i') game_time
        FROM ness_games 
        WHERE DATE(date_time) = '$gameDate'
        ORDER by game_time";
    $results = $wpdb->get_results($sql);
    
    foreach($results as $game) {
        $visitor = determineTeamName($game->visitor_id);
        $home = determineTeamName($game->home_id);
        $gameId = $game->game_id;
        $gameTime = $game->game_time;
        
        $gamesRows .= "<tr>";
        $gamesRows .= "<td data-label='Select'>Delete? <input type='checkbox' name='game_ids[]' value='$gameId'></td>";
        $gamesRows .= "<td data-label='Time'>$gameTime</td>";
        $gamesRows .= "<td data-label='Visitor'>$visitor</td>";
        $gamesRows .= "<td data-label='Home'>$home</td>";
        $gamesRows .= "<td data-label='Field'>$game->field_num</td>";
        $gamesRows .= "</tr>" . PHP_EOL;
    }
    return $gamesRows;
}

function createGameDateOptions($selectedDate) {
    global $wpdb;
    $options = NULL;
    $query = "
        SELECT DISTINCT(DATE(date_time)) game_date
        FROM ness_games
        WHERE date_time >= SUBDATE(CURDATE(), 2)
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
error_reporting(E_ALL); // Show errors during dev

$advisoryMessage = "Select the date of the games you want to delete";
$advisoryClass = "advisory-info";
$userAllowed = false;
$gameDate = NULL;
$gamesRows = ""; // Stores HTML rows

if (is_user_logged_in()) {
    $userAllowed = userIsEditorOrHigher();
    if ($userAllowed) {
        $gameDate = filter_input(INPUT_POST, "game_date");
        $deleteRequested = filter_input(INPUT_POST, "delete_requested");
        
        // Step 2: Show Games List
        if (empty($deleteRequested) && !empty($gameDate)) {
            $advisoryMessage = "Select the <strong>$gameDate</strong> games you want to delete.";
            $gamesRows = findGamesToDelete($gameDate);
        } 
        // Step 3: Execute Delete
        else {
            $gamesToDelete = filter_input(INPUT_POST, "game_ids", FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
            if (!empty($gamesToDelete)) {
                $result = deleteGames($gameDate, $gamesToDelete);            
                if ($result['type'] === 'error') {
                    $advisoryClass = "advisory-error";
                    $advisoryMessage = $result['msg'];
                } else {
                    $advisoryClass = "advisory-success";
                    $advisoryMessage = $result['msg'];
                }
                // Reset state to allow picking a new date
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

$dateOptions = createGameDateOptions($gameDate);

?>
<!DOCTYPE html>
<html>
<head>
<title>Delete Games</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Delete Games</h2>
    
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
        
        <!-- STEP 2: Select Games to Delete -->
        <?php } else { ?>
            <form method="POST">
                <table id="deleteTable" class="display responsive nowrap" style="width:100%">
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
                    <input type="hidden" name="delete_requested" value="true">
                    
                    <input class="ness-btn ness-btn-danger" type="submit" value="Permanently Delete Selected" onclick="return confirm('Are you sure you want to delete these games?');">
                    <button type="button" class="ness-btn ness-btn-secondary" onclick="window.history.back()">Cancel / Go Back</button>
                </div>
            </form> 
        <?php } ?>
    
    <?php } ?>

</div>

<?php get_footer(); ?>
</body>
</html>