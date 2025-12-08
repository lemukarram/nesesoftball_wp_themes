<?php
/**
 * Modernized Find Subs Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Responsive Flexbox Search Form
 * 3. Mobile Card View for Results
 * 4. Theme Color #588157
 * 5. FIX: SQL Error on empty dates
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

// Load Asset Helper
$assets_func = $common_dir . 'assets.php';
if(file_exists($assets_func)) require_once($assets_func);

// Define constants
define("POOL", "(pool)");

// --- Logic Functions ---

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

function addUniqueTeams($teamId, &$teams, $time, $field) {
    if (array_search($teamId, array_column($teams, 'team_id'), TRUE) === FALSE) {
        $teams[] = array("team_id"=>$teamId, "game_time"=>$time, "field_num"=>$field);
    }
}

function findCandidateTeams($season, $gameDate, $gameTime) {
    // FIX: Guard clause to prevent SQL error on empty date
    if (empty($gameDate) || empty($gameTime)) {
        return array();
    }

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
    // FIX: Guard clause to prevent SQL error on empty date
    if (empty($targetGameDate)) {
        return NULL;
    }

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
    // FIX: Don't attempt to find subs if params are missing
    if(empty($gameDate) || empty($gameTime) || empty($draftRound)) {
        return NULL;
    }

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

$advisoryMessage = "<div class='advisory-box advisory-info'>Specify <strong>when</strong> you need the sub and <strong>what round</strong> player you need:</div>";
$userAllowed = false;

if (is_user_logged_in()) {
    $userAllowed = userIsCoachOrHigher();
    if ($userAllowed) {
        $season = getSeasonInProgress();
        if (!empty($_REQUEST)) {
            if (isset($_REQUEST['game_date'])) $gameDate = $_REQUEST['game_date'];
            if (isset($_REQUEST['game_time'])) $gameTime = $_REQUEST['game_time'];
            if (isset($_REQUEST['draft_round'])) $draftRound = $_REQUEST['draft_round'];
            
            // Only search if all fields are set to prevent "Incorrect DATE value" error
            if ($gameDate && $gameTime && $draftRound) {
                $subs = findSubs($season, $gameDate, $gameTime, $draftRound);                
                if ($subs == NULL) {
                    $advisoryMessage = "<div class='advisory-box advisory-error'>No players found that met the search criteria.</div>";
                }
            }
        }
    } else {
        $advisoryMessage = "<div class='advisory-box advisory-error'>You do not have privileges to use this page.</div>";
    }
} else {
    $advisoryMessage = "<div class='advisory-box advisory-error'>You must <a href=\"" . wp_login_url(get_permalink()) . "\">log in</a> to use this page.</div>";
}

$dateOptions = createDateOptions($gameDate);
if (empty($dateOptions)) {
    $advisoryMessage = "<div class='advisory-box advisory-warning'>There are no games on the schedule.</div>";
} else {
    $timeOptions = createTimeOptions($gameTime);
    $roundOptions = createDraftRoundOptions($draftRound);
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Find Replacement Player</title> 
<!-- Use Assets Helper -->
<?php if(function_exists('load_ness_assets')) load_ness_assets(); ?>
</head>
<body>

<?php get_header(); 

add_filter( 'document_title_parts', function( $title ) {
    if ( is_page_template( 'find-subs.php' ) ) {
        $title['title'] = 'Find Replacement Player';
    }
    return $title;
});

?>

<div class="ness-container">
  
    <h3 style="color:var(--theme-color);">Find Substitute Player</h3>
    <?php echo $advisoryMessage ?>

    <!-- Flexbox Search Form -->
    <form action="find-subs.php" class="filter-form">
        <div class="form-group">
            <label>Date</label>
            <select name="game_date"><?php echo ($dateOptions);?></select>
        </div>
        <div class="form-group">
            <label>Time</label>
            <select name="game_time"><?php echo($timeOptions);?></select>
        </div>
        <div class="form-group">
            <label>Round</label>
            <select name="draft_round"><?php echo($roundOptions);?></select>
        </div>
        
        <?php if ($userAllowed) { ?>
        <div style="flex:0;">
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

<?php get_footer(); ?>
</body>
</html>