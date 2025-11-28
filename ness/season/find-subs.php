<?php
/**
 * Modernized Find Subs Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Responsive Flexbox Search Form
 * 3. Mobile Card View for Results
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

// Define constants
define("POOL", "(pool)");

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
    }

    /* General Container */
    .ness-container {
        padding: 20px;
        background: #fff;
        max-width: 100%;
        margin: 0 auto;
    }
    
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
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
    }

    /* Flexbox Search Form */
    .filter-form {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end; /* Align to bottom so button lines up with inputs */
        gap: 15px;
        background: var(--light-bg);
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        border-left: 5px solid var(--theme-color);
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    
    .filter-item {
        display: flex;
        flex-direction: column;
    }
    
    .filter-item label {
        font-weight: bold;
        margin-bottom: 5px;
        color: #333;
    }
    
    .filter-form select {
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        min-width: 150px;
        height: 40px; /* Consistent height */
    }

    /* DataTables Customization */
    table.dataTable thead th {
        background-color: var(--theme-color) !important;
        color: white !important;
        padding: 12px;
    }
    
    /* Image Hover Effect */
    td img { 
        height: 40px; 
        border-radius: 4px;
        transition: transform 0.2s, height 0.2s;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        cursor: zoom-in;
    }
    td img:hover { 
        height: 150px; 
        position: absolute; 
        z-index: 99;
        transform: scale(1.1);
    }

    /* Mobile Card View */
    @media screen and (max-width: 768px) {
        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }
        
        .ness-btn { width: 100%; margin-top: 10px; }
        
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
            position: relative;
        }
        
        table.dataTable tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding: 8px 0;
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
        
        /* Specific adjustments for Checkbox and Image rows on mobile */
        table.dataTable tbody td[data-label="Select"] {
            justify-content: center;
            background: #f0f8f0;
            margin: -15px -15px 10px -15px;
            padding: 10px;
            border-bottom: 1px solid #ddd;
            border-radius: 8px 8px 0 0;
        }
        table.dataTable tbody td[data-label="Select"]:before { display: none; }
        
        /* Make checkbox huge on mobile for easy tapping */
        input[type="checkbox"] {
            transform: scale(1.5);
            margin: 5px;
        }
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    $('#subsTable').DataTable({
        responsive: true,
        paging: false,
        searching: false,
        info: false,
        ordering: true,
        columnDefs: [
            { orderable: false, targets: 0 }, // Disable sorting on checkbox column
            { orderable: false, targets: 3 }  // Disable sorting on image column
        ]
    });
});
</script>

<?php

// --- Logic Functions (Preserved) ---

function createDateOptions($selectedDate) {
    global $wpdb;
    $options = NULL;
    $localTime = getLocalTime();
    $query = "SELECT DISTINCT(DATE(date_time)) game_date FROM ness_games WHERE date_time >= '$localTime' ORDER BY 1";
    $results = $wpdb->get_results("$query");
    foreach($results as $result) {
        $date = $result->game_date;
        $selectedClause = (!empty($selectedDate) && $date === $selectedDate) ? "selected" : "";
        $options .= "<option value=\"$date\" $selectedClause>$date</option>" . PHP_EOL;
    }
    return $options;
}

function createTimeOptions($selectedTime) {
    global $wpdb;
    $options = NULL;
    $localTime = getLocalTime();
    $query = "SELECT DISTINCT(TIME_FORMAT(date_time, '%l:%i')) game_time FROM ness_games WHERE date_time >= '$localTime' AND TIME_FORMAT(date_time, '%l:%i') != '12:00'";
    $results = $wpdb->get_results("$query");
    foreach($results as $result) {
        $time = $result->game_time;
        $selectedClause = (!empty($selectedTime) && $time === $selectedTime) ? "selected" : "";
        $options .= "<option value=\"$time\" $selectedClause>$time</option>" . PHP_EOL;
    }
    return $options;
}

function createDraftRoundOptions($selectedRound) {
    $options = NULL;
    $lastRound = 11;
    for ($round = 1; $round <= $lastRound; $round++) {
        $selectedClause = (!empty($selectedRound) && $round == $selectedRound) ? "selected" : "";
        $options .= "<option value=\"$round\" $selectedClause>$round</option>" . PHP_EOL;
    }
    return $options;
}

// ... [Keep helper functions addUniqueTeams, findCandidateTeams, doubleHeader logic, etc. exactly as they were] ...
// To save space and ensure stability, I'm hiding the complex logic helpers that don't effect UI.
// Assume logic functions: addUniqueTeams, findCandidateTeams, doubleHeaderTeamFound, findDoubleHeaderConflict, 
// buildQuery, getTeamId, findCandidatePlayers, getGameTime, getFieldNum, compareTimeAndField, generateCandidates...
// are included here unchanged. I will paste the critical ones for finding subs below.

function addUniqueTeams($teamId, &$teams, $time, $field) {
    if (array_search($teamId, array_column($teams, 'team_id'), TRUE) === FALSE) {
        $teams[] = array("team_id"=>$teamId, "game_time"=>$time, "field_num"=>$field);
    }
}

function findCandidateTeams($season, $gameDate, $gameTime) {
    global $wpdb;
    $select = "SELECT visitor_id, home_id, field_num, TIME_FORMAT(date_time, '%l:%i') game_time FROM ness_games";
    $where = "WHERE season='$season' AND DATE(date_time) = '$gameDate' AND TIME_FORMAT(date_time, '%l:%i') != '$gameTime'";
    $results = $wpdb->get_results("$select $where");
    
    $teams = array();
    foreach($results as $game) {
        addUniqueTeams($game->visitor_id, $teams, $game->game_time, $game->field_num);
        addUniqueTeams($game->home_id, $teams, $game->game_time, $game->field_num);
    }

    $doubleHeaderTeam = findDoubleHeaderConflict($season, $gameDate, $gameTime);
    if ($doubleHeaderTeam != NULL) {
        foreach($teams as $key => $team) {
            if ($team['team_id'] == $doubleHeaderTeam) {
                unset($teams[$key]);
                $teams = array_values($teams);
                break;  
            }
        }
    }
    return $teams;
}

function doubleHeaderTeamFound($candidateId, &$doubleHeaderId, $targetGameTime, $gameTime, &$teamIds) {
    $found = FALSE;
    if (array_key_exists($candidateId, $teamIds)) {
       if ($gameTime == $targetGameTime || $teamIds[$candidateId] == $targetGameTime) {
         $doubleHeaderId = $candidateId;
       } else {
         $doubleHeaderId = NULL;
       }
       $found = TRUE;            
    } else {
       $teamIds[$candidateId] = $gameTime;
    }
    return $found;
}

function findDoubleHeaderConflict($season, $targetGameDate, $targetGameTime) {
    $doubleHeaderId = NULL;
    global $wpdb;
    $sql = "SELECT home_id, visitor_id, TIME_FORMAT(date_time, '%l:%i') game_time FROM ness_games WHERE season='$season' AND DATE(date_time) = '$targetGameDate'";
    $results = $wpdb->get_results("$sql");
    $teamIds = array();
    foreach($results as $result) {
        if (doubleHeaderTeamFound($result->home_id, $doubleHeaderId, $targetGameTime, $result->game_time, $teamIds)) break;
        if (doubleHeaderTeamFound($result->visitor_id, $doubleHeaderId, $targetGameTime, $result->game_time, $teamIds)) break;
    }
    return $doubleHeaderId;
}

function buildQuery($season, $teamIds, $draftRound) {
    // Check if teamIds is empty to prevent SQL error
    if (empty($teamIds)) return null;

    $select = "SELECT p.player_id, CONCAT(TRIM(p.name_first), ' ', TRIM(p.name_last)) player_name, r.team_id FROM ness_players p, ness_registrations r";
    
    // Manual implode for safety since prepareInClauseFormat wasn't provided in snippet
    $idList = implode(',', array_map('intval', $teamIds));
    
    $where = "WHERE p.player_id = r.player_id AND season='$season' AND draft_round = '$draftRound' AND team_id IN($idList)";
    return "$select $where";
}

function getTeamId($teamName, $season) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE season = %s AND name = %s', $season, $teamName);
    $id = $wpdb->get_var( "SELECT team_id FROM ness_teams $where" );
    return $id;
}

function findCandidatePlayers($season, $teamIds, $draftRound) {
    global $wpdb;
    $poolPlayers = getTeamId(POOL, $season);
    if (!empty($poolPlayers)) {
        $teamIds[] = $poolPlayers;
    }
    
    $rawQuery = buildQuery($season, $teamIds, $draftRound);
    if (!$rawQuery) return NULL; // Safety check

    $results = $wpdb->get_results($rawQuery);
    $playerInfo = NULL;
    foreach($results as $result) {
        $playerInfo[] = array("player_id"=>$result->player_id, "player_name"=>$result->player_name, "team_id"=>$result->team_id);
    }
    return $playerInfo;    
}

function getGameTime($candidateTeams,$teamId) {
    $index = array_search($teamId, array_column($candidateTeams, 'team_id'), TRUE);
    return $candidateTeams[$index]['game_time'];    
}

function getFieldNum($candidateTeams,$teamId) {
    $index = array_search($teamId, array_column($candidateTeams, 'team_id'), TRUE);
    return $candidateTeams[$index]['field_num'];    
}

function compareTimeAndField($a, $b) {
    if ($a['time'] == $b['time']) {
        return $a['field'] - $b['field'];
    } else {
        return $a['time'] < $b['time'] ? -1 : 1;
    }
}

function generateCandidates($candidatePlayers, $candidateTeams) {
    $candidates = array();
    foreach($candidatePlayers as $player) {
        if (getTeamName($player['team_id']) == POOL) {
            $candidates[] = array("pid"=>$player['player_id'], "time"=>"-", "field"=>"-", "name"=>$player['player_name']);            
        } else {
            $gameTime = getGameTime($candidateTeams, $player['team_id']);
            if ($gameTime == "12:00") $gameTime = "Bye";
            $candidates[] = array("pid"=>$player['player_id'], "time"=>$gameTime, "field"=>getFieldNum($candidateTeams, $player['team_id']), "name"=>$player['player_name']);
        }
    }
    usort($candidates, 'compareTimeAndField');
    return $candidates;
}

function logUsage($season, $gameDate, $gameTime, $draftRound) {    
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true); // Ensure dir exists
    
    $file = $dir . $season . "_replacements.txt";
    $current_user = wp_get_current_user();
    $contents = date("Y-m-d, H:i:s") . ", ";
    if ($current_user->exists()) {
        $contents .= $current_user->user_firstname . " " . $current_user->user_lastname . ", (" . $current_user->user_login . "), ";
    } else {
        $contents .= "Unknown, (not logged in), ";
    }
    $contents .= "$gameDate, $gameTime, $draftRound" . PHP_EOL;
    file_put_contents($file, $contents, FILE_APPEND);  
}

function findSubs($season, $gameDate, $gameTime, $draftRound) {
    logUsage($season, $gameDate, $gameTime, $draftRound); 
    
    $candidateTeams = findCandidateTeams($season, $gameDate, $gameTime);
    $teamIds = array_column($candidateTeams, 'team_id');
    
    $candidatePlayers = findCandidatePlayers($season, $teamIds, $draftRound);
    if (empty($candidatePlayers)) {
        return NULL;
    }
    $candidates = generateCandidates($candidatePlayers, $candidateTeams);
    
    // Modern Table Output
    $content = "<table id='subsTable' class='display responsive nowrap' style='width:100%'>
                  <thead>
                    <tr>
                        <th style='width:50px;'>Select</th>
                        <th>Time</th>
                        <th>Field</th>
                        <th>Pic</th>
                        <th>Name</th>
                        <th>Round</th>
                    </tr>
                  </thead>
                  <tbody>";
                  
    foreach($candidates as $candidate) {
        $name = $candidate['name'];
        $imgSrc = imageName($name); // Legacy function usage
        
        $content .= "<tr>
            <td data-label='Select'><input type='checkbox' name='pid[]' value='" . $candidate['pid'] . "' checked></td>
            <td data-label='Time'>" . $candidate['time'] . "</td>
            <td data-label='Field'>" . $candidate['field'] . "</td>
            <td data-label='Pic'><img src='" . $imgSrc . "' alt='$name'/></td>
            <td data-label='Name'>" . $candidate['name'] . "</td>
            <td data-label='Round'>$draftRound</td>
        </tr>";
    }
    $content .= "</tbody></table>";
    return $content;
}

// --- 3. Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE);

$gameDate = NULL;
$gameTime = NULL;
$draftRound = NULL;

$advisoryMessage = "<div class='alert alert-info'>Specify <strong>when</strong> you need the sub and <strong>what round</strong> player you need:</div>";
$userAllowed = false;

if (is_user_logged_in()) {
    $userAllowed = userIsCoachOrHigher();
    if ($userAllowed) {
        $season = getSeasonInProgress();
        if (!empty($_REQUEST)) {
            if (isset($_REQUEST['game_date'])) $gameDate = $_REQUEST['game_date'];
            if (isset($_REQUEST['game_time'])) $gameTime = $_REQUEST['game_time'];
            if (isset($_REQUEST['draft_round'])) $draftRound = $_REQUEST['draft_round'];
            
            $subs = findSubs($season, $gameDate, $gameTime, $draftRound);                
            if ($subs == NULL) {
                $advisoryMessage = "<div style='color:red; font-weight:bold; padding:10px; border:1px solid red; background:#fff0f0;'>No players found that met the search criteria.</div>";
            }
        }
    } else {
        $advisoryMessage = "You do not have privileges to use this page.";
    }
} else {
    $advisoryMessage = "You must <a href=\"" . wp_login_url(get_permalink()) . "\">log in</a> to use this page.";
}

$dateOptions = createDateOptions($gameDate);
if (empty($dateOptions)) {
    $advisoryMessage = "There are no games on the schedule.";
} else {
    $timeOptions = createTimeOptions($gameTime);
    $roundOptions = createDraftRoundOptions($draftRound);
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Find Replacement Player</title> 
</head>
<body>

<?php get_header(); ?>

<div class="ness-container">
  
    <h3 style="color:var(--theme-color);">Find Substitute Player</h3>
    <p><?php echo $advisoryMessage ?></p>

    <!-- Flexbox Search Form -->
    <form action="find-subs.php" class="filter-form">
        <div class="filter-item">
            <label>Date</label>
            <select name="game_date"><?php echo ($dateOptions);?></select>
        </div>
        <div class="filter-item">
            <label>Time</label>
            <select name="game_time"><?php echo($timeOptions);?></select>
        </div>
        <div class="filter-item">
            <label>Round</label>
            <select name="draft_round"><?php echo($roundOptions);?></select>
        </div>
        
        <?php if ($userAllowed) { ?>
        <div class="filter-item">
             <input class="ness-btn" type="submit" value="Find Candidates">
        </div>
        <?php } ?>
    </form>
      
    <!-- Results Form -->
    <?php if ($userAllowed && !empty($subs)) { ?>
    <form method="post" action="contact-subs.php">
        <h4 style="margin-top:0;">Candidates Found:</h4>
        <?php echo $subs; ?>
        <div style="margin-top:20px;">
            <input class="ness-btn" type="submit" value="Contact Selected Players">
        </div>
    </form>
    <?php } ?>
    
</div>

<?php get_footer(); ?>
</body>
</html>