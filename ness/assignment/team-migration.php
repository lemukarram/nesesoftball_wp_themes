<?php
/**
 * Modernized Team Migration Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Visual Log Output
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

// Constants
define("PREVIEW", "preview");
define("EXECUTE", "execute");

// --- CSS & JS Injection ---
?>
<style>
    :root {
        --theme-color: #588157;
        --theme-hover: #3a5a3a;
        --light-bg: #f9f9f9;
        --border-color: #ddd;
        --warning-bg: #fff3cd;
        --warning-text: #856404;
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

    h2 { color: var(--theme-color) !important; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px;}
    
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
        text-decoration: none;
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
        color: white;
    }

    .ness-btn-secondary {
        background-color: #6c757d !important;
    }
    .ness-btn-secondary:hover {
        background-color: #5a6268 !important;
    }

    /* Warning Card */
    .warning-card {
        background: var(--warning-bg);
        border: 1px solid #ffeeba;
        color: var(--warning-text);
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .warning-card h3 { margin-top: 0; color: #856404 !important; }
    .warning-card ol { padding-left: 20px; margin-bottom: 0; }
    .warning-card li { margin-bottom: 5px; }

    /* Log Output */
    .log-container {
        background: #2d2d2d;
        color: #e0e0e0;
        padding: 15px;
        border-radius: 4px;
        max-height: 500px;
        overflow-y: auto;
        font-family: monospace;
        font-size: 0.85rem;
        margin: 20px 0;
        border-left: 5px solid var(--theme-color);
    }
    
    .log-entry { margin-bottom: 5px; border-bottom: 1px solid #444; padding-bottom: 2px; }
    .log-header { color: #fff; font-weight: bold; margin-top: 10px; border-bottom: 1px solid #666; }
    .log-success { color: #81c784; }
    .log-error { color: #e57373; }
    .log-info { color: #64b5f6; }
    .log-warn { color: #ffb74d; }

    /* Advisory Box */
    .advisory-box {
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border-left: 5px solid;
    }
    .advisory-error { background: #f8d7da; border-color: #dc3545; color: #721c24; }
</style>

<?php

// --- Logic Functions ---

function getOldTeams($season) {
    global $wpdb;
    $query = "select distinct(r.team_id), name 
        from ness_registrations r, ness_teams t 
        where r.season = '$season'
        and r.team_id = t.team_id 
        order by name; ";
    $results = $wpdb->get_results($query);
    return $results;
}

function getNewTeams($season) {
    global $wpdb;
    $query = "SELECT name, team_id FROM ness_teams WHERE season = '$season' ORDER BY name";
    $results = $wpdb->get_results($query);
    
    $newTeams = array();
    foreach ($results as $row) {
        $newTeams[$row->name] = $row->team_id;
    }
    return $newTeams;
}

function executeSql($action, $oldTeamId, $newTeamId, $season) {
    global $wpdb; 
    $output = "";
    
    if ($action == EXECUTE) {
        // Prepare not needed strictly if IDs are ints, but good practice
        $sql = $wpdb->prepare(
            "UPDATE ness_registrations SET team_id = %d WHERE team_id = %d AND season = %s",
            $newTeamId, $oldTeamId, $season
        );
        
        $wpdb->query($sql);
        
        if ($wpdb->last_error) {
            $output = "<span class='log-error'>Fatal DB Error: " . $wpdb->last_error . "</span>";
        } else {
            $output = "<span class='log-success'> -> Migrated " . $wpdb->rows_affected . " players to new team ID ($newTeamId)</span>";
        }
    } else {
        // Preview Mode
        $output = "<span class='log-info'> -> Would migrate players from ID $oldTeamId to ID $newTeamId</span>";
    }
    return $output;
}

function migrateTeams($season, $action) {
    $oldTeams = getOldTeams($season);
    $newTeams = getNewTeams($season);
    $logHtml = "";
    
    $logHtml .= "<div class='log-header'>Migration Stats</div>";
    $logHtml .= "<div class='log-entry'>Teams from last season: " . sizeof($oldTeams) . "</div>"; 
    $logHtml .= "<div class='log-entry'>Teams for this season: " . sizeof($newTeams) . "</div>"; 
    
    $orphanedTeamCount = sizeof($oldTeams) - sizeof($newTeams);
    if($orphanedTeamCount > 0) {
        $logHtml .= "<div class='log-entry log-warn'>Note: orphaned players from $orphanedTeamCount teams will be put in the draft (team_id = 0)</div>"; 
    }

    $i = 1;
    $prevTeamName = "";

    foreach ($oldTeams as $oldTeam) {
        $teamName = $oldTeam->name;
        $oldTeamId = $oldTeam->team_id;
        
        // Handle undefined index notice
        $newTeamId = isset($newTeams[$teamName]) ? $newTeams[$teamName] : 0;

        // Header for Team
        if ($teamName !== $prevTeamName) {
            $logHtml .= "<div class='log-header'>($i) Processing: $teamName</div>";
            $prevTeamName = $teamName;
            $i++;
        }

        if ($oldTeamId !== $newTeamId) {
            $logHtml .= "<div class='log-entry'>" . executeSql($action, $oldTeamId, $newTeamId, $season) . "</div>";
        } else {
            $logHtml .= "<div class='log-entry log-info'> -> No change needed (Old ID = New ID = $oldTeamId)</div>";
        }
    }
    return $logHtml;
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL);

$userAllowed = false;
if (is_user_logged_in()) {
    $userAllowed = userIsEditorOrHigher(); // Editor or Board typically
}

$season = computeRegistrationSeason();

?>
<!DOCTYPE html>
<html>
<head>
<title>Migrate Teams</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Team Migration Tool</h2>

    <?php if (!$userAllowed) { ?>
        <div class="advisory-box advisory-error">
            <h3>Access Denied</h3>
            <p>You must be a super-user to access this page.</p>
            <p>You must <a href="<?php echo wp_login_url(get_permalink()); ?>">log in</a> with appropriate permissions.</p>
        </div>
    <?php 
    get_footer();
    exit;
    } ?>

    <?php
    $action = filter_input(INPUT_POST, "action");
    
    if (!empty($action)) {
        // VIEW: Results (Preview or Execute)
        $title = ($action == EXECUTE) ? "Migration Results" : "Migration Preview";
        $results = migrateTeams($season, $action);
        ?>
        
        <h3><?php echo $title; ?></h3>
        
        <?php if($action == PREVIEW) { ?>
            <p>Review the log below. If correct, click <strong>Execute</strong> to commit changes.</p>
        <?php } else { ?>
            <p>Migration complete. See log below for details.</p>
        <?php } ?>
        
        <div class="log-container">
            <?php echo $results; ?>
        </div>
        
        <div style="display:flex; gap:10px; margin-top:20px;">
            <?php if($action == PREVIEW) { ?>
                <form method="POST" style="margin:0;">
                    <input type='hidden' name='action' value="<?php echo EXECUTE; ?>"/>
                    <button class="ness-btn" type="submit">Execute Migration</button>
                </form>
            <?php } ?>
            
            <button class="ness-btn ness-btn-secondary" onclick="window.location.href='team-migration.php'">Start Over / Quit</button>
        </div>

    <?php 
    } else { 
        // VIEW: Initial Warning
    ?>
        <div class="warning-card">
            <h3>⚠ Warning: Supplemental Draft Only</h3>
            <p>The team migration process should <strong>ONLY</strong> be run if all three of these conditions are met:</p>
            <ol>
                <li>This is a supplemental draft (i.e., not a complete league re-draft) season.</li>
                <li>Registration is <strong>completely</strong> closed.</li>
                <li>The new <strong><?php echo $season?></strong> team list has been uploaded.</li>
            </ol>
        </div>
        
        <form method="POST">
            <input type='hidden' name='action' value="<?php echo PREVIEW ?>"/>
            <div style="display:flex; gap:10px;">
                <button class="ness-btn" type="submit">Preview Migration</button>
                <button type="button" class="ness-btn ness-btn-secondary" onclick="window.history.back()">Cancel / Quit</button>
            </div>
        </form>
        
    <?php } ?>

</div>

<?php get_footer(); ?>
</body>
</html>