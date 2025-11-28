<?php
/**
 * Modernized Players Page
 * * Improvements:
 * 1. Robust path handling for wp-load.php
 * 2. DataTables integration for Search/Sort
 * 3. Responsive Card View for Mobile
 * 4. Flexbox Form Layout
 * 5. Applied Theme Color #588157
 */

define("CHECK_MARK", '&#10003;'); 

// --- 1. Robust WordPress Bootstrap ---
$path_to_wp = $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php';
if ( file_exists( $path_to_wp ) ) {
    require_once( $path_to_wp );
} else {
    // Fallback for weird server configs
    require_once( dirname( __FILE__ ) . '/../../../../wp-load.php' );
}

// Include legacy helpers
// Note: We use dirname(__FILE__) to ensure relative paths work regardless of where this is included
require_once( dirname(__FILE__) . '/../common/generic-functions.php');
require_once( dirname(__FILE__) . '/../common/db-functions.php');

// --- 2. Logic Functions ---

function buildSelectStatement($season, $selectedTeamId) {
    $select = "
        SELECT 
        r.draft_round,
        p.player_id as pid, 
        YEAR(p.date_birth) as yob,
        p.name_last, 
        p.name_first,
        r.team_id,
        r.is_new,
        p.position,
        p.number_pref as numbers,        
        p.size, 
        r.mon_games as mondays,
        r.wed_games as wednesdays,
        YEAR(p.date_birth) as yob,
        p.email,
        p.phone_day as home_phone,
        p.phone_eve as mobile_phone,
        p.name_contact as contact_name,
        p.phone_contact as contact_phone, 
        ";
    if (isset($selectedTeamId) && $selectedTeamId === "0") {
        $select .= "\"" . DRAFT . "\" as name ";
    } else {
        $select .= " t.name ";
    }
    
    $where = "
        FROM ness_registrations r  
        INNER JOIN ness_players p
        ON p.player_id = r.player_id ";
    if ( isset($selectedTeamId) && $selectedTeamId === "0") {
        $where .= "
            WHERE r.season = '$season'
            AND (r.team_id = 0 OR r.team_id is NULL) ";
    } else {
        $where .= "
            LEFT JOIN ness_teams t
            ON r.team_id = t.team_id
            WHERE r.season = '$season' ";        
        if (!empty($selectedTeamId) && $selectedTeamId !== "All") {
                $where .= "AND r.team_id IN ($selectedTeamId) ";
        }
    }
    
    $where .= "ORDER BY 4, 5 DESC ";
    $query = $select . $where;
    return $query;
}

function buildHTML($results, $season, $printView, $teamView) {
    $players = NULL;
    foreach ($results as $result) {
        $effectiveAge = date("Y") - $result->yob;
        $seventyPlus = ($effectiveAge >= 70) ? CHECK_MARK : NULL;
        $newPlayer   = (!empty($result->is_new)) ? CHECK_MARK : NULL;
        
        $draftRound = $result->draft_round;
        $firstName  = trim($result->name_first); 
        $lastName   = trim($result->name_last);
        $fullName   = $firstName . ' ' . $lastName;
        $teamId     = $result->team_id;

        $players .= "<tr>";

        // --- Logic for Cells with Data Labels for Mobile Cards ---
        
        if ($printView) {
            $players .= "<td data-label='Last Name'>$lastName</td>";            
        } else {
            if ($teamView) {
                // Pic
                $imgSrc = getPlayerThumbnail($fullName); 
                $players .= "<td data-label='Pic'><img src=\"$imgSrc\" alt=\"$fullName\" class='player-image-64'></td>";
            } 
            // Name Link
            $players .= "<td data-label='Last Name'><a href='javascript:popup(\"{$result->pid}\");'>$lastName</a></td>";            
        }

        $players .= "<td data-label='First Name'>$firstName</td>";
        $playingAge = date("Y") - $result->yob;

        if ($printView) {
            $players .= "<td data-label='Round'>$draftRound</td>";
            $players .= "<td data-label='Age'>$playingAge</td>";
            $players .= "<td data-label='Home Phone'>" . $result->home_phone . "</td>";
            $players .= "<td data-label='Mobile'>" . $result->mobile_phone . "</td>";
            $players .= "<td data-label='Email'>" . $result->email . "</td>";
            $players .= "<td data-label='Contact Name'>" . $result->contact_name . "</td>";
            $players .= "<td data-label='Contact Phone'>" . $result->contact_phone . "</td>";
            $players .= "<td data-label='Mon'>" . $result->mondays . "</td>";
            $players .= "<td data-label='Wed'>" . $result->wednesdays . "</td>";
            $players .= "<td data-label='Pref #'>" . $result->numbers . "</td>";
            $players .= "<td data-label='Position'>" . $result->position . "</td>";
            $players .= "<td data-label='Size'>" . $result->size . "</td>";
        } else {
            $players .= "<td data-label='New'>$newPlayer</td>";
            $players .= "<td data-label='70+'>$seventyPlus</td>";            
        }

        //if (!$printView && !$teamView) {
            $teamName = $result->name;
            if (empty($teamName)) {
                $teamName = DRAFT;
            } else {
                $teamName = "<a href='players.php?team=$teamId&season=$season'>{$teamName}</a>";
            }
            $players .= "<td data-label='Team'>$teamName</td>";
        //}
        $players .= "</tr>" . PHP_EOL;
    }
    return $players; 
}

function findRegisteredPlayers($season, $printView, $teamView, $selectedTeamId) {
    global $wpdb;
    $query = buildSelectStatement($season, $selectedTeamId);    
    $results = $wpdb->get_results($query);
    if ($wpdb->last_error) {
        echo 'findRegisteredPlayers SQL error: ' . $wpdb->last_error . PHP_EOL;
    }
    $players = buildHTML($results, $season, $printView, $teamView);
    return array("count" => count($results), "html" => $players);
}

// --- 3. Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE);

$season = NULL;
$teamId = NULL;
$printView = FALSE;
$teamView = FALSE;

if (!is_user_logged_in()) {
    get_header();
    $loginUrl = wp_login_url(get_permalink());
    echo '<div class="container" style="padding: 50px 0; text-align: center;">';
    echo '<p>You must <a href="' . $loginUrl . '">log in</a> to use this page.</p>';
    echo '</div>';
    get_footer();
    exit;
}

$season = computeRegistrationSeason();

if (empty($_REQUEST)) {
    $team = "All"; 
} else {
    $team = $_REQUEST['team'];
    if ($team == "All") {
        $teamView = FALSE;
    } else {
        $teamId = $team;
        $teamName = getTeamName($teamId);
        $teamView = TRUE;
    }
    if (!empty($_REQUEST['season'])) {
        $season = $_REQUEST['season'];
    } 
    if (!empty($_REQUEST['print_view']) && $teamView && userIsCoachOrHigher()) {
        $printView = TRUE;
    }
}

$seasonOptions = createSeasonOptions($season);
$teamOptions = createExtendedTeamOptions($season, $teamId);
$players = findRegisteredPlayers($season, $printView, $teamView, $teamId);

$summary = $season;
if ($team != "All") {
    $summary .= " $teamName";
}
$summary .= ": " . $players['count'] . " players";

?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo $season?> Players</title>
<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css">

<style>
    /* Legacy Styles */
    <?php include '../common/extra-style.css'; ?>
    
    img { height:30px; transition: height 0.2s; }
    img:hover { height:150px; position:absolute; z-index:99; }

    /* --- Theme Variables --- */
    :root {
        --theme-color: #588157 !important;
        --theme-color-hover: #3a5a3a !important;
    }

    /* --- Modern Flexbox Form --- */
    .regDiv {
        max-width: 100%;
        margin: 20px auto;
        padding: 20px;
        background: #fff;
    }
    
    .filter-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 15px;
        background: #f9f9f9;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    
    .filter-form select {
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        min-width: 150px;
    }

    .filter-form input[type="submit"] {
        padding: 8px 20px;
        background-color: var(--theme-color);
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s;
        width: 25%;
        min-width:200px;
    }

    .filter-form input[type="submit"]:hover {
        background-color: var(--theme-color-hover);
    }
    
    .filter-form label {
        margin-right: 5px;
        font-weight: bold;
        color: #333;
    }

    /* Links Branding */
    a {
        color: var(--theme-color);
        text-decoration: none;
    }
    a:hover {
        color: var(--theme-color-hover);
        text-decoration: underline;
    }

    /* --- DataTables Overrides for Theme Color --- */
    table.dataTable {
        width: 100% !important;
        border-collapse: collapse;
    }
    
    /* Table Headers */
    table.dataTable thead th {
        background-color: var(--theme-color);
        color: white;
        padding: 12px 10px;
    }
    
    /* Pagination Buttons Active State */
    .dataTables_wrapper .dataTables_paginate .paginate_button.current, 
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: var(--theme-color) !important;
        color: white !important;
        border-color: var(--theme-color-hover) !important;
    }
    
    /* Search Box Focus */
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: var(--theme-color);
        outline: none;
    }

    .dataTables_wrapper .dataTables_length select{
        min-width: 80px;
    }

    /* Mobile Card View (Max Width 768px) */
    @media screen and (max-width: 768px) {
        /* Hide default table headers */
        table.dataTable thead { display: none; }
        
        /* Make rows look like cards */
        table.dataTable tbody tr {
            display: block;
            margin-bottom: 20px;
            border: 1px solid #e0e0e0;
            border-top: 4px solid var(--theme-color); /* Green top border for branding */
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            background: #fff;
            padding: 10px;
        }
        
        /* Make cells look like list items */
        table.dataTable tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f0f0f0;
            padding: 8px 5px;
            text-align: right;
        }
        
        table.dataTable tbody td:last-child {
            border-bottom: none;
        }

        /* Inject labels from data-label attribute */
        table.dataTable tbody td:before {
            content: attr(data-label);
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.85rem;
            color: #555;
            text-align: left;
            margin-right: 15px;
        }
        
        /* Adjust filter form for mobile */
        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>
</head>
<body>

<?php if (!$printView) { get_header(); } ?>

<div class="regDiv">
  
    <?php if (!$printView) { ?>
        <div class="alert alert-info" style="margin-bottom:15px; background-color: #f0f8f0; border-color: #588157; color: #2d422d;">
             To learn how this page works, <a href='http://www.neseniorsoftball.com/new-players-page/'> click here</a>.
        </div>
    <?php } ?>

    <h4 style="margin-bottom: 20px; color: #333;"><?php echo $summary ?></h4>

    <?php if (!$printView) { ?>
    <!-- Flexbox Form -->
    <form action="<?php echo(basename(__FILE__)); ?>" class="filter-form">
        <div>
            <label>Season</label>
            <select name="season" onchange="resetTeam()"><?php echo ($seasonOptions) ?></select>
        </div>
        
        <div>
            <label>Team</label>
            <select id="team" name="team"><?php echo($teamOptions) ?></select>
        </div>
        
        <?php if (is_user_logged_in() && userIsCoachOrHigher() && $teamView) { ?>
            <div style="display:flex; align-items:center;">
                <input type="checkbox" name="print_view" id="pv" style="height:20px;display:inline-block;opacity:100;"> 
                <label for="pv" style="margin-left:5px; font-weight:normal;">Printable Roster</label>
                
                
            </div>
        <?php } ?>
        <div>
            <label></label>
            <input class="regButton" type="submit" value="Go">
        </div>
        
    </form>
    <?php } ?>

    <!-- Modern Data Table -->
    <table id="playersTable" class="display responsive nowrap" style="width:100%">
        <thead>
            <tr>
            <?php if ($printView) { ?>
                 <th>Last Name</th>
                 <th>First Name</th>
                 <th>Draft Rnd</th>
                 <th>Age</th>
                 <th>Home Phone</th>
                 <th>Mobile Phone</th>
                 <th>Email</th>
                 <th>Contact Name</th>
                 <th>Contact Phone</th>
                 <th>Mon</th>
                 <th>Wed</th>
                 <th>Pref #</th>
                 <th>Position</th>
                 <th>Size</th>
                 <th>Team</th>
            <?php } else { ?>
                 <?php if ($teamView) { echo "<th>Pic</th>"; } ?>
                 <th>Last Name</th>
                 <th>First Name</th>
                 <th>New</th>
                 <th>70+</th>
                 <?php //if ($teamView) {  ?><th>Team</th><?php //} ?>
            <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php echo $players['html'] ?>
        </tbody>
    </table>
  
</div>

<script src="../common/reset-team.js"></script>
<script src="../common/popup.js"></script>

<!-- jQuery (Ensure it's loaded) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- DataTables JS -->
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#playersTable').DataTable({
        responsive: true, // Enable default responsive behavior (collapsing columns)
        paging: true,     // Changed to true for better UI, or keep false if preferred
        pageLength: 25,   // Default page size if paging is on
        searching: true,  // Enable Search
        info: true,       // Show "Showing X of Y entries"
        order: [],        // Initial sort (none, respects PHP sort)
        language: {
            // Remove 'Show' and 'entries' text, keeping only the dropdown
            lengthMenu: "_MENU_",
            // Remove 'Search:' label, keeping only the input box
            search: "",
            searchPlaceholder: "Search Name, Team, etc..."
        }
    });
});
</script>

<?php if (!$printView) { get_footer(); } ?>

</body>
</html>