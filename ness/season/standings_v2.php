<?php
/**
 * Modernized Standings V2
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Theme Color #588157 !important
 * 3. Responsive Card View for Mobile
 * 4. Preserved complex H2H calculation logic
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
// Use robust paths based on the current file location
$common_dir = dirname(__FILE__) . "/../common/";
if(file_exists($common_dir . "generic-functions.php")) require_once($common_dir . "generic-functions.php");
if(file_exists($common_dir . "db-functions.php")) require_once($common_dir . "db-functions.php");
if(file_exists($common_dir . "shortcode-functions.php")) require_once($common_dir . "shortcode-functions.php");
if(file_exists(dirname(__FILE__) . "/common.php")) require_once(dirname(__FILE__) . "/common.php");

// --- 3. Constants ---
define("DIVISION","division");
define("DIVISION_FACTORS", "division_factors");
define("DIVISION_ONLY", true);
define("DIVISION_WIN_PCT", "division_win_pct");
define("HEAD2HEAD", "head_to_head");
define("OVERALL_FACTORS", "overall_factors");
define("OVERALL_WIN_PCT", "overall_win_pct");
define("RUN_DIFF", "run_differentail");
define("RUNS_SCORED", "runs_scored");
define("RUNS_AGAINST", "ra");
define("TEAM","team");
define("WON_LOSS_DIFF","won_loss_differential");

$season = NULL;

?>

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
        padding: 20px 0;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }
    
    .ness-division-header {
        background-color: var(--theme-color) !important;
        color: white !important;
        padding: 10px 15px;
        border-radius: 5px 5px 0 0;
        margin-top: 30px;
        margin-bottom: 0;
    }
    
    .ness-division-header h4 {
        margin: 0;
        color: white !important;
        font-weight: 600;
    }

    /* Links */
    a { color: var(--theme-color) !important; text-decoration: none; }
    a:hover { color: var(--theme-hover) !important; text-decoration: underline; }

    /* DataTables Customization */
    table.dataTable.ness-standings-table thead th {
        background-color: var(--theme-color) !important;
        color: white !important;
        padding: 12px;
        border-bottom: 2px solid var(--theme-hover) !important;
    }

    /* Mobile Card View */
    @media screen and (max-width: 768px) {
        table.dataTable.ness-standings-table thead { display: none; }
        
        table.dataTable.ness-standings-table tbody tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-top: 4px solid var(--theme-color) !important;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            background: #fff;
            padding: 15px;
        }
        
        table.dataTable.ness-standings-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding: 8px 0;
            text-align: right;
        }
        
        table.dataTable.ness-standings-table tbody td:last-child { border-bottom: none; }

        table.dataTable.ness-standings-table tbody td:before {
            content: attr(data-label);
            font-weight: bold;
            color: #555;
            text-align: left;
            margin-right: 15px;
            text-transform: uppercase;
            font-size: 0.85rem;
            flex: 1;
        }
        
        /* Highlight the Team Name row in card view */
        table.dataTable.ness-standings-table tbody td[data-label="Team"] {
            font-size: 1.2em;
            font-weight: bold;
            color: var(--theme-color) !important;
            border-bottom: 2px solid #eee;
            justify-content: center;
            text-align: center;
        }
        table.dataTable.ness-standings-table tbody td[data-label="Team"]:before {
            display: none; /* Hide label for team name to make it look like a header */
        }
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    $('.ness-standings-table').DataTable({
        responsive: true,
        paging: false,
        searching: false, // Usually don't search standings, just view them
        info: false,
        ordering: false // Important: PHP handles the complex sorting logic, let's keep it fixed
    });
});
</script>

<?php

// --- Logic Functions (Preserved) ---

function getTeamGames($teamId) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE home_id = %s OR visitor_id = %s', array($teamId, $teamId));
    $results = $wpdb->get_results("SELECT * FROM ness_games $where ORDER BY date_time,field_num");
    return $results;
}

function getDivision($id) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE team_id = %s', $id);
    $div = $wpdb->get_var("SELECT division FROM ness_teams $where");
    return $div;
}

function isIntradivGame($game) {
    $home_div = getDivision($game->home_id);
    $visitor_div = getDivision($game->visitor_id);
    return $home_div == $visitor_div;
}

function printDump($expr) {
    // var_dump($expr); // Commented out for production
}

function computeTeamStandingFactors($teamId, $divisionOnly = false) {
    $games = getTeamGames($teamId);
    $standingFactors = array('won' => 0, 'loss' => 0, 'tie' => 0, 'ra' => 0, 'rs' => 0);
    foreach ($games as $game) {
        
        // game not played yet
        if (($game->home_score + $game->visitor_score) == 0) {
            continue;
        }
        
        // not a division game
        if ($divisionOnly && !isIntradivGame($game)) {
            continue;
        }
        
        $home_winner = $game->home_score > $game->visitor_score;
        $vis_winner = $game->visitor_score > $game->home_score;
        
        if (($teamId == $game->home_id) && $home_winner) {
            $standingFactors['won'] ++;
        } elseif (($teamId == $game->visitor_id) && $vis_winner) {
            $standingFactors['won'] ++;
        } elseif ($game->visitor_score == $game->home_score) {
            $standingFactors['tie'] ++;
        } else {
            $standingFactors['loss'] ++;
        }

        if ($teamId == $game->home_id) {
            $standingFactors['rs'] += $game->home_score;
            $standingFactors['ra'] += $game->visitor_score;
        } elseif ($teamId == $game->visitor_id) {
            $standingFactors['ra'] += $game->home_score;
            $standingFactors['rs'] += $game->visitor_score;
        }
    }
    return $standingFactors;
}

function computeWinPercent($teamStanding) {
    $wins = $teamStanding['won'] + ($teamStanding['tie'] / 2);
    $losses = $teamStanding['loss'] + ($teamStanding['tie'] / 2);
    $rawPercentage = ($wins + $losses) > 0 ? $wins / ($wins + $losses) : 0.0;
    $percentage = number_format($rawPercentage, 3); 
    if ($percentage < 1.0) {
        $percentage = substr($percentage, strpos($percentage, "."));
     }
    return $percentage;
}

function getDivisions($season) {
    global $wpdb;
    $where = $wpdb->prepare("WHERE season = %s and name != '(pool)'", $season);
    $results = $wpdb->get_results("SELECT DISTINCT(division) FROM ness_teams $where");
    $divisions = array();
    foreach ($results as $result) {
        $divisions[] = $result->division;
    }    
    return $divisions;
}

function wonLossDiff($games) {
    $wins = $games['won'];
    $losses = $games['loss'];
    return ($wins - $losses);    
}

function gamesBehind($leader, $trailer) {
    $gb = (wonLossDiff($leader) - wonLossDiff($trailer)) / 2;
    $gbText = $gb == 0 ? '-' : $gb;
    return $gbText;
}

function determineTargetSeason($atts) {
    $a = shortcode_atts(array('season' => '', 'style' => 'block', 'printable' => false), $atts);
    $season = $a['season'];
    
    global $wp_query;
    if (isset($wp_query->query_vars['season']) && $season == '') {
        $season = $wp_query->query_vars['season'];
    } elseif ($season == '') {
        $season = getSeasonInProgress();
    }
    return $season;    
}

function findUniqueDivisions($teams) {
    $divisions = array(); // Initialize array
    foreach($teams as $team) {
        $divisions[] = $team->division;
    }
    return array_unique($divisions);
}

function breakIntoDivisions($standings) {
    $divisions = array();
    $divisionNames = findUniqueDivisions(array_column($standings, TEAM));
    foreach ($divisionNames as $divisionName) {
        foreach($standings as $standing) {
            if ($standing[TEAM]->division == $divisionName) {
                $divisions[$divisionName][] = $standing;
            }
        }
    }
    return $divisions;
}

function findTies($winPercentages) {
    $duplicatePercentages = array();
    $uniqWinPercentages = array_count_values($winPercentages);
    foreach ($uniqWinPercentages as $percentage=>$count) {
       if ($count > 1) {
           $duplicatePercentages[] = $percentage;
       }
    }
    return $duplicatePercentages;
}

function buildInClause($standings, $teamIndexes) {
    $teamIdString = NULL;
    foreach ($teamIndexes as $teamIndex) {
        $targetTeamId = $standings[$teamIndex][TEAM]->team_id;
        $teamIdString .= "$targetTeamId ";
    }
    $inClause = str_replace(' ', ',', trim($teamIdString));
    return $inClause;
}

function computeHead2HeadValue($targetTeamId, $tiedTeamInClause) {
    global $season;
    $whereClause = "season = '$season' "
        . "AND (home_id = $targetTeamId AND visitor_id IN ($tiedTeamInClause) AND home_score > visitor_score) "
        . "OR (visitor_id = $targetTeamId AND home_id IN ($tiedTeamInClause) AND visitor_score > home_score)";
    global $wpdb;
    $winCount = $wpdb->get_var("SELECT count(*) FROM ness_games WHERE $whereClause");
    return $winCount;
}

function computeHeadToHeadFactors(&$standings) {
    $winPercentages = array_column($standings, OVERALL_WIN_PCT);
    $duplicatePercentages = findTies($winPercentages);
    foreach ($duplicatePercentages as $duplicatePercentage) {
        $tiedTeamIndexes = array_keys($winPercentages, $duplicatePercentage);
        $tiedTeamsInClause = buildInClause($standings, $tiedTeamIndexes);
        foreach ($tiedTeamIndexes as $index) {    
            $teamId = $standings[$index][TEAM]->team_id;
            $standings[$index][HEAD2HEAD] = computeHead2HeadValue($teamId, $tiedTeamsInClause);
        }
    }
}

function determineLeagueStandings($teams) {
    $standings = array();

    foreach ($teams as $team) {
        $overallStandingFactors = computeTeamStandingFactors($team->team_id);
        $leagueWinPercent = computeWinPercent($overallStandingFactors);
        $runDiffential = $overallStandingFactors['rs'] - $overallStandingFactors['ra'];
        $runsScored = $overallStandingFactors['rs'];
        $divisionStandingFactors = computeTeamStandingFactors($team->team_id, DIVISION_ONLY);
        $wonLossDiff = $divisionStandingFactors['won'] - $divisionStandingFactors['loss'];
        $divisionWinPercent = computeWinPercent($divisionStandingFactors);
        $standings[] = array(TEAM=>$team, 
                             OVERALL_FACTORS=>$overallStandingFactors, 
                             DIVISION_FACTORS=>$divisionStandingFactors, 
                             HEAD2HEAD => NULL,
                             OVERALL_WIN_PCT=>$leagueWinPercent,
                             WON_LOSS_DIFF=>$wonLossDiff,
                             DIVISION_WIN_PCT=>$divisionWinPercent,
                             RUN_DIFF=>$runDiffential,
                             RUNS_SCORED=>$runsScored);
    }
    
    array_multisort(array_column($standings, OVERALL_WIN_PCT), SORT_DESC, $standings);
    
    $divisions = breakIntoDivisions($standings);
      
    foreach($divisions as &$division) {
        computeHeadToHeadFactors($division);
    }
    
    foreach($divisions as &$division) {
        array_multisort(array_column($division, OVERALL_WIN_PCT), SORT_DESC,
                        array_column($division, WON_LOSS_DIFF), SORT_DESC,
                        array_column($division, HEAD2HEAD), SORT_DESC,
                        array_column($division, DIVISION_WIN_PCT), SORT_DESC,
                        array_column($division, RUN_DIFF), SORT_DESC,
                        array_column($division, RUNS_SCORED), SORT_DESC,                       
                        $division);
    }
        
    return $divisions;
}

// --- Display Functions (Modernized) ---

function generateTableHeader($divName, $multipleDivisions) {
    $out = "<div class='ness-division-header'><h4>$divName Division</h4></div>";
    $out .= "<table class='ness-standings-table display responsive nowrap' style='width:100%'>";
    $out .= "<thead>";
    $out .= "<tr>";
    $out .= "<th>Team</th>";
    $out .= "<th>Record</th>";
    $out .= "<th>GB</th>";
    $out .= "<th>H2H*</th>";
    
    if ($multipleDivisions) {
        $out .= "<th>Div*</th>";
    } 
    
    $out .= "<th>RD*</th>";
    $out .= "<th>RS*</th>";
    $out .= "<th>RA</th>";
    
    if (is_user_logged_in()) {
        $out .= "<th>Roster</th>";
        $out .= "<th>Managers</th>";
    }
    
    $out .= "</tr></thead>";
    $out .= "<tbody>";
    return $out;
}

function buildTeamRecord($record) {
    $recordDisplay = $record['won'] . '-' . $record['loss'];
    if ($record['tie'] > 0) {
        $recordDisplay .= '-' . $record['tie'];
    }
    return $recordDisplay;
}

function generateTeamRows($season, $multipleDivisions, $divisionName, $standings) {

    $content = "";
    $divisionLeader = NULL;
    
    foreach ($standings as $standing) {

        $leagueWinPercentage = $standing[OVERALL_WIN_PCT];
        $team = $standing[TEAM];

        if ($divisionName !== $team->division) {
            continue;
        }
        
        $leagueStandingFactors = $standing[OVERALL_FACTORS];

        if ($divisionLeader === NULL) {
            $divisionLeader = $leagueStandingFactors;
        }
                
        $leagueRecord = buildTeamRecord($leagueStandingFactors);
        $headToHead = $standing[HEAD2HEAD];
        $runsScored = $standing[RUNS_SCORED];
        $runsAgainst = $leagueStandingFactors[RUNS_AGAINST];
        $runDifferential = $standing[RUN_DIFF];
        $gamesBehind = gamesBehind($divisionLeader, $leagueStandingFactors);

        if ($multipleDivisions) {
            $divisionStandingFactors = $standing[DIVISION_FACTORS];
            $divisionRecord = buildTeamRecord($divisionStandingFactors);
            $divisionWinPercentage = $standing[DIVISION_WIN_PCT];
        }
        
        // Ensure this function exists in common.php or generic-functions.php
        $popUpPath = function_exists('buildPopupPath') ? buildPopupPath() : ""; 
        
        $teamId = $team->team_id;
        $teamName = $team->name;
        $managerId = $team->manager_id;
        $managerName = ($managerId != null ? getPlayerName($managerId) : null);
        $assistantId = $team->assistant_id;
        $assistantName = ($assistantId != null ? getPlayerName($assistantId) : null);
        
        $content .= "<tr>";
        
        // Team Name
        $content .= "<td data-label='Team'><a title='View Games' href='/games/?teamid={$teamId}'>{$teamName}</a></td>";
        
        // Record
        $content .= "<td data-label='Record'>{$leagueRecord} ({$leagueWinPercentage})</td>";
        
        // Games Behind
        $content .= "<td data-label='GB'>{$gamesBehind}</td>";
        
        // H2H
        $content .= "<td data-label='H2H'>{$headToHead}</td>";
        
        if ($multipleDivisions) {
            $content .= "<td data-label='Division'>{$divisionRecord} ({$divisionWinPercentage})</td>";
        }
        
        // Run Diff, Scored, Against
        $content .= "<td data-label='RD'>{$runDifferential}</td>";
        $content .= "<td data-label='RS'>{$runsScored}</td>";
        $content .= "<td data-label='RA'>{$runsAgainst}</td>";
        
        // Logged In Content
        if (is_user_logged_in()) {
            // Roster Icon
            $content .= "<td data-label='Roster'><a style='text-decoration:none;' title='Roster' href='{$popUpPath}/season/players.php?team={$teamId}&season={$season}'>";
            $content .= "<img src='/ness/images/player.gif' style='max-height:24px;' /></a></td>";
            
            // Managers
            $content .= "<td data-label='Managers'>";
            $content .= "<a href='javascript:popup({$managerId}, \"{$popUpPath}\");'>{$managerName}</a> &nbsp; ";
            if (!empty($team->assistant_id)) {
                $content .= "<br><a href='javascript:popup({$assistantId}, \"{$popUpPath}\");'>{$assistantName}</a>";
            }
            $content .= "</td>";
        }
        
        $content .= "</tr>";
    }
    return $content;
}

function generateTableFooter() {
    return "</tbody></table><br>";
}

function getTeams($season) {
    global $wpdb;
    $results = $wpdb->get_results("SELECT 
                                    t.name,
                                    t.team_id,
                                    t.division,
                                    t.manager_id,
                                    t.assistant_id,
                                    t.logo_file
                                   FROM ness_teams t 
                                   WHERE t.season='$season'
                                   AND name != '(pool)'
                                   AND name != 'TBD'
                                   ORDER BY t.division, t.name");
    return $results;
}

add_shortcode('standings', 'teamStandings');

function teamStandings($atts, $content = null) { 
    
    global $season;
    $season = determineTargetSeason($atts);
    $teams = getTeams($season);
    $divisions = determineLeagueStandings($teams);

    $content = "<div class='ness-container'>";
    $content .= "<div id='seasontitle'><h3 style='color:var(--theme-color) !important;'>" . parseSeason($season) . "</h3></div>";
    $content .= "<p style='font-style:italic; font-size:0.9em;'>* tie-breaker columns are marked with asterisks.</p>"; 
    
    foreach ($divisions as $divisionName => $standings) {
        $content .= generateTableHeader($divisionName, (count($divisions) > 1));
        $content .= generateTeamRows($season, (count($divisions) > 1), $divisionName, $standings);
        $content .= generateTableFooter();
    }
    
    if(function_exists('generatePopupScript')) {
        $content .= generatePopupScript();
    }
    $content .= "</div>";

    return $content;
}
?>