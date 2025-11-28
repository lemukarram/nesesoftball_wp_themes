<?php
/**
 * Modernized Player History Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. DataTables integration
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
// Adjust paths based on location
$common_dir = dirname(__FILE__) . "/../common/";
require_once($common_dir . "generic-functions.php");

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
    h3 { margin-top: 0; color: #555; }

    /* Buttons */
    .ness-btn {
        background-color: var(--theme-color) !important;
        color: white !important;
        border: none;
        padding: 8px 16px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        transition: background 0.3s;
        text-transform: uppercase;
        font-size: 0.9rem;
        text-decoration: none;
        display: inline-block;
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
        color: white;
    }
    
    .ness-btn-outline {
        background-color: transparent !important;
        border: 1px solid var(--theme-color) !important;
        color: var(--theme-color) !important;
    }
    .ness-btn-outline:hover {
        background-color: #f0f8f0 !important;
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
    }
    
    /* Profile Header */
    .profile-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
        background: var(--light-bg);
        padding: 20px;
        border-radius: 8px;
    }
    .profile-img img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    $('#historyTable').DataTable({
        responsive: true,
        paging: false,
        searching: false,
        info: false,
        ordering: true,
        order: [[ 0, "desc" ]] // Sort by Season Descending
    });
});
</script>

<?php

// --- Logic Functions ---

function seasonsPlayed($name) {
    global $wpdb;
    
    // Secure query
    $query = $wpdb->prepare("
        SELECT 
            SUBSTRING(r.season, 1, 4) as year,
            SUBSTRING(r.season, 5, 1) as session,
            t.name as team_name,
            r.draft_round,
            r.overall_pick
        FROM ness_registrations r
        JOIN ness_players p ON r.player_id = p.player_id
        JOIN ness_teams t ON t.team_id = r.team_id
        WHERE CONCAT(TRIM(p.name_first), ' ', TRIM(p.name_last)) = %s
        ORDER BY year DESC, session ASC", 
        $name
    );
    
    $results = $wpdb->get_results($query);
    return $results;
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE);

$userAllowed = false;
if (is_user_logged_in()) {
    $userAllowed = userIsCoachOrHigher();
}

$playerName = filter_input(INPUT_POST, "player_name");
// Fallback to GET for easier linking
if(empty($playerName)) $playerName = filter_input(INPUT_GET, "player_name");

?>
<!DOCTYPE html>
<html>
<head>
<title>Playing History</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 style="margin:0; border:none;">Playing History</h2>
        <a href="manage-player.php" class="ness-btn ness-btn-outline">Back to Search</a>
    </div>

    <?php if (!$userAllowed) { ?>
        <div class="advisory-box advisory-error" style="background:#f8d7da; padding:15px; border-radius:4px; color:#721c24;">
            <h3>Access Denied</h3>
            <p>You must be logged in as a manager or higher to view player history.</p>
        </div>
    <?php 
    get_footer();
    exit;
    } ?>

    <?php 
    if ($playerName) {
        $seasons = seasonsPlayed($playerName);
        
        if ($seasons) {
            // Get Image
            $imgSrc = (function_exists('imageName')) ? imageName($playerName) : '';
            ?>
            
            <div class="profile-header">
                <?php if($imgSrc) { ?>
                    <div class="profile-img">
                        <img src="<?php echo $imgSrc; ?>" alt="<?php echo $playerName; ?>" onerror="this.style.display='none'">
                    </div>
                <?php } ?>
                <div>
                    <h3 style="margin-bottom:5px; color:var(--theme-color);"><?php echo $playerName; ?></h3>
                    <span>Total Seasons: <strong><?php echo count($seasons); ?></strong></span>
                </div>
            </div>

            <table id="historyTable" class="display responsive nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Season</th>
                        <th>Team</th>
                        <th>Draft Round</th>
                        <th>Overall Pick</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($seasons as $season) { ?>
                    <tr>
                        <td data-label="Season"><?php echo $season->year . ' ' . $season->session; ?></td>
                        <td data-label="Team" style="font-weight:bold;"><?php echo $season->team_name; ?></td>
                        <td data-label="Draft Round"><?php echo $season->draft_round; ?></td>
                        <td data-label="Overall Pick"><?php echo $season->overall_pick; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            
        <?php } else { ?>
            <div style="padding:20px; background:var(--light-bg); border-radius:8px; text-align:center;">
                <p>No playing history found for <strong><?php echo $playerName; ?></strong>.</p>
                <a href="manage-player.php" class="ness-btn">Search Again</a>
            </div>
        <?php } 
    } else { ?>
        <div style="padding:20px; background:var(--light-bg); border-radius:8px; text-align:center;">
            <p>No player specified.</p>
            <a href="manage-player.php" class="ness-btn">Go to Dashboard</a>
        </div>
    <?php } ?>

</div>

<?php get_footer(); ?>
</body>
</html>