<?php
/**
 * Modernized Draft Order Loader
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Styled File Upload UI
 * 3. Scrollable Result Log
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
require_once($common_dir . 'load-functions.php');
require_once($common_dir . 'db-functions.php');
require_once(dirname(__FILE__) . '/common.php');

// Constants
define("COMPLETE", "Complete");
define("SUPPLEMENTAL", "Supplemental");
define("BLANK_COLUMNS", 0); 
define("COMPLETE_REDRAFT", "Round,Pick,Team");
define("SUPPPLEMENTAL_DRAFT", "Pick,Team");

// Array Keys for Draft Order Processing
define("TEAM_NAME", "team");
define("TEAM_ID", "team_id");
define("PICK", "pick");

// --- CSS & JS Injection ---
?>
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
    }

    h2 { color: var(--theme-color) !important; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }
    h3 { margin-top: 20px; color: #555; font-size: 1.2rem; }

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
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
    }

    /* Upload Area styling */
    .upload-box {
        border: 2px dashed #ccc;
        border-radius: 8px;
        padding: 40px;
        text-align: center;
        background: #fafafa;
        margin-bottom: 20px;
        transition: border-color 0.3s;
    }
    .upload-box:hover {
        border-color: var(--theme-color);
        background: #f0f8f0;
    }
    
    input[type="file"] {
        display: none; /* Hide default input */
    }
    
    .file-label {
        display: inline-block;
        padding: 10px 20px;
        background: #fff;
        border: 1px solid #ccc;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        color: #555;
    }
    
    .file-name-display {
        margin-top: 10px;
        font-style: italic;
        color: var(--theme-color);
    }

    /* Log Box */
    .log-container {
        background: #2d2d2d;
        color: #e0e0e0;
        padding: 15px;
        border-radius: 4px;
        height: 400px;
        overflow-y: auto;
        font-family: monospace;
        font-size: 0.85rem;
        margin-top: 20px;
        border-left: 5px solid var(--theme-color);
    }
    
    .log-entry { margin-bottom: 5px; border-bottom: 1px solid #444; padding-bottom: 2px; }
    .log-success { color: #81c784; }
    .log-error { color: #e57373; }
    .log-warn { color: #ffb74d; }
    .log-info { color: #64b5f6; }
    .log-header { font-weight:bold; color: #fff; background: #444; padding: 2px 5px; margin-top:10px; }

    /* Summary Table */
    .summary-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        font-size: 0.9rem;
    }
    .summary-table th, .summary-table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }
    .summary-table th {
        background-color: var(--theme-color);
        color: white;
    }
    .summary-table tr:nth-child(even) {
        background-color: #f2f2f2;
    }
    
    .advisory-box { padding: 15px; border-left: 5px solid #dc3545; background: #f8d7da; color: #721c24; border-radius:4px;}
</style>

<script>
function updateFileName(input) {
    var display = document.getElementById('fileName');
    if (input.files && input.files.length > 0) {
        display.textContent = "Selected: " + input.files[0].name;
        display.style.display = "block";
    } else {
        display.style.display = "none";
    }
}
</script>

<?php

// --- Logic Functions (Modified to return log strings instead of echo) ---

$draftType = NULL;

function insertDraft($season, $selection) {
    global $wpdb;
    $data = array();
    $data['season'] = $season;
    $data['round'] = $selection['round'];
    $data['pick'] = $selection['pick'];
    $data['team_id'] = $selection['team_id'];
    $data['player_id'] = $selection['player_id'];
    
    $result = $wpdb->insert("ness_drafts", $data);
    
    if (FALSE === $result) {
        return "<span class='log-error'>INSERT failed: " . $wpdb->last_error . "</span>";
    }
    return ""; // Success is silent in verbose logs to keep clutter down
}

function resetDraft($season) {
    global $wpdb;
    $log = "<div class='log-entry'>Deleting previous draft order for $season... ";
    $rowsDeleted = $wpdb->delete('ness_drafts', array('season' => $season ));
    $log .= "$rowsDeleted rows deleted.</div>";
    
    if ($rowsDeleted > 0) {
        $log .= registrationResetWarning();                
    }
    return array('rows' => $rowsDeleted, 'log' => $log);
}

function assignPlayer($logFile, $season, $playerId, $teamId, $draftRound, $draftPick) {
    global $wpdb;
    $set = array('team_id' => $teamId, 'draft_round' => $draftRound, 'overall_pick' => $draftPick);
    $where = array('season' => $season, 'player_id' => $playerId);
    
    $result = $wpdb->update("ness_registrations", $set, $where);
    if (FALSE === $result) {
        return "<span class='log-error'>UPDATE registration failed: " . $wpdb->last_error . "</span>";
    }
    return 1;
}

function insertPicks($season, $draftOrder) {
    global $wpdb;
    
    // Log file setup (kept for backend record)
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $logFile = $dir . $season . "_draft_order.txt";
    
    $logOutput = "<div class='log-header'>Processing Picks...</div>";
    
    foreach($draftOrder as $selection) {
        $round = $selection['round'];
        $pick = $selection['pick'];
        $teamId = $selection['team_id'];
        $teamName = $selection['team'];
        $playerId = $selection['player_id'];
        $playerName = $selection['player'];
        
        $logEntry = "R:$round P:$pick - Team: $teamName";
        if($playerName) $logEntry .= " - Player: $playerName";
        
        $wpdb->query('START TRANSACTION');
        
        $draftErr = insertDraft($season, $selection);
        
        $regResult = 1;
        $regErr = "";
        if (!empty($playerId)) {
            $regCheck = assignPlayer($logFile, $season, $playerId, $teamId, $round, $pick);
            if(is_string($regCheck)) {
                $regResult = FALSE;
                $regErr = $regCheck;
            }
        }
        
        if ($regResult && empty($draftErr)) {
            $wpdb->query('COMMIT');
            $logOutput .= "<div class='log-entry log-success'>$logEntry [OK]</div>";
        } else {
            $wpdb->query('ROLLBACK');
            $logOutput .= "<div class='log-entry log-error'>$logEntry [FAILED] $draftErr $regErr</div>";
        }
    }
    return $logOutput;
}

function generateTeamSummaryHTML($draftOrder) {
    // Sort logic handled outside, we assume draftOrder is passed correct
    $uniqNames = array_unique(array_column($draftOrder, TEAM_NAME));
    sort($uniqNames); // Sort alphabetically

    $html = '<div class="ness-container" style="margin-top:20px; border:1px solid #ccc; border-radius:8px;">';
    $html .= '<h3 style="margin-top:0;">Draft Summary by Team</h3>';
    $html .= '<table class="summary-table">';
    $html .= '<tr><th>Team</th><th>Picks</th></tr>';
    
    foreach($uniqNames as $team) {
        $html .= "<tr><td><strong>$team</strong></td><td>";
        $picks = [];
        foreach($draftOrder as $draftPick) {
            if ($draftPick[TEAM_NAME] === $team) {
                $picks[] = $draftPick[PICK];
            }
        }
        $html .= implode(", ", $picks) . "</td></tr>";
    }
    $html .= '</table></div>';
    return $html;
}

function findRequiredHeader($row) {
    if (isset($row[BLANK_COLUMNS + 2]) && strtoupper($row[BLANK_COLUMNS + 0]) == "ROUND" && strtoupper($row[BLANK_COLUMNS + 1]) == "PICK") {
            return COMPLETE;
    }
    if (isset($row[BLANK_COLUMNS + 1]) && strtoupper($row[BLANK_COLUMNS + 0]) == "PICK" && strtoupper($row[BLANK_COLUMNS + 1]) == "TEAM") {
            return SUPPLEMENTAL;
    }
    return NULL;
}

function verifyPlayerName($fullName) {
    $name = explode(" ", $fullName);
    if(count($name) < 2) return NULL;
    $fname = $name[0];
    $lname = $name[1];
    
    global $wpdb;
    $query = $wpdb->prepare("SELECT p.player_id as pid FROM ness_players p WHERE p.name_last=%s AND p.name_first=%s", $lname, $fname);
    
    $results = $wpdb->get_results($query);
    
    if (count($results) > 1) {
        return "MULTIPLE"; // Code for multiple
    } elseif (count($results) == 1) {
        return $results[0]->pid;        
    } else {
        return NULL;
    }
}

function getTeamId($season, $teamName) {
    global $wpdb;
    // Generic db function replacement if needed, assume it exists in db-functions.php or add logic here
    $id = $wpdb->get_var($wpdb->prepare("SELECT team_id FROM ness_teams WHERE season=%s AND name=%s", $season, $teamName));
    return $id;
}

function parseAndVerifyFields($season, $fileName) {
    
    $rows = readEntireCSV($fileName);
    $errorsFound = FALSE;
    global $draftType;
    $draftPicks = array();
    $log = "";

    foreach ($rows as $draftPick) {
        // Skip empty rows
        if(empty($draftPick) || count($draftPick) < 2) continue;

        // Header Detection
        if ($draftType == NULL) {
            $draftType = findRequiredHeader($draftPick); 
            if ($draftType != NULL) {
                $log .= "<div class='log-entry log-info'>Header found: <strong>$draftType</strong> Draft Mode</div>";
            }
            continue;
        }

        if ($draftType == COMPLETE) {
            $round = $draftPick[BLANK_COLUMNS + 0];
            $pick = $draftPick[BLANK_COLUMNS + 1];
            $teamName = $draftPick[BLANK_COLUMNS + 2];
            $playerName = isset($draftPick[BLANK_COLUMNS + 3]) ? $draftPick[BLANK_COLUMNS + 3] : null;
        } else {
            $round = NULL;
            $pick = $draftPick[BLANK_COLUMNS + 0];
            $teamName = $draftPick[BLANK_COLUMNS + 1];
            $playerName = NULL;
        }
        
        if ($playerName == "skip") {
            $log .= "<div class='log-entry log-warn'>Skipping line with Player Name = 'skip' (Pick $pick)</div>";
            continue;
        }

        $teamId = getTeamId($season, $teamName);
        if (empty($teamId)) {
            $errorsFound = TRUE;
            $log .= "<div class='log-entry log-error'>Error: '$teamName' is not a valid $season team.</div>";
        }
        
        $playerId = NULL;
        if (!empty($playerName)) {
            $check = verifyPlayerName($playerName);
            if ($check === "MULTIPLE") {
                $errorsFound = TRUE;
                $log .= "<div class='log-entry log-error'>Error: Multiple players found for '$playerName'.</div>";
            } elseif (empty($check)) {
                $errorsFound = TRUE;
                $log .= "<div class='log-entry log-error'>Error: '$playerName' is not a recognized player name.</div>";
            } else {
                $playerId = $check;
                // Check registration
                if (!isRegistered($season, $playerId)) {
                    $errorsFound = TRUE;
                    $log .= "<div class='log-entry log-error'>Error: '$playerName' is not registered for $season.</div>";
                }
            }
        }
        
        $draftPicks[] = array(
            "round"=>$round,
            "pick"=>$pick,  
            "team"=>$teamName,
            "team_id"=>$teamId,
            "player"=>$playerName,
            "player_id"=>$playerId
        );
    }

    if ($errorsFound) {
        return array('success' => false, 'log' => $log);
    } else {
        // Sort by pick number 
        usort($draftPicks, function($a, $b) {
            return ((int) $a['pick'] <=> (int) $b['pick']);                
        });
        return array('success' => true, 'log' => $log, 'data' => $draftPicks);
    }
}

function badPickSequence($draftOrder) {
    $expectedPickNumber = 1;
    foreach ($draftOrder as $draftPick) {
        $pickNumber = $draftPick['pick']; 
        if ( $pickNumber!= $expectedPickNumber) {
            return "<div class='log-entry log-error'>Bad pick sequence: Expecting $expectedPickNumber, found $pickNumber</div>";
        }
        $expectedPickNumber++;
    }
    return false;
}

function registrationResetWarning() {
    return "<div class='log-entry log-warn'>Note: If a player was removed as a manager, manually update their registration to clear assignments.</div>";
}

// --- Page Logic ---

$allowedUsers = array('cantoyac', 'markopfer', 'd.sanderson');
$contents = "";
$summaryHtml = "";
$showForm = false;

if (is_user_logged_in()) {
    $wpUser = wp_get_current_user();
    if (userIsEditorOrHigher()) {
        $showForm = true;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] == 0) {
                
                $fileNameFacts = $_FILES['csv_file'];
                $actualName = $fileNameFacts['name'];
                $assignedName = $fileNameFacts['tmp_name'];
                
                $contents .= "<div class='log-header'>Log for: $actualName</div>";
                
                $season = computeRegistrationSeason();
                $parseResult = parseAndVerifyFields($season, $assignedName);
                
                $contents .= $parseResult['log'];
                
                if ($parseResult['success']) {
                    $draftOrder = $parseResult['data'];
                    
                    $seqCheck = badPickSequence($draftOrder);
                    if ($seqCheck !== false) {
                        $contents .= $seqCheck;
                        $contents .= "<div class='log-entry log-error'>FATAL ERROR: Sequence check failed. Processing aborted.</div>";
                    } else {
                        // All checks pass, execute
                        $resetRes = resetDraft($season);
                        $contents .= $resetRes['log'];
                        
                        $contents .= insertPicks($season, $draftOrder);
                        $contents .= "<div class='log-entry log-success' style='margin-top:20px; border-top:1px solid #666; padding-top:10px;'> PROCESSING COMPLETED SUCCESSFULLY</div>";
                        
                        // Generate Summary
                        $summaryHtml = generateTeamSummaryHTML($draftOrder);
                    }
                } else {
                    $contents .= "<div class='log-entry log-error' style='margin-top:20px;'>Processing Failed. Please fix errors and try again.</div>";
                }
            } else {
                $contents .= "<div class='log-entry log-error'>Error: No CSV file uploaded.</div>";
            }
        }
    } else {
        $contents = "<div class='advisory-box'>Access Denied: You do not have privileges to use this feature.</div>";
    }
} else {
    $contents = "<div style='text-align:center; padding:40px;'>You must <a href='" . wp_login_url(get_permalink()) . "'>log in</a> to use this feature.</div>";    
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Load Draft Order</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">
    <h2>Load Draft Order</h2> 
    
    <?php if ($showForm) { ?>
        <form method="post" enctype="multipart/form-data">
            
            <div class="upload-box">
                <label for="csv_file" class="file-label">
                    Choose Draft Order CSV
                </label>
                <input type="file" name="csv_file" id="csv_file" accept=".csv" onchange="updateFileName(this)">
                <div id="fileName" class="file-name-display" style="display:none;"></div>
                <p style="margin-top:10px; color:#888; font-size:0.9rem;">
                    Supports: "Complete" (Round, Pick, Team, Player) or "Supplemental" (Pick, Team)
                </p>
            </div>

            <div style="text-align:center;">
                <input type="submit" class="ness-btn" value="Process Draft Order">
            </div>
        </form>
    <?php } ?>

    <!-- Results Log -->
    <?php if (!empty($contents) && $showForm) { ?>
        <div class="log-container">
            <?php echo $contents; ?>
        </div>
        <!-- Summary Table (outside log) -->
        <?php echo $summaryHtml; ?>
        
    <?php } elseif (!$showForm) { ?>
        <!-- Error Message View -->
        <?php echo $contents; ?>
    <?php } ?>

</div>

<?php get_footer(); ?>
</body>
</html>