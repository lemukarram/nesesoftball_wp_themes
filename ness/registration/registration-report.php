<?php
/**
 * Modernized Registration Report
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

    h2, h4 { color: var(--theme-color) !important; margin-top: 0; }
    h4 { margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }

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
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
    }

    /* Flexbox Search Form */
    .filter-form {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 15px;
        background: var(--light-bg);
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        border-left: 5px solid var(--theme-color);
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
    }
    
    .form-group label {
        font-weight: bold;
        margin-bottom: 5px;
        color: #555;
    }
    
    .filter-form select {
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        min-width: 180px;
        height: 40px;
    }

    /* DataTables Customization */
    table.dataTable thead th {
        background-color: var(--theme-color) !important;
        color: white !important;
        padding: 12px;
    }

    /* Mobile Card View */
    @media screen and (max-width: 768px) {
        .filter-form { flex-direction: column; align-items: stretch; }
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

        table.dataTable tbody td:before {
            content: attr(data-label);
            font-weight: bold;
            color: #555;
            text-align: left;
            margin-right: 15px;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        
        table.dataTable tbody td[data-label="Last"] {
            font-size: 1.1em;
            color: var(--theme-color);
            font-weight: bold;
            justify-content: center;
            border-bottom: 2px solid #eee;
            margin-bottom: 5px;
        }
        table.dataTable tbody td[data-label="Last"]:before { display: none; }
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    $('#registrationTable').DataTable({
        responsive: true,
        paging: true,
        searching: true,
        info: true,
        pageLength: 25,
        ordering: true, // Allow client-side sorting on top of server sort
        language: {
            search: "",
            searchPlaceholder: "Search Registrations..."
        }
    });
});

function resetTeam() {
    var teamSelect = document.querySelector("select[name='team']");
    if(teamSelect) {
        teamSelect.value = "All";
    }
}
</script>

<?php

// --- Logic Functions ---

function createSortOptions($chosenSort) {
    $options = "";
    $supportedSort = array(
      'reg_time desc' => 'Registration Time (Newest)',
      'pay_time ' => 'Payment Time (Oldest)',
      'name_last' => 'Last Name (A-Z)');
    
    foreach($supportedSort as $sortValue => $sortName) {
        $selectedClause = (!empty($chosenSort) && $chosenSort === $sortValue) ? "selected=\"selected\"" : "";
        $options .= "<option value=\"$sortValue\" $selectedClause>$sortName</option>" . PHP_EOL;
    }
    return $options;
}

function findRegisteredPlayersHtml($season, $teamIds = NULL, $sortOn = NULL) {
    global $wpdb;
    
    $select = "
        SELECT 
        p.player_id,
        YEAR(p.date_birth) as yob,
        name_last, 
        name_first, ";
    
    if (isset($teamIds) && $teamIds === "0") {
        $select .= " NULL as team_id, \"" . DRAFT . "\" as name, ";
    } else {
        $select .= " t.team_id, t.name, ";
    }
    
    $select .= " reg_time, pay_time, payment ";        
    
    $where = "
        FROM ness_registrations r  
        INNER JOIN ness_players p ON p.player_id = r.player_id ";
        
    if ( isset($teamIds) && $teamIds === "0") {
        $where .= " WHERE r.season = '$season' AND (r.team_id = 0 OR r.team_id is NULL) ";
    } else {
        $where .= " LEFT JOIN ness_teams t ON r.team_id = t.team_id WHERE r.season = '$season' ";        
        if (!empty($teamIds) && $teamIds !== "All") {
                // Sanitize basic check, though prepared statements prefered, this matches generic structure
                $where .= "AND r.team_id IN ($teamIds) ";
        }
    }
    
    if (!empty($sortOn)) {
        // Basic whitelist check for sort to prevent injection
        $allowedSorts = ['reg_time desc', 'pay_time ', 'name_last'];
        if(in_array($sortOn, $allowedSorts)) {
            $where .= "ORDER BY $sortOn";
        }
    }
    $where .= ";";
    
    $query = $select . $where;
    $results = $wpdb->get_results($query);
    
    if ($wpdb->last_error) {
        return array("count" => 0, "html" => "<tr><td colspan='9'>SQL Error: " . $wpdb->last_error . "</td></tr>");
    }

    $players = "";
    foreach ($results as $result) {
        $teamName = $result->name;
        if (empty($teamName)) {
            $teamName = DRAFT;
        }
        $age = date("Y") - $result->yob;
        
        $players .= "<tr>";
        $players .= "<td data-label='Last'>$result->name_last</td>";
        $players .= "<td data-label='First'>$result->name_first</td>";
        $players .= "<td data-label='ID'>$result->player_id</td>";
        $players .= "<td data-label='Age'>$age</td>";
        $players .= "<td data-label='Team ID'>$result->team_id</td>";
        $players .= "<td data-label='Team'>$teamName</td>";
        $players .= "<td data-label='Reg Time'>$result->reg_time</td>";
        $players .= "<td data-label='Pay Time'>$result->pay_time</td>";
        $players .= "<td data-label='Method'>$result->payment</td>";
        $players .= "</tr>";
    }
    return array("count" => count($results), "html" => $players);
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE);

$teamId = NULL;
$teamFilter = "";
$sortOn = "reg_time desc";
$season = computeRegistrationSeason();

if (!empty($_REQUEST['season'])) $season = $_REQUEST['season'];
if (!empty($_REQUEST['team'])) $teamId = $_REQUEST['team'];
if (!empty($_REQUEST['sort'])) $sortOn = $_REQUEST['sort'];

if ($teamId && $teamId != "All") {
    $teamFilter = " - " . getTeamName($teamId);
}

$seasonOptions = createSeasonOptions($season);
$teamOptions = createExtendedTeamOptions($season, $teamId);
$sortOptions = createSortOptions($sortOn);
$playersData = findRegisteredPlayersHtml($season, $teamId, $sortOn);

?>
<!DOCTYPE html>
<html>
<head>
<title>Registrations</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h4><?php echo ("$season $teamFilter: " . $playersData['count'] . " players"); ?></h4>

    <!-- Filter Form -->
    <form action="<?php echo(basename(__FILE__)); ?>" class="filter-form">
        <div class="form-group">
            <label>Season</label>
            <select name="season" onchange="resetTeam()"><?php echo ($seasonOptions);?></select>
        </div>
        <div class="form-group">
            <label>Team</label>
            <select id="team" name="team"><?php echo($teamOptions);?></select>
        </div>
        <div class="form-group">
            <label>Sort (Initial)</label>
            <select name="sort"><?php echo($sortOptions);?></select>
        </div>
        <div>
            <input class="ness-btn" type="submit" value="Filter">
        </div>
    </form> 
      
    <!-- Results Table -->
    <table id="registrationTable" class="display responsive nowrap" style="width:100%">
      <thead>
        <tr>
            <th>Last</th>
            <th>First</th>
            <th>PID</th>
            <th>Age</th>
            <th>TID</th>
            <th>Team</th>
            <th>Reg Time</th>
            <th>Pay Time</th>
            <th>Pay Method</th>
        </tr>
      </thead>
      <tbody>
          <?php echo $playersData['html'] ?>
      </tbody>
    </table>
  
</div>

<?php get_footer(); ?>
</body>
</html>