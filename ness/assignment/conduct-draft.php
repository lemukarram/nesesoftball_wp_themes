<?php
/**
 * Modernized Conduct Draft Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Split-Screen Layout (Dashboard)
 * 3. Searchable Player Pool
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
require_once($common_dir . "generic-functions.php");
require_once(dirname(__FILE__) . "/common.php");

define('PREVIOUS_PICKS_DISPLAY_LIMIT', 5);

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
        --danger-color: #dc3545;
    }

    /* General Container */
    .ness-container {
        padding: 20px;
        background: #fff;
        max-width: 100%;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        color: #333;
    }

    h2 { color: var(--theme-color) !important; margin-top: 0; }
    h3 { margin-top: 0; font-size: 1.2rem; border-bottom: 2px solid var(--theme-color); padding-bottom: 10px; margin-bottom: 15px; }

    /* Layout Grid */
    .draft-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }

    /* Left Column: Draft Status */
    .draft-status-card {
        background: var(--light-bg);
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .on-the-clock {
        background: var(--theme-color);
        color: white;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(88, 129, 87, 0.3);
    }
    
    .clock-label { font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; opacity: 0.9; }
    .clock-team { font-size: 1.8rem; font-weight: bold; margin: 10px 0; }
    .clock-pick { font-size: 1.1rem; background: rgba(255,255,255,0.2); display: inline-block; padding: 5px 15px; border-radius: 20px; }

    /* Recent Picks Table */
    .recent-picks table { width: 100%; border-collapse: collapse; }
    .recent-picks th { text-align: left; color: #777; font-size: 0.85rem; border-bottom: 1px solid #ddd; padding: 5px; }
    .recent-picks td { padding: 10px 5px; border-bottom: 1px solid #eee; }
    .recent-picks tr:last-child td { border-bottom: none; }
    .pick-num { font-weight: bold; color: var(--theme-color); }

    /* Right Column: Player Pool */
    .player-pool-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 8px;
        padding: 20px;
    }

    /* Buttons */
    .ness-btn {
        background-color: var(--theme-color) !important;
        color: white !important;
        border: none;
        padding: 6px 12px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        font-size: 0.85rem;
        transition: background 0.3s;
    }
    .ness-btn:hover { background-color: var(--theme-hover) !important; }

    .btn-reset {
        background-color: transparent !important;
        color: var(--danger-color) !important;
        border: 1px solid var(--danger-color) !important;
        padding: 4px 8px;
        font-size: 0.75rem;
    }
    .btn-reset:hover {
        background-color: var(--danger-color) !important;
        color: white !important;
    }

    /* DataTables Overrides */
    table.dataTable thead th {
        background-color: var(--theme-color) !important;
        color: white !important;
        padding: 10px;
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
    @media screen and (max-width: 900px) {
        .draft-grid { grid-template-columns: 1fr; }
        .on-the-clock { position: sticky; top: 0; z-index: 100; margin: -20px -20px 20px -20px; border-radius: 0; }
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    $('#draftTable').DataTable({
        responsive: true,
        pageLength: 10,
        language: {
            search: "",
            searchPlaceholder: "Search Undrafted Players..."
        }
    });
});

function confirmAndSend(playerName, teamName, playerId) {
    var question = 'Draft ' + playerName + ' to ' + teamName + '?';        
    if(confirm(question)) {
        var form = document.getElementById("draft_selection"); 
        form.elements["player_id"].value = playerId;
        form.submit();
    }
    return false;
}
</script>

<?php

// --- Logic Functions ---

function getEntireDraft($season) {
    global $wpdb;
    $query = "
        SELECT 
          pick,
          round,
          d.team_id,
          t.name AS 'team_name',
          d.player_id AS id,
          CONCAT(name_first, ' ', name_last) AS 'player_name'
        FROM ness_drafts AS d
        INNER JOIN ness_teams AS t ON d.team_id = t.team_id
        LEFT JOIN ness_players AS p ON d.player_id = p.player_id
        WHERE d.season = '$season'
        ORDER BY pick
        ";
    return $wpdb->get_results("$query");
}

function findCurrentPick($season) {
    global $wpdb;
    $currentPick = $wpdb->get_var( "SELECT MIN(pick) FROM ness_drafts WHERE season = '$season' AND player_id IS NULL" );
    return $currentPick;
}

function resetForm($pick, $player) {
    // Returns a mini form button to reset a pick
    return '<form method="post" action="" style="display:inline;">
                <input type="hidden" name="action" value="reset_last_pick">
                <input type="hidden" name="pick_number" value="' . $pick . '">
                <input type="hidden" name="player_id" value="' . $player . '">
                <button type="submit" class="ness-btn btn-reset" onclick="return confirm(\'Are you sure you want to RESET this pick?\')">Undo</button>
            </form>' ;
}

function buildDraftSequence($season) {
    $currentPick = findCurrentPick($season);
    $draftSequence = getEntireDraft($season);
    
    $draftSequenceRows = "";
    $currentRound = "";
    $pickingTeamName = "Draft Complete";
    $pickingTeamId = "";
    
    // Sort reverse order for "Recent Activity" feel, but logic requires forward loop to find current
    // We will build array then display relevant slice
    
    foreach ($draftSequence as $draftPick) {
        $pick = $draftPick->pick;
        
        // Identify Current Pick
        if ($pick == $currentPick) {
            $currentRound = $draftPick->round;
            $pickingTeamName = $draftPick->team_name;
            $pickingTeamId = $draftPick->team_id;
        }
        
        // Build History Row (Only for past picks)
        if (!empty($draftPick->id)) {
            // Only show recent X picks
            // Logic: If pick is within range of (currentPick - limit) AND pick < currentPick
            if ($pick >= ($currentPick - PREVIOUS_PICKS_DISPLAY_LIMIT) && $pick < $currentPick) {
                $draftSequenceRows .= "<tr>";
                $draftSequenceRows .= "<td class='pick-num'>#$pick</td>";
                $draftSequenceRows .= "<td>{$draftPick->team_name}</td>";
                $draftSequenceRows .= "<td>{$draftPick->player_name}</td>";
                $draftSequenceRows .= "<td>" . resetForm($pick, $draftPick->id) . "</td>";
                $draftSequenceRows .= "</tr>";
            } else if ($currentPick == null && $pick > (count($draftSequence) - PREVIOUS_PICKS_DISPLAY_LIMIT)) {
                // Handle case where draft is complete, show last few
                $draftSequenceRows .= "<tr>";
                $draftSequenceRows .= "<td class='pick-num'>#$pick</td>";
                $draftSequenceRows .= "<td>{$draftPick->team_name}</td>";
                $draftSequenceRows .= "<td>{$draftPick->player_name}</td>";
                $draftSequenceRows .= "<td>" . resetForm($pick, $draftPick->id) . "</td>";
                $draftSequenceRows .= "</tr>";
            }
        }
    }
    
    return array(
        'currentPick' => $currentPick,
        'currentRound' => $currentRound,
        'currentTeam' => $pickingTeamName,
        'currentTeamId' => $pickingTeamId,
        'draftSequenceRows' => $draftSequenceRows
    );
}

function getUndraftedNames($season) {
    global $wpdb;
    $query = "SELECT 
                p.player_id as pid, 
                CONCAT(p.name_first, ' ', p.name_last) as name
              FROM ness_players p JOIN ness_registrations r 
              ON p.player_id = r.player_id 
              WHERE r.season = '$season'
              AND (r.team_id = 0 OR r.team_id is NULL) 
              ORDER BY name";
    return $wpdb->get_results($query);
}

function buildUndraftedPlayerRows($season, $teamName) {
    $players = getUndraftedNames($season);
    if (empty($players)) {
        return array('table_rows' => "", 'row_count' => 0);
    }
    
    $playerRows = "";    
    foreach ($players as $player) {
        $playerName = addslashes($player->name); // Escape for JS
        $playerId = $player->pid;
        
        $playerRows .= "<tr>" . PHP_EOL;
        $playerRows .= "<td><button type=\"button\" class=\"ness-btn\" onclick=\"return confirmAndSend('$playerName', '$teamName', $playerId)\">Draft</button></td>";
        $playerRows .= "<td>" . $player->name . "</td>" . PHP_EOL;
        $playerRows .= "</tr>" . PHP_EOL;            
    }
    
    return array('table_rows' => $playerRows, 'row_count' => count($players));
}

// Database Update Functions
function updateDraft($logFile, $season, $draftPick, $playerId) {
    global $wpdb;
    $set = array('player_id' => $playerId);
    $where = array('season' => $season, 'pick' => $draftPick);
    $result = $wpdb->update("ness_drafts", $set, $where);
    if (FALSE === $result) {
        file_put_contents($logFile, "ness_drafts Update Failed: " . $wpdb->last_error . PHP_EOL, FILE_APPEND);
    }
    return $result;
}

function updateRegistration($logFile, $season, $playerId, $teamId, $draftRound, $draftPick) {
    global $wpdb;
    if (!empty($draftRound)) {
        $set = array('team_id' => $teamId, 'draft_round' => $draftRound, 'overall_pick' => $draftPick);        
    } else {
        $set = array('team_id' => $teamId);        
    }
    $where = array('season' => $season, 'player_id' => $playerId);
    $result = $wpdb->update("ness_registrations", $set, $where);
    if (FALSE === $result) {
        file_put_contents($logFile, "ness_registrations Update Failed: " . $wpdb->last_error . PHP_EOL, FILE_APPEND);
    }
    return $result;
}

function recordPick($season, $draftPick, $draftRound, $teamId, $playerId) {
    global $wpdb;
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $logFile = $dir . $season . "_draft_picks.txt";
    
    $user = wp_get_current_user();
    $log = "---------- " . date('Y-m-d H:i:s') . " ----------" . PHP_EOL;
    $log .=  "Pick recorded by: " . $user->user_login . PHP_EOL;
    $log .=  "Assigning player_id = $playerId to team_id = $teamId (Pick $draftPick)." . PHP_EOL;

    $wpdb->query('START TRANSACTION');
    $regRes = updateRegistration($logFile, $season, $playerId, $teamId, $draftRound, $draftPick);
    $draftRes = updateDraft($logFile, $season, $draftPick, $playerId);

    if ($regRes !== false && $draftRes !== false) {
        $wpdb->query('COMMIT');
        $log .= "Update status: SUCCESS" . PHP_EOL;
        $res = NULL; // Success
    } else {
        $wpdb->query('ROLLBACK');
        $log .= "Update status: FAILED" . PHP_EOL;
        $res = "Pick was not recorded. Database error occurred.";
    }
    file_put_contents($logFile, $log, FILE_APPEND);
    return $res;
}

function resetPick($season, $pickNumber, $playerId) {
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $logFile = $dir . $season . "_draft_picks.txt";
    
    $user = wp_get_current_user();
    $log = "---------- " . date('Y-m-d H:i:s') . " ----------" . PHP_EOL;
    $log .= "Pick $pickNumber RESET by: " . $user->user_login . PHP_EOL;

    global $wpdb;
    $wpdb->query('START TRANSACTION');
    // Nullify registration assignment
    $regRes = updateRegistration($logFile, $season, $playerId, 0, 0, 0); // 0 or NULL for team_id depending on schema defaults, assuming 0 based on getUndrafted query
    // Nullify draft slot
    $draftRes = updateDraft($logFile, $season, $pickNumber, NULL);
    
    if ($regRes !== false && $draftRes !== false) {
        $wpdb->query('COMMIT');
        $log .= "Update status: SUCCESS" . PHP_EOL;
        $res = "Pick $pickNumber has been reset. Player is back in the pool.";
    } else {
        $wpdb->query('ROLLBACK');
        $log .= "Update status: FAIL" . PHP_EOL;
        $res = "Reset failed. Database error.";
    }
    file_put_contents($logFile, $log, FILE_APPEND);
    return $res;
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL);

$userAllowed = false;
if (is_user_logged_in()) {
    $userAllowed = userIsEditorOrHigher(); // High privilege required
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Conduct Draft</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <?php if (!$userAllowed) { ?>
        <div class="advisory-box advisory-error">
            <h3>Access Denied</h3>
            <p>You must be a super-user/editor to conduct a draft.</p>
        </div>
    <?php 
    get_footer();
    exit;
    } ?>

    <?php
    $season = getSeasonInProgress();
    $advisoryMessage = "";
    $advisoryClass = "advisory-info";

    // Handle Actions
    if (!empty($_REQUEST['action'])) {
        $action = $_REQUEST['action'];
        
        if ($action == 'record_pick') {
            $draftPick = $_REQUEST['pick'];
            $draftRound = $_REQUEST['round'];
            $draftedPlayer = $_REQUEST['player_id'];
            $draftingTeam = $_REQUEST['team_id']; 
            
            $error = recordPick($season, $draftPick, $draftRound, $draftingTeam, $draftedPlayer);
            
            if (!empty($error)) {
                $advisoryClass = "advisory-error";
                $advisoryMessage = $error;
            } else {
                $advisoryClass = "advisory-success";
                $advisoryMessage = "Pick #$draftPick successful! Player assigned.";        
            }
        } elseif ($action == 'reset_last_pick') {
            $pickNumber = $_REQUEST['pick_number'];
            $playerId = $_REQUEST['player_id'];
            $msg = resetPick($season, $pickNumber, $playerId);
            $advisoryClass = "advisory-info";
            $advisoryMessage = $msg;
        }
    }

    // Refresh Data
    $draftSequence = buildDraftSequence($season);
    $currentPickNumber = $draftSequence['currentPick'];
    $currentRound = $draftSequence['currentRound'];
    $currentPickTeam = $draftSequence['currentTeam'];
    $currentPickTeamId = $draftSequence['currentTeamId'];
    $draftSequenceRows = $draftSequence['draftSequenceRows'];

    $undrafted = buildUndraftedPlayerRows($season, $currentPickTeam);
    $undraftedPlayerRows = $undrafted['table_rows'];
    $undraftedPlayerCount = $undrafted['row_count'];
    ?>

    <h2>Conduct Draft: <?php echo $season; ?></h2>
    
    <?php if ($advisoryMessage) { ?>
        <div class="advisory-box <?php echo $advisoryClass; ?>">
            <?php echo $advisoryMessage; ?>
        </div>
    <?php } ?>

    <div class="draft-grid">
        
        <!-- LEFT COLUMN: Draft Feed -->
        <div class="draft-status-card">
            
            <!-- On The Clock Card -->
            <?php if($currentPickNumber) { ?>
                <div class="on-the-clock">
                    <div class="clock-label">On The Clock</div>
                    <div class="clock-team"><?php echo $currentPickTeam; ?></div>
                    <div class="clock-pick">Round <?php echo $currentRound; ?> • Pick <?php echo $currentPickNumber; ?></div>
                </div>
            <?php } else { ?>
                <div class="on-the-clock" style="background:#444;">
                    <div class="clock-team">Draft Complete</div>
                </div>
            <?php } ?>

            <!-- Recent History -->
            <h3>Recent Picks</h3>
            <?php if($draftSequenceRows) { ?>
                <div class="recent-picks">
                    <table>
                        <thead>
                            <tr>
                                <th>Pick</th>
                                <th>Team</th>
                                <th>Player</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php echo $draftSequenceRows; ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <p style="color:#777; font-style:italic;">No picks made yet.</p>
            <?php } ?>
        </div>

        <!-- RIGHT COLUMN: Player Pool -->
        <div class="player-pool-card">
            <h3 style="margin-top:0;">Available Players (<?php echo $undraftedPlayerCount; ?>)</h3>
            
            <?php if ($currentPickNumber) { ?>
                <table id="draftTable" class="display responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th style="width:60px;">Action</th>
                            <th>Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php echo $undraftedPlayerRows; ?>
                    </tbody>
                </table>

                <!-- Hidden Form for submission logic -->
                <form id="draft_selection" method="post" action="" style="display:none;">
                    <input type="hidden" name="action" value="record_pick">
                    <input type="hidden" name="pick" value="<?php echo $currentPickNumber ?>">
                    <input type="hidden" name="round" value="<?php echo $currentRound ?>">
                    <input type="hidden" name="team_id" value="<?php echo $currentPickTeamId ?>">
                    <input type="hidden" name="player_id" value="">
                </form>
            <?php } else { ?>
                <p>The draft is closed. No players can be selected.</p>
            <?php } ?>
        </div>

    </div>

</div>

<?php get_footer(); ?>
</body>
</html>