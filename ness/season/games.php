<?php
/**
 * Modernized Games Schedule
 * Features:
 * 1. DataTables Integration (Search/Sort)
 * 2. Mobile Card View
 * 3. Unified Table Structure (No more split tables per day)
 * 4. Theme Color: #588157
 */

// --- 1. Robust WordPress Bootstrap ---
$path_to_wp = $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php';
if ( file_exists( $path_to_wp ) ) {
    require_once( $path_to_wp );
} else {
    // Fallback for different directory structures
    require_once( dirname( __FILE__ ) . '/../../../../wp-load.php' );
}

// Check for dependencies before loading
$db_funcs = dirname(__FILE__) . '/../common/db-functions.php';
$gen_funcs = dirname(__FILE__) . '/../common/generic-functions.php';
$common_funcs = dirname(__FILE__) . '/common.php';
$assets_func = dirname(__FILE__) . '/../common/assets.php';

if(file_exists($db_funcs)) require_once($db_funcs);
if(file_exists($gen_funcs)) require_once($gen_funcs);
if(file_exists($common_funcs)) require_once($common_funcs);

define("URL_BASE", "");
define("PRINTABLE", "printable");
define("CALENDAR", "calendar");
define("BYE", "BYE");


// --- Logic Functions ---

function doGameUpdate($gameid, $hr, $vr, $note, $start, $inn) {
    global $wpdb;
    $home_score = $hr ? $hr : 0;
    $visitor_score = $vr ? $vr : 0;
    $comment = $note;
    $actual_start = $start;
    $actual_innings = $inn;
    $wpdb->update("ness_games", compact('home_score', 'visitor_score', 'comment', 'actual_start', 'actual_innings'), array('game_id' => $gameid));
}

function getPlayedGame($gameId) {
    global $wpdb;
    $query = "SELECT 
                ht.name as home,
                vt.name as visitor,
                g.home_score as hruns,
                g.visitor_score as vruns,
                g.comment as note,
                TIME_FORMAT(g.date_time, '%h:%i') as scheduled_start,
                g.actual_start,
                g.actual_innings
            FROM ness_games g 
            JOIN ness_teams ht ON ht.team_id=g.home_id 
            JOIN ness_teams vt ON vt.team_id=g.visitor_id
            WHERE g.game_id='{$gameId}'";
    return $wpdb->get_row($query, ARRAY_A);    
}

function presentGameResultsForm($gameId) {
    $game = getPlayedGame($gameId);
    $scheduledStart = $game['scheduled_start'];
    $scheduledHour = ltrim(substr($scheduledStart, 0, 2), '0');
    $scheduledMinute = substr($scheduledStart, 3, 2);

    $content = 
       "<div id='gameentry'>
        <h4 style='color:var(--theme-color); margin-top:0;'>Enter Game Results ({$game['home']} VS {$game['visitor']})</h4>
        <form action='" . selfURI() . "' method='get' name='entryForm' onsubmit='return(validateEnterGame());'>
          <table style='width:100%; max-width:600px;'>
            <tr>
                <td><strong>Visiting team ({$game['visitor']}):</strong></td>
                <td><input name='updatevruns' type='number' style='width:80px;' value='{$game['vruns']}' /></td>
            </tr>
            <tr>
                <td><strong>Home team ({$game['home']}):</strong></td>
                <td><input name='updatehruns' type='number' style='width:80px;' value='{$game['hruns']}' /></td>
            </tr>
            <tr>
                <td><strong>Actual Start Time:</strong></td>
                <td>
                    <input name='actual-start-hours' type='number' min='1' max='12' value='{$scheduledHour}' style='width:50px;' /> : 
                    <input name='actual-start-minutes' type='number' min='0' max='59' value='{$scheduledMinute}' style='width:50px;' /> PM
                </td>
            </tr>
            <tr>
                <td><strong>Innings Played:</strong></td>
                <td><input name='updateinn' type='number' style='width:80px;' value='{$game['actual_innings']}' /></td>
            </tr>
          </table>
          <input name='updategame' type='hidden' value='{$gameId}' />
          <div style='margin-top:15px;'>
            <input type='submit' class='ness-btn' value='Update Results' />
            <a href='javascript:history.back()' style='margin-left:10px; color:#666; text-decoration:underline;'>Cancel</a>
          </div>
        </form>
        </div>
        <script>
            function validateEnterGame() {
              if( document.entryForm.updatevruns.value == '') {
                alert( 'Please provide the visitor team score!' );
                document.entryForm.updatevruns.focus() ;
                return false;
              }
              if( document.entryForm.updatehruns.value == '') {
                alert( 'Please provide the home team score!' );
                document.entryForm.updatehruns.focus() ;
                return false;
              }
              if( document.entryForm.updateinn.value == '' ) {
                alert( 'Please provide the number of innings played!' );
                document.entryForm.updateinn.focus() ;
                return false;
              }
              return true;
            }
        </script>";
    return $content;
}

function getCurrentByes($startDate, $endDate) {
    global $wpdb;
    $byes = array();
    $query = "SELECT 
        t.name as bye_team, 
                DATE(g.date_time) as bye_date
                FROM ness_games g 
        JOIN ness_teams t ON t.team_id=g.visitor_id 
        WHERE g.date_time >= '" . $startDate . "'
        AND g.date_time <= '" . $endDate . "'
                AND g.home_id = 0 
        ORDER BY g.date_time ";
    $games = $wpdb->get_results($query);
    foreach ($games as $game) {
        $byes[] = array($game->bye_date, $game->bye_team);
    }
    return $byes;
}

function selfURI() {
    $request = $_SERVER['REQUEST_URI'];
    $addr_end = strpos($request, '?');
    $request = $addr_end ? substr($request, 0, $addr_end) : $request;
    return $request;
}

function buildGameScore($game, $teamId = NULL, $format = NULL) {
    if ($game->cancelled) return "(cancelled)";
    
    if (($game->hruns + $game->vruns) > 0) {
        $result = "";
        if (!empty($teamId)) {
            if ($game->hruns > $game->vruns)
                $result = ($teamId == $game->homeid) ? 'W ' : 'L ';
            elseif ($game->vruns > $game->hruns)
                $result = ($teamId == $game->visid) ? 'W ' : 'L ';
            elseif ($game->vruns == $game->hruns)
                $result = 'T '; 
        }
        $result .= $game->vruns . '-' . $game->hruns;
    } elseif (!empty($game->visid) && 
             userIsCoachOrHigher() && 
             strtotime(getLocalTime()) > strtotime($game->sched_start) && 
             !$format) {
        $href = selfURI() . "?entrygame={$game->gameid}";
        $result = "<a href='{$href}' style='color:var(--theme-color); font-weight:bold;'>Add Result</a>";
    } else {
        $result = '-';
    }
    return $result;
}


function displayGameResultsForm($gameid) {
    $content = NULL;
    if ($gameid > 0 && userIsCoachOrHigher()) {
        $content = presentGameResultsForm($gameid);
    }
    return $content;
}

function saveGameResults() {
    if(!isset($_GET['updategame'])) return;
    $gameid = $_GET['updategame'];
    $hr = $_GET['updatehruns'];
    $vr = $_GET['updatevruns'];
    $note = isset($_GET['updatenote']) ? $_GET['updatenote'] : "";
    
    $startHours = $_GET['actual-start-hours'];
    $startMinutes = $_GET['actual-start-minutes'];
    $start = date("H:i", strtotime($startHours . ":" . $startMinutes . " PM"));
    $inn = $_GET['updateinn'];
    doGameUpdate($gameid, $hr, $vr, $note, $start, $inn);
}

function computeWeekDates() {
    global $wpdb;
    $indexQuery = "SELECT DAYOFWEEK(CURDATE())";
    $weekdayIndex = $wpdb->get_var($indexQuery);    
    define("SATURDAY", 7);

    if ($weekdayIndex == SATURDAY) {
        $firstDateQuery = "SELECT ADDDATE(CURDATE(),(7 - " . $weekdayIndex . " + 1))";
        $firstDate = $wpdb->get_var($firstDateQuery);
        $lastDateQuery = "SELECT ADDDATE('" . $firstDate . "',6)";
        $lastDate = $wpdb->get_var($lastDateQuery);
    } else {
        $lastDateQuery = "SELECT ADDDATE(CURDATE(),(7 - " . $weekdayIndex . "))";
        $lastDate = $wpdb->get_var($lastDateQuery);
        $firstDateQuery = "SELECT SUBDATE('" . $lastDate . "',6)";
        $firstDate = $wpdb->get_var($firstDateQuery);
    }
    $dates['first'] = $firstDate;
    $dates['last'] = $lastDate;
    return $dates;
}

function getCurrentGames($startDate, $endDate) {
    global $wpdb;
    $gamesQuery = "SELECT 
        g.game_id as gameid,
        ht.name as home,
        vt.name as visitor,
        g.date_time as sched_start,
        g.field_num as fld,
        g.home_id as homeid,
        g.visitor_id as visid,
        g.home_score as hruns,
        g.visitor_score as vruns,
        g.season as season,
        g.is_cancelled as cancelled
        FROM ness_games g 
        JOIN ness_teams ht ON ht.team_id=g.home_id 
        JOIN ness_teams vt ON vt.team_id=g.visitor_id
        WHERE g.date_time >= '" . $startDate . "'
        AND g.date_time <= '" . $endDate . "'
        ORDER BY g.date_time, g.field_num";
    $games = $wpdb->get_results($gamesQuery);
    return $games;
}

// Helper to start the table
function startTable() {
    return "<table class='ness-datatable display responsive nowrap' style='width:100%'>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Visitor</th>
                        <th>Home</th>
                        <th>Field</th>
                        <th>Score</th>
                    </tr>
                </thead>
                <tbody>";
}

function displayCurrentSchedule($games, $byes) {
    // Start ONE single table instead of multiple
    $content = startTable();
    
    // Sort games and byes together would be complex, so we will append BYES as simple rows
    
    foreach ($games as $game) {
        $dateStr = mysql2date('M d, Y', $game->sched_start, false);
        $timeStr = mysql2date('g:i A', $game->sched_start, false);
        
        $score = buildGameScore($game);
        $visteam = "<b>{$game->visitor}</b>";
        $hometeam = "<b>{$game->home}</b>";
        
        $content .= "<tr>
            <td data-label='Date'>{$dateStr}</td>
            <td data-label='Time'>{$timeStr}</td>
            <td data-label='Visitor'>{$visteam}</td>
            <td data-label='Home'>{$hometeam}</td>
            <td data-label='Field'>{$game->fld}</td>
            <td data-label='Score'>{$score}</td>
        </tr>";
    }

    // Add Byes to the table
    foreach ($byes as $bye) {
         $byeDate = mysql2date('M d, Y', $bye[0], false);
         $content .= "<tr>
            <td data-label='Date'>{$byeDate}</td>
            <td data-label='Time'>-</td>
            <td data-label='Visitor'><b>{$bye[1]}</b></td>
            <td data-label='Home'>-</td>
            <td data-label='Field'>BYE</td>
            <td data-label='Score'>-</td>
        </tr>";
    }

    $content .= "</tbody></table>";
    return $content;
}

// Shortcode: [currentgames]
add_shortcode('currentgames', 'showCurrentGames');

function showCurrentGames($atts, $content = null) {
    ob_start();
    load_ness_assets(); // Inject CSS/JS
    $out = ob_get_clean();
    $out .= "<div class='ness-container'>";
    
    if (get_query_var('entrygame')) {
        return displayGameResultsForm(get_query_var('entrygame'));
    }

    if (isset($_GET['updategame'])) {
        saveGameResults();
        $out .= "<div style='color:green; padding:10px; border:1px solid green; margin-bottom:10px;'>Game Updated Successfully</div>";
    }

    $dates = computeWeekDates();
    $out .= "<h3>Schedule: " . date_format(date_create($dates['first']), "M d") . " - " . date_format(date_create($dates['last']), "M d") . "</h3>";
    
    $games = getCurrentGames($dates['first'], $dates['last']);
    
    if (sizeof($games) == 0) {
        $out .= "<p>No games scheduled for this week.</p>";
    } else {
        $byes = getCurrentByes($dates['first'], $dates['last']);
        $out .= displayCurrentSchedule($games, $byes);
    }
    
    $out .= "</div>";
    return $out;
}

function presentTeamOptions($season) {
    $season_display = parseSeason($season);
    $content = "<div class='ness-container'>";
    $content .= "<div id='seasontitle'><h3 style='color:var(--theme-color);'>{$season_display}</h3></div>";
    
    $content .= "<div style='display:flex; align-items:center;'>";
    $content .= "<select id='teamselect'>";
    $content .= createTeamOptions($season);
    $content .= "</select>";

    $content .= "<button class='ness-btn' onclick='go()'>Show Schedule</button>";
    $content .= "</div>";

    $content .= "<script type='text/javascript'>
            function go(){
                  var drpdwn = document.getElementById('teamselect');
                  window.location.href='?teamid='+drpdwn.value;
            }</script>";
    
    $content .= "</div>";
    return $content;
}

function getGames($teamId) {
    global $wpdb;
    $whereClause = " WHERE (ht.team_id='$teamId' OR vt.team_id='$teamId') ";
    
    $query = "SELECT 
        g.game_id as gameid,
        ht.name as home,
        vt.name as visitor,
        g.date_time as sched_start,
        DATE_ADD(g.date_time, INTERVAL '1' HOUR) as sched_end,
        g.field_num as fld,
        g.home_id as homeid,
        g.visitor_id as visid,
        ht.logo_file as homelogo,
        vt.logo_file as vislogo,
        g.home_score as hruns,
        g.visitor_score as vruns,
        g.comment as note,
        g.season as season,
        g.is_cancelled as cancelled
        FROM ness_games g 
        LEFT JOIN ness_teams ht ON ht.team_id=g.home_id 
        LEFT JOIN ness_teams vt ON vt.team_id=g.visitor_id
        {$whereClause}
        ORDER BY g.date_time";
    return $wpdb->get_results($query);
}

function teamFromCurrentSeason($teamId) {
    global $wpdb;
    $season = getSeasonInProgress();
    $query = "select count(*) from ness_teams where season = '$season' and team_id = $teamId;";
    return $wpdb->get_var($query);
}

function getSeason($teamId) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE team_id = %s', $teamId);
    $season = $wpdb->get_var( "SELECT season FROM ness_teams $where" );
    return isset($season)? $season : DRAFT;
}

function presentTeamSchedule($teamId, $format) {
    $teamName = getTeamName($teamId);
    $season = getSeason($teamId);
    $seasonName = parseSeason($season);
    
    $content = "<div class='ness-container'>";
    $content .= "<div id='seasontitle'><h3 style='color:var(--theme-color);'>{$seasonName} - {$teamName}</h3></div>";
    
    // Controls
    $content .= "<div style='margin-bottom:15px;'>";
    $content .= "<a href='?teamid={$teamId}&format=" . PRINTABLE . "' class='ness-btn' style='margin-right:10px;'>Printable View</a>";

    if (teamFromCurrentSeason($teamId)) {
        $fileName = generateIcsFileName($season, $teamId);
        $fileSpec = WP_CONTENT_DIR . '/calendars/' . $fileName;            
        if (!file_exists($fileSpec)) {
            generateIcsFile($season, $teamId);
        }        
        $fileURL = URL_BASE . "/wp-content/calendars/" . $fileName;
        $content .= "<a href=\"" . $fileURL . "\" class='ness-btn'>Download Calendar (ICS)</a>";
    }
    $content .= "</div>";

    // Build Table
    $content .= startTable(); // Start unified table
    
    $results = getGames($teamId);
    
    foreach ($results as $game) {
        $dateStr = mysql2date('M d, Y', $game->sched_start, false);
        $timeStr = mysql2date('g:i A', $game->sched_start, false);
        $score = buildGameScore($game, $teamId, $format);

        $visitorName = $game->visitor;
        $homeName = $game->home;
        $field = $game->fld;
        
        // Handle Byes
        if ($game->homeid == 0) {
            $homeName = "BYE";
            $field = "-";
            $score = "-";
        }

        // Logic for Logos vs Text
        // (Simplified for table view, keeping clean text mostly for DataTables sorting)
        $visDisplay = "<b>$visitorName</b>";
        $homeDisplay = "<b>$homeName</b>";

        if ($format != PRINTABLE && file_exists(ABSPATH . 'images/' . $game->homelogo)) {
             $homeDisplay = "<img title='$homeName' src='/ness/images/{$game->homelogo}' style='max-height:40px; margin-right:5px; vertical-align:middle;'> " . $homeName;
        }
        if ($format != PRINTABLE && file_exists(ABSPATH . 'images/' . $game->vislogo)) {
             $visDisplay = "<img title='$visitorName' src='/ness/images/{$game->vislogo}' style='max-height:40px; margin-right:5px; vertical-align:middle;'> " . $visitorName;
        }

        $content .= "<tr>
            <td data-label='Date'>{$dateStr}</td>
            <td data-label='Time'>{$timeStr}</td>
            <td data-label='Visitor'>{$visDisplay}</td>
            <td data-label='Home'>{$homeDisplay}</td>
            <td data-label='Field'>{$field}</td>
            <td data-label='Score'>{$score}</td>
        </tr>";
    }

    $content .= "</tbody></table></div>";
    return $content;
}


// --- ICS Generation Logic (Kept largely as is, just robust path checks) ---
function formatForIcs($centralDateTime) {
    return mysql2Date('Ymd\THis', $centralDateTime, false);
}

function writeIcsFile($array, $fileName) {
    $dir = WP_CONTENT_DIR . "/calendars/";
    if (!is_dir($dir)) {
        // Try to create it if it doesn't exist
        if(!mkdir($dir, 0755, true)) {
             return; // Silent fail if permissions issue, prevents crash
        }
    }
    $fileSpec = $dir . $fileName;
    $fileHandle = fopen($fileSpec, 'w');
    if($fileHandle) {
        foreach ($array as $line) {
            fputs($fileHandle, $line . PHP_EOL);
        }
        fclose($fileHandle);
    }
}   

function generateIcsFileName($season, $teamId) {
    $teamName = getTeamName($teamId);
    $UnderscoredTeamName = str_replace(" ", "_", $teamName);
    return "$season" . "_NSS_" . "$UnderscoredTeamName" . ".ics";
}

function generateIcsLines($teamId) {
    $lines = array();
    $lines[] = "BEGIN:VCALENDAR";
    $lines[] = "PRODID:-//Nebraska Senior Softball//NSS games.php//EN";
    $lines[] = "VERSION:1.0";
    $results = getGames($teamId);
    foreach ($results as $game) {
        $rawStartTime = $game->sched_start;
        $rawEndTime = $game->sched_end;
        $visitorName = $game->visitor;
        
        if ($game->homeid > 0) {
            $homeName = $game->home;
            $field = $game->fld;
        } else {
            $homeName = BYE;
            $field = "";
        } 
        $icsStartTime = formatForIcs($rawStartTime);
        $icsEndTime = formatForIcs($rawEndTime);
        $lines[] = "BEGIN:VEVENT";
        $lines[] = "SUMMARY:$visitorName @ $homeName";
        $lines[] = "DTSTART:$icsStartTime";
        $lines[] = "DTEND:$icsEndTime";
        if ($game->homeid > 0) {
            $lines[] = "LOCATION:La Vista Sports Complex Field $field";
        }
        $lines[] = "END:VEVENT";
    }
    $lines[] = "END:VCALENDAR";
    return $lines;
}

function generateIcsFile($season, $teamId) {
    $fileName = generateIcsFileName($season, $teamId); 
    $lines = generateIcsLines($teamId);
    writeIcsFile($lines, $fileName);
}
        
function add_game_vars($vars) {
    $vars[] = "season";
    $vars[] = "entrygame";
    $vars[] = "teamid";
    $vars[] = "format";
    return $vars;
}
add_filter('query_vars', 'add_game_vars');

// Shortcode: [allgames]
add_shortcode('allgames', 'showGameSchedule');

function showGameSchedule($atts, $content = null) {
    
    // Capture Output Buffer to Inject Assets
    ob_start();
    load_ness_assets(); 
    $out = ob_get_clean();

    // Check vars
    if (get_query_var('season')) {
        $season = get_query_var('season');
    } else {
        $season = getSeasonInProgress();
    }
    
    if (get_query_var('teamid')) {
        $teamId = get_query_var('teamid');
    } else {
        $teamId = NULL; 
    }

    if (get_query_var('format')) {
        $format = get_query_var('format');
    } else {
        $format = NULL;
    }
    
    if (get_query_var('entrygame')) {
        $out .= displayGameResultsForm(get_query_var('entrygame'));
    }

    if (isset($_GET['updategame'])) {
        saveGameResults();
    }

    if ($teamId == '') {
        $out .= presentTeamOptions($season);
    } else {
        $out .= presentTeamSchedule($teamId, $format);    
    }

    // Initialize DataTables
    $out .= "<script>
    $(document).ready(function() {
        if (!$.fn.DataTable.isDataTable('.ness-datatable')) {
            $('.ness-datatable').DataTable({
                responsive: true,
                paging: false,
                info: false,
                ordering: false,
                searching: false
            });
        }
    });
    </script>";

    return $out;
}
?>