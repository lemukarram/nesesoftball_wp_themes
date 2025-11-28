<?php
/**
 * Modernized Team Loader Page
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
require_once(dirname(__FILE__) . '/../common/generic-functions.php');

$season = computeRegistrationSeason();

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
        max-width: 800px;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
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
        height: 300px;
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

// --- Logic Functions ---

function constructLogoName($team) {
  $pieces = explode(" ", $team);
  if (count($pieces) > 1) {
    $pieces[1] = strtolower($pieces[1]);
    $name = implode($pieces);
  } else {
    $name = $team;
  }
  return $name . ".png";
}

function insertTeam($division, $team, $managerId, $assistantId) {

    global $season;
    global $wpdb;
       
    if ($managerId == NULL) $managerId = "NULL";
    if ($assistantId == NULL) $assistantId = "NULL";
    
    // Check for duplicates
    $whereClause = $wpdb->prepare("WHERE season = %s AND division = %s AND name = %s", $season, $division, $team);
    
    $wpdb->get_results("SELECT * FROM ness_teams $whereClause;");
    $rowcount = $wpdb->num_rows;

    if ($rowcount > 0) {
        // Update Existing
        $wpdb->query("UPDATE ness_teams SET manager_id = $managerId, assistant_id = $assistantId $whereClause;");
        
        if ($wpdb->last_error !== '') {
            return "<span class='log-error'>DB Error: UPDATE failed - " . $wpdb->last_error . "</span>";
        } else {
            return "<span class='log-info'>Updated: Team '$team' already exists. Manager IDs refreshed.</span>";
        }
    } else {
        // Insert New
        $data = array(
            'season' => $season,
            'division' => $division,
            'name' => $team,
            'manager_id' => ($managerId === "NULL" ? null : $managerId),
            'assistant_id' => ($assistantId === "NULL" ? null : $assistantId),
            'logo_file' => constructLogoName($team)
        );
        
        $format = array('%s', '%s', '%s', '%d', '%d', '%s');
        
        $wpdb->insert("ness_teams", $data, $format);
        
        if ($wpdb->last_error !== '') {
            return "<span class='log-error'>DB Error: INSERT failed - " . $wpdb->last_error . "</span>";
        }
        return "<span class='log-success'>Success: Team '$team' inserted (ID: " . $wpdb->insert_id . ")</span>";
    }
}

function extractPlayerId($players) {
    foreach ($players as $player) {
        return $player->player_id;
    }
}

function findPlayerId($fullName) {
    global $wpdb;
    $names = explode(' ' , $fullName);
    
    // Basic validation to prevent offset errors
    if(count($names) < 2) return NULL;
    
    $first = $names[0];
    $last = $names[1];
    
    $query = $wpdb->prepare("SELECT p.player_id FROM ness_players p WHERE name_first = %s AND name_last = %s", $first, $last);
    
    $results = $wpdb->get_results($query);
    $rowcount = $wpdb->num_rows;
    
    if ($rowcount > 1) {
        // Return error string instead of dying to keep log intact
        return "ERROR_MULTIPLE";
    }
    
    $playerId = NULL;
    if ($rowcount == 1) {
        $playerId = extractPlayerId($results);
    }
    
    return $playerId;
}

function processRow($csvRow) {
    $column = explode(",", $csvRow);
    
    // Basic validation
    if (empty(trim($csvRow))) return ""; // Skip empty
    if (count($column) < 5) return "<div class='log-entry log-warn'>Skipping malformed row.</div>";
    
    $team = trim($column[1]); 
    
    // Header check
    if (strcasecmp($team, "TEAM NAME") == 0) return "<div class='log-entry log-info'>Skipping header line.</div>";
    if (strlen($team) == 0) return ""; // Skip empty
    
    $division = trim($column[0]); 
    $manager = trim($column[2]); 
    $assistant = trim($column[4]);

    $result = "<div class='log-entry'>Processing Team: <strong>$team</strong> ($division)... ";
    
    $managerId = NULL;
    if (!empty($manager) && strtoupper($manager) != "NONE") {
        $foundId = findPlayerId($manager);
        if ($foundId === "ERROR_MULTIPLE") {
             $result .= "<br><span class='log-error'>FATAL: Multiple players found for manager '$manager'.</span>";
             return $result . "</div>";
        } elseif (empty($foundId)) {
            $result .= "<br><span class='log-warn'>Warning: Manager '$manager' not found in player DB.</span>";
        } else {
            $managerId = $foundId;
        }
    }
    
    $assistantId = NULL;
    if (!empty($assistant) && strtoupper($assistant) != "NONE") {
        $foundId = findPlayerId($assistant);
        if ($foundId === "ERROR_MULTIPLE") {
             $result .= "<br><span class='log-error'>FATAL: Multiple players found for assistant '$assistant'.</span>";
             return $result . "</div>";
        } elseif (empty($foundId)) {
            $result .= "<br><span class='log-warn'>Warning: Assistant '$assistant' not found in player DB.</span>";
        } else {
            $assistantId = $foundId;
        }
    }
    
    $result .= "<br>" . insertTeam($division, $team, $managerId, $assistantId);
    $result .= "</div>";

    return $result;
}

// --- Page Logic ---

$allowedUsers = array('cantoyac', 'markopfer', 'd.sanderson');
$contents = "";
$showForm = false;

if (is_user_logged_in()) {
    $wpUser = wp_get_current_user();
    $wpUserLogin = $wpUser->user_login;
    
    if (in_array($wpUserLogin, $allowedUsers)) {
        $showForm = true;
        
        // Handle Form Submit
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] == 0) {
                $fileNameFacts = $_FILES['csv_file'];
                $actualName = $fileNameFacts['name'];
                $assignedName = $fileNameFacts['tmp_name'];
                
                $contents .= "<h4 style='color:#fff; border-bottom:1px solid #555; padding-bottom:10px;'>Log for: $actualName</h4>";
                
                $csvFile = fopen($assignedName, 'r');
                if ($csvFile) {
                    while (!feof($csvFile)) {
                        $csvRow = fgets($csvFile);
                        if($csvRow) {
                            $contents .= processRow($csvRow);
                        }
                    }
                    fclose($csvFile);
                } else {
                    $contents .= "<div class='log-error'>Error: Can't open uploaded file.</div>";
                }
            } else {
                $contents .= "<div class='log-error'>Error: No CSV file selected.</div>";
            }
        }
    } else {
        $contents = "<div style='color:red; font-weight:bold;'>Access Denied: User ($wpUserLogin) is not allowed to use this feature.</div>";            
    }
} else {
    $contents = "<div style='text-align:center; padding:40px;'>You must <a href='" . wp_login_url(get_permalink()) . "'>log in</a> to use this feature.</div>";    
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Load Teams</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">
    <h2>Load Teams Results</h2> 
    
    <?php if ($showForm) { ?>
        <form method="post" enctype="multipart/form-data">
            
            <div class="upload-box">
                <label for="csv_file" class="file-label">
                    Choose Team CSV
                </label>
                <input type="file" name="csv_file" id="csv_file" accept=".csv" onchange="updateFileName(this)">
                <div id="fileName" class="file-name-display" style="display:none;"></div>
                <p style="margin-top:10px; color:#888; font-size:0.9rem;">
                    Format: Division, Team Name, Manager, Phone, Assistant, Phone
                </p>
            </div>

            <div style="text-align:center;">
                <input type="submit" class="ness-btn" value="Process Teams">
            </div>
        </form>
    <?php } ?>

    <!-- Results Log -->
    <?php if (!empty($contents) && $showForm) { ?>
        <div class="log-container">
            <?php echo $contents; ?>
        </div>
    <?php } elseif (!$showForm) { ?>
        <!-- Error Message View -->
        <?php echo $contents; ?>
    <?php } ?>

</div>

<?php get_footer(); ?>
</body>
</html>