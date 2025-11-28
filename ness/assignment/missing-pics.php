<?php
/**
 * Modernized Missing Pics Report
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Directory Scanning
 * 3. Responsive DataTables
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
        max-width: 900px;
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

    /* Flexbox Filter Form */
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
        min-width: 200px;
        height: 40px;
    }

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
            padding: 10px 0;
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
        
        table.dataTable tbody td[data-label="Missing File"] {
            font-family: monospace;
            color: #d63384;
            word-break: break-all;
        }
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    $('#missingTable').DataTable({
        responsive: true,
        paging: true,
        searching: true,
        info: true,
        pageLength: 25,
        ordering: true,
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

function resetTeam() {
    var teamSelect = document.querySelector("select[name='team_id']");
    if(teamSelect) {
        teamSelect.value = "All";
    }
}
</script>

<?php

// --- Logic Functions ---

function buildExistingImageList($directory) {
    if (!is_dir($directory)) {
        return array(); // Graceful fail if dir doesn't exist
    }
    
    $existingImages = scandir($directory);
    
    // Filter out non-image files (dots and files without underscores)
    foreach ($existingImages as $key => $value) {
        if ($value === '.' || $value === '..' || !strrchr($value, "_")) {
            unset($existingImages[$key]);
        }
    }
    return $existingImages;
}

function buildDesiredImageList($season, $teamId = NULL) {
    global $wpdb;
    $sql = "
        SELECT 
            LOWER(CONCAT(RTRIM(name_last), '_', RTRIM(name_first), '.jpg')) as name,
            team_id
        FROM ness_registrations r  
        INNER JOIN ness_players p
        ON p.player_id = r.player_id
        WHERE season = '$season' ";
        
    if (isset($teamId) && $teamId !== "All") {
        if ($teamId === "0") {
            $sql .= "AND (team_id is NULL or team_id = '0') ";
        } else {
            // Sanitize ID
            $safeId = intval($teamId);
            $sql .= "AND team_id = $safeId ";
        }
    }
    
    $sql .= "ORDER BY name";    
    $results = $wpdb->get_results($sql);
    
    if ($wpdb->last_error) {
        return "ERROR";
    }
    return $results;    
}

function buildMissingImageRows($desiredList, $existingList) {
    if ($desiredList === "ERROR") return "";
    
    $rows = "";
    $i = 1;
    foreach ($desiredList as $desiredImage) {
        $name = $desiredImage->name;
        // Check if name exists in the array of files
        $found = in_array($name, $existingList);
        
        if (!$found) {
            $teamName = getTeamName($desiredImage->team_id);
            $rows .= "<tr>";
            $rows .= "<td data-label='#'>$i</td>";
            $rows .= "<td data-label='Team'>$teamName</td>";
            $rows .= "<td data-label='Missing File'>$name</td>";
            $rows .= "</tr>";
            $i++;
        }
    }
    return $rows;
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE);

$season = computeRegistrationSeason();
$teamId = "All";

if (!empty($_REQUEST['season'])) {
    $season = $_REQUEST['season'];
}
if (isset($_REQUEST['team_id'])) {
    $teamId = $_REQUEST['team_id'];
}

// Determine Image Directory (Standardized path)
$imageDirectory = $_SERVER['DOCUMENT_ROOT'] . '/images/players';

// Build Lists
$desiredImages = buildDesiredImageList($season, $teamId);
$existingImages = buildExistingImageList($imageDirectory);
$missingRows = buildMissingImageRows($desiredImages, $existingImages);

$seasonOptions = createSeasonOptions($season);
$teamOptions = createExtendedTeamOptions($season, $teamId);

?>
<!DOCTYPE html>
<html>
<head>
<title>Missing Pics</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Missing Player Pictures</h2>
    
    <?php if (empty($existingImages)) { ?>
        <div class="advisory-box advisory-error">
            Warning: Image directory not found or empty at: <code><?php echo $imageDirectory; ?></code>
        </div>
    <?php } ?>

    <!-- Filter Form -->
    <form action="<?php echo(basename(__FILE__)); ?>" class="filter-form">
        <div class="form-group">
            <label>Season</label>
            <select name="season" onchange="resetTeam()"><?php echo ($seasonOptions);?></select>
        </div>
        <div class="form-group">
            <label>Team</label>
            <select name="team_id"><?php echo($teamOptions);?></select>
        </div>
        <div>
            <input class="ness-btn" type="submit" value="Check Missing">
        </div>
    </form>   
    
    <!-- Results Table -->
    <table id="missingTable" class="display responsive nowrap" style="width:100%">
      <thead>
        <tr>
            <th style="width:50px;">#</th>
            <th>Team</th>
            <th>Expected Image Name</th>
        </tr>
      </thead>
      <tbody>
          <?php echo($missingRows);?>
      </tbody>
    </table>
  
</div>

<?php get_footer(); ?>
</body>
</html>