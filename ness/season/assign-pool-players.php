<?php
/**
 * Modernized Assign Pool Players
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
        margin-top: 15px;
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
    }

    /* Links */
    a { color: var(--theme-color); text-decoration: none; font-weight: 500; }
    a:hover { text-decoration: underline; color: var(--theme-hover); }

    /* Form Selects */
    select {
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        width: 100%;
        max-width: 250px;
    }

    /* DataTables Customization */
    table.dataTable thead th {
        background-color: var(--theme-color) !important;
        color: white !important;
        padding: 12px;
    }
    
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
        
        /* Specific adjustments */
        select { max-width: 100%; }
        
        /* Make the Team Name row stand out */
        table.dataTable tbody td[data-label="Name"] {
            font-size: 1.1em;
            color: var(--theme-color);
            justify-content: center;
            border-bottom: 2px solid #eee;
            margin-bottom: 5px;
        }
        table.dataTable tbody td[data-label="Name"]:before { display: none; }
    }
    
    .advisory-box {
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border-left: 5px solid;
    }
    .advisory-info { background: #e7f3fe; border-color: #2196F3; color: #0c5460; }
    .advisory-success { background: #d4edda; border-color: #28a745; color: #155724; }
    .advisory-error { background: #f8d7da; border-color: #dc3545; color: #721c24; }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    $('#poolTable').DataTable({
        responsive: true,
        paging: false,
        searching: true, // Useful to find specific players
        info: false,
        ordering: true,
        columnDefs: [
            { orderable: false, targets: 2 } // Disable sorting on the dropdown column
        ]
    });
});
</script>

<?php

// --- Logic Functions ---

function findPoolPlayers($season) {
    global $wpdb;
    
    $poolId = $wpdb->get_var(
                "SELECT team_id "
            .   "FROM ness_teams "
            .   "WHERE season = '$season' "
            .   "AND name = '(pool)' ");
    
    if (empty($poolId)) {
        return array();
    }
  
    $query = "
        SELECT p.player_id, CONCAT(name_last, ', ', name_first) as player_name
        FROM ness_registrations r  
        INNER JOIN ness_players p ON p.player_id = r.player_id 
        WHERE r.season = '$season' 
        AND r.team_id = $poolId 
        ORDER BY player_name;";

    $results = $wpdb->get_results($query);
    if ($wpdb->last_error) {
        echo '<div class="advisory-box advisory-error">SQL Error: ' . $wpdb->last_error . '</div>';
    }
    return $results;    
}

function createPlayerRows($season, $teamOptions) {
    $i = 1;
    $assignments = "";    
    $players = findPoolPlayers($season); 
    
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

    $logFile = specifyLogFile($season, "pool_assignments.txt");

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
            // result can be 0 if data didn't change, which is fine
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
    if (!($userCanAssign)) {
        wp_die('<div class="ness-container"><h3>Access Denied</h3><p>You do not have privileges to assign players.</p></div>');
    }
} else {
    wp_die('<div class="ness-container"><h3>Access Denied</h3><p>You must <a href="' . wp_login_url(get_permalink()) . '">log in</a> to use this page.</p></div>');
}

$season = getSeasonInProgress();

// Handle Form Submission
$inputPost = filter_input_array(INPUT_POST);
if (!empty($inputPost)) {
    // FILTER_REQUIRE_ARRAY is safer than FILTER_FORCE_ARRAY for inputs that MUST be arrays
    $playerIds = filter_input(INPUT_POST, "player_ids", FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
    $teamIds = filter_input(INPUT_POST, "team_ids", FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
    
    if ($userCanAssign && is_array($playerIds) && count($playerIds) > 0) {
        $playersAssigned = assignPlayers($season, $playerIds, $teamIds);
        
        $advisoryClass = "advisory-success";
        $advisoryMessage = "$playersAssigned ";
        $advisoryMessage .= ($playersAssigned == 1) ? "player " : "players ";
        $advisoryMessage .= "assigned to a team successfully.";        
    }
}

// Prepare Data for View
$teamOptions = "<option value=\"0\">-- Select Team --</option>" . PHP_EOL;        
$teamOptions .= createTeamOptions($season);
$assignments = createPlayerRows($season, $teamOptions);

if (empty($assignments)) {
    $advisoryClass = "advisory-info";
    $advisoryMessage = "There are no pool players available for season $season.";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pool to Team</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Assign Pool Players</h2>

    <?php if (!empty($advisoryMessage)) { ?>
        <div class="advisory-box <?php echo $advisoryClass; ?>">
            <?php echo $advisoryMessage; ?>
        </div>
    <?php } ?>
    
    <!-- NOTE: this script calls itself -->
    <form method="post" action="">  
      <table id="poolTable" class="display responsive nowrap" style="width:100%">
        <thead>
          <tr>
            <th style="width: 50px;">#</th>
            <th>Name (Photo)</th>
            <th>Assign To Team</th>
          </tr>
        </thead>
        <tbody>
            <?php echo($assignments); ?>
        </tbody>
      </table>
      
      <?php if (!empty($assignments)) { ?>
        <div style="margin-top:20px;">
            <input class="ness-btn" type="submit" value="Assign Selected Players">
        </div>
      <?php } ?>
    </form>  

</div>

<!-- Include Modern Modal Script -->
<script src="../common/popup.js"></script>

<!-- Get default WordPress HTML footer -->
<?php get_footer(); ?>
</body>
</html>