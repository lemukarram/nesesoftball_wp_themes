<?php
/**
 * Modernized No Draft Round Report
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Responsive DataTables
 * 3. Theme Color #588157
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
        max-width: 800px;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        color: #333;
    }

    h2 { color: var(--theme-color) !important; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }
    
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
        
        table.dataTable tbody td[data-label="Player"] {
            font-weight: bold;
            color: var(--theme-color);
            font-size: 1.1em;
        }
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    $('#noDraftTable').DataTable({
        responsive: true,
        paging: false,
        searching: true,
        info: false,
        ordering: true,
        order: [[ 1, "asc" ]] // Sort by Player Name by default
    });
});
</script>

<?php

// --- Logic Functions ---

function noDraftRoundAssigned($season) {
    global $wpdb;
    $query = "SELECT CONCAT(name_first, ' ' , name_last) AS name,
                 t.name AS team
              FROM ness_registrations r, ness_players p, ness_teams t
              WHERE r.player_id = p.player_id
              AND r.team_id = t.team_id
              AND r.season LIKE '$season'
              AND (`draft_round` IS NULL OR draft_round = 0)
              ORDER BY 1";
              
    $results = $wpdb->get_results($query);
    
    if (!empty($wpdb->last_error)) {
        return "ERROR"; 
    }
    return $results;
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE);

$userAllowed = false;
if (is_user_logged_in()) {
    $userAllowed = userIsCoachOrHigher();
}

?>
<!DOCTYPE html>
<html>
<head>
<title>No Draft Round</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Missing Draft Rounds</h2>

    <?php if (!$userAllowed) { ?>
        <div class="advisory-box advisory-error">
            <h3>Access Denied</h3>
            <p>You must be logged in as a manager or higher to view this page.</p>
        </div>
    <?php 
    get_footer();
    exit;
    } ?>

    <?php
    $season = getSeasonInProgress();
    $players = noDraftRoundAssigned($season);
    
    if ($players === "ERROR") {
        echo '<div class="advisory-box advisory-error">Database Query Failed.</div>';
    } elseif (empty($players)) {
        echo '<div class="advisory-box advisory-info" style="border-color:#28a745; background:#d4edda; color:#155724;">';
        echo "All players in season <strong>$season</strong> have been assigned a draft round.";
        echo '</div>';
    } else {
        echo "<p style='margin-bottom:20px;'>The following players in <strong>$season</strong> are assigned to teams but are missing a draft round.</p>";
    ?>
    
    <table id="noDraftTable" class="display responsive nowrap" style="width:100%">
        <thead>
            <tr>
                <th style="width:50px;">#</th>
                <th>Player Name</th>
                <th>Team Assigned</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i = 1;
            foreach ($players as $player) {
                echo "<tr>";
                echo "<td data-label='#'>$i</td>";
                echo "<td data-label='Player'>" . $player->name . "</td>";
                echo "<td data-label='Team'>" . $player->team . "</td>";
                echo "</tr>";
                $i++;
            }
            ?>
        </tbody>
    </table>
    
    <?php } ?>

</div>

<?php get_footer(); ?>
</body>
</html>