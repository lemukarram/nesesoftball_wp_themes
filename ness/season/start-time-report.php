<?php
/**
 * Modernized Start Time Report
 * Features:
 * 1. Robust WP Bootstrap
 * 2. DataTables with CSV Export
 * 3. Responsive UI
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

// --- CSS & JS Injection ---
?>
<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">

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
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    h2 { color: var(--theme-color) !important; margin-top: 0; }
    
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

    /* DataTables Customization */
    table.dataTable thead th {
        background-color: var(--theme-color) !important;
        color: white !important;
        padding: 12px;
    }
    
    /* Export Button Styling Override */
    div.dt-buttons .dt-button {
        background: var(--theme-color) !important;
        color: white !important;
        border: none !important;
        border-radius: 4px !important;
        padding: 8px 16px !important;
        margin-bottom: 15px;
    }
    div.dt-buttons .dt-button:hover {
        background: var(--theme-hover) !important;
    }

    /* Advisory Box */
    .advisory-box {
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border-left: 5px solid;
    }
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
        
        /* Highlight Diff Row if significant delay */
        table.dataTable tbody td[data-label="Diff"] {
            font-weight: bold;
            color: #d32f2f; 
        }
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
<!-- DataTables Buttons for CSV Export -->
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>

<script>
$(document).ready(function() {
    $('#reportTable').DataTable({
        responsive: true,
        dom: 'Bfrtip', // Enable Buttons
        buttons: [
            {
                extend: 'csvHtml5',
                text: 'Download CSV Report',
                title: 'Start_Time_Report_<?php echo date("Y-m-d"); ?>'
            }
        ],
        pageLength: 25,
        ordering: true,
        order: [[ 0, "desc" ]] // Default sort by Date DESC
    });
});
</script>

<?php

// --- Logic Functions ---

function getActualStartTimesRows($season) {
    global $wpdb;
    $rows = "";
    
    $query = "
        SELECT
            DATE(g.date_time) 'date',
            TIME_FORMAT(TIME(g.date_time), '%H:%i') 'scheduled',
            TIME_FORMAT(g.actual_start, '%H:%i') 'actual',
            TIME_FORMAT(SUBTIME(g.actual_start, TIME(g.date_time)), '%H:%i') 'delta',
            t1.name 'home',
            t2.name 'visitor',
            CONCAT(g.home_score, '-', g.visitor_score) 'score'
        FROM ness_games g, ness_teams t1, ness_teams t2
        WHERE g.season = '$season'
        AND g.actual_start IS NOT NULL 
        AND g.home_id = t1.team_id 
        AND g.visitor_id = t2.team_id
        ORDER BY 1 DESC";
        
    $results = $wpdb->get_results("$query");
    
    foreach($results as $result) {
        $date = $result->date;
        $scheduled = $result->scheduled;
        $actual = $result->actual;
        $diff = $result->delta;
        $home = $result->home;
        $visitor = $result->visitor;
        $score = $result->score;
        
        $rows .= "<tr>";
        $rows .= "<td data-label='Date'>$date</td>";
        $rows .= "<td data-label='Scheduled'>$scheduled</td>";
        $rows .= "<td data-label='Actual'>$actual</td>";
        $rows .= "<td data-label='Diff'>$diff</td>";
        $rows .= "<td data-label='Home'>$home</td>";
        $rows .= "<td data-label='Visitor'>$visitor</td>";
        $rows .= "<td data-label='Score'>$score</td>";
        $rows .= "</tr>";
    }
    return $rows;
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE);

$season = getSeasonInProgress();
$advisoryMessage = "";
$userAllowed = false;
$reportRows = "";

if (is_user_logged_in()) {
    $userAllowed = userIsBoardOrHigher();
    if ($userAllowed) {
        // No input filter needed for initial view, just show report
        $reportRows = getActualStartTimesRows($season);
        if (empty($reportRows)) {
            $advisoryMessage = "No actual start times recorded for season $season yet.";
        }
    } else {
        $advisoryMessage = "<div class='advisory-box advisory-error'>You do not have privileges to use this page.</div>";
    }
} else {
    $advisoryMessage = "<div class='advisory-box advisory-error'>You must <a href='" . wp_login_url(get_permalink()) . "'>log in</a> to use this page.</div>";
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Actual Start Times</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2><?php echo $season; ?> Start Time Differences</h2>
    
    <?php if (!empty($advisoryMessage) && empty($reportRows)) { 
        echo $advisoryMessage; 
    } ?>

    <?php if ($userAllowed && !empty($reportRows)) { ?>
        <table id="reportTable" class="display responsive nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Scheduled</th>
                    <th>Actual</th>
                    <th>Diff</th>
                    <th>Home</th>
                    <th>Visitor</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                <?php echo $reportRows; ?>
            </tbody>
        </table>
    <?php } ?>

</div>

<?php get_footer(); ?>
</body>
</html>