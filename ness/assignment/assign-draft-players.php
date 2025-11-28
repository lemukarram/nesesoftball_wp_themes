<?php
/**
 * Modernized Draft Assignment Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Responsive DataTables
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
require_once($common_dir . 'db-functions.php');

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
        color: #333;
    }

    h2 { color: var(--theme-color) !important; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }
    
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
        margin-top: 15px;
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
    }

    /* Form Elements */
    select {
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        width: 100%;
        max-width: 250px;
    }

    /* Links */
    a { color: var(--theme-color); text-decoration: none; font-weight: 600; }
    a:hover { text-decoration: underline; color: var(--theme-hover); }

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
        
        /* Make Name stand out */
        table.dataTable tbody td[data-label="Name"] {
            font-size: 1.1em;
            color: var(--theme-color);
            justify-content: center;
            border-bottom: 2px solid #eee;
            margin-bottom: 5px;
        }
        table.dataTable tbody td[data-label="Name"]:before { display: none; }
        
        select { max-width: 100%; }
        .ness-btn { width: 100%; }
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    $('#assignTable').DataTable({
        responsive: true,
        paging: false,
        searching: true,
        info: false,
        ordering: true,
        columnDefs: [
            { orderable: false, targets: 2 } // Disable sorting on dropdown column
        ]
    });
});
</script>

<?php

// --- Logic Functions ---

function findPlayersToAssign($season) {
    global $wpdb;
    $query = "
        SELECT p.player_id, CONCAT(name_last, ', ', name_first) as player_name
        FROM ness_registrations r  
        INNER JOIN ness_players p ON p.player_id = r.player_id 
        WHERE r.season = '$season' 
        AND (r.team_id = '0' OR r.team_id is NULL) 
        ORDER BY player_name;";
   
    $results = $wpdb->get_results($query);
    if ($wpdb->last_error) {
        return "ERROR";
    }
    return $results;    
}

function createPlayerRows($season, $teamOptions) {
    $i = 1;
    $assignments = "";    
    $players = findPlayersToAssign($season); 
    
    if ($players === "ERROR") return "ERROR";
    if (empty($players)) return "";

    foreach ($players as $player) {        
        $name = $player->player_name;
        $id = $player->player_id;
        
        // Link invokes the new responsive modal via popup.js
        $nameLink = "<a href='javascript:popup(\"$id\");'>$name</a>";
        
        $assignments .= "<tr>";
        $assignments .= "<td data-label='#'>$i</td>";
        $assignments .= "<td data-label='Name'><input type=\"hidden\" name=\"player_ids[]\" value=\"$id\">$nameLink</td>";
        $assignments .= "<td data-label='Assign To'><select name=team_ids[]>$teamOptions</select></td>";
        $assignments .= "</tr>";
        $i++;
    }
    return $assignments;    
}

function assignPlayers($season, $playerIds, $teamIds) {
    global $wpdb;
    $playersUpdated = 0;

    // Logging setup
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $logFile = $dir . $season . "_draft_assignments.txt";

    $user = wp_get_current_user();
    $log = "---------- " . date('Y-m-d H:i:s') . " ----------" . PHP_EOL;
    $log .=  "Assignments made by " . $user->user_login . ": " . PHP_EOL;
    file_put_contents($logFile, $log, FILE_APPEND);

    for ($i = 0; $i < count($playerIds); ++$i) {
        $teamId = $teamIds[$i];
        if (!empty($teamId)) {
            $playerId = $playerIds[$i];
            
            $log =  "\t Assigning $playerId to $teamId " . PHP_EOL;
            file_put_contents($logFile, $log, FILE_APPEND);

            $set = array('team_id' => $teamId);
            $where = array('player_id' => $playerId, 'season' => $season);
            $result = $wpdb->update("ness_registrations", $set, $where);
            
            if (false === $result) {
                die('<div class="advisory-box advisory-error">DB Error: ' . $wpdb->last_error . '</div>');
            } 
            if ($result === 1) {
                $playersUpdated++;
            }
        }
    }
    return $playersUpdated;
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL);

$advisoryMessage = "";
$advisoryClass = "advisory-info";
$userCanAssign = false;

if (is_user_logged_in()) {
    $userCanAssign = userIsEditorOrHigher();
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Draft Assignment</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Assign Draft Players</h2>

    <?php if (!$userCanAssign) { ?>
        <div class="advisory-box advisory-error">
            <h3>Access Denied</h3>
            <p>You must be a super-user/editor to assign players.</p>
            <p>You must <a href="<?php echo wp_login_url(get_permalink()); ?>">log in</a> with appropriate permissions.</p>
        </div>
    <?php 
    get_footer();
    exit;
    } ?>

    <?php
    $season = getSeasonInProgress();

    // Handle Form Submission
    $inputPost = filter_input_array(INPUT_POST);
    if (!empty($inputPost)) {
        // Safe array filtering
        $playerIds = filter_input(INPUT_POST, "player_ids", FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
        $teamIds = filter_input(INPUT_POST, "team_ids", FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
        
        if (is_array($playerIds) && count($playerIds) > 0) {
            // Validate arrays match length
            if (count($playerIds) !== count($teamIds)) {
                echo '<div class="advisory-box advisory-error">FATAL ERROR: Form array sizes mismatch.</div>';
            } else {
                $playersAssigned = assignPlayers($season, $playerIds, $teamIds);
                
                $advisoryClass = "advisory-success";
                $advisoryMessage = "$playersAssigned ";
                $advisoryMessage .= ($playersAssigned == 1) ? "player " : "players ";
                $advisoryMessage .= "assigned to a team."; 
            }
        }
    }

    // Display Message if any
    if ($advisoryMessage) {
        echo "<div class='advisory-box $advisoryClass'>$advisoryMessage</div>";
    }

    // Build Table Rows
    $teamOptions = "<option value=\"0\">-- Select Team --</option>" . PHP_EOL;        
    $teamOptions .= createTeamOptions($season);
    $assignments = createPlayerRows($season, $teamOptions);

    if ($assignments === "ERROR") {
        echo '<div class="advisory-box advisory-error">Database Error retrieving players.</div>';
    } elseif (empty($assignments)) {
        echo '<div class="advisory-box advisory-info">There are no players in draft status for season <strong>' . $season . '</strong>.</div>';
    } else {
    ?>
        
        <!-- NOTE: this script calls itself -->
        <form method="post" action="">  
          <table id="assignTable" class="display responsive nowrap" style="width:100%">
            <thead>
              <tr>
                <th style="width:50px;">#</th>
                <th>Name (Photo)</th>
                <th>Team</th>
              </tr>
            </thead>
            <tbody>
                <?php echo($assignments); ?>
            </tbody>
          </table>
          
          <div style="margin-top:20px;">
              <input class="ness-btn" type="submit" value="Assign Selected Players">
          </div>
        </form>  

    <?php } ?>

</div>

<!-- Include Modern Modal Script -->
<script src="../common/popup.js"></script>

<?php get_footer(); ?>
</body>
</html>