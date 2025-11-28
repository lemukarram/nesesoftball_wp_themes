<?php
/**
 * Modernized Schedule Loader
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Styled File Upload Area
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

// --- 3. Constants & Globals ---
define("DATE_FORMAT", "n/j/Y");
define("TIME_FORMAT", "h:i A");

// CSV Column Mappings
define("DATE_COLUMN", 7);
define("TIME_COLUMN", 8);
define("VISITOR_COLUMN", 1);
define("HOME_COLUMN", 0);
define("LOCATION_COLUMN", 3);
define("VISITOR_SCORE_COLUMN", 11);
define("HOME_SCORE_COLUMN", 12);

// Array Keys
define("DATE", 'DATE');
define("TIME", 'TIME');
define("VISITOR", 'VISITOR');
define("HOME", 'HOME');
define("LOCATION", 'LOCATION');
define("VISITOR_SCORE", 'VISITOR_SCORE');
define("HOME_SCORE", 'HOME_SCORE');

$season = computeRegistrationSeason();
$loadScores = FALSE;
$teamIds = NULL;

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
        max-width: 800px; /* Limit width for readability */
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
    .log-info { color: #64b5f6; }
    
    /* Checkbox Group */
    .checkbox-group {
        margin: 15px 0;
        display: flex;
        gap: 20px;
    }
    .checkbox-group label {
        display: flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
    }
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

function createTeamMap($season) {
    global $wpdb;
    $teamIds = array();
    $query = "select team_id,name from ness_teams where season='$season'";
    $results = $wpdb->get_results("$query");
    foreach($results as $result) {
        $teamIds[$result->name] = $result->team_id;        
    }
    $teamIds["Bye"] = 0;
    return $teamIds;
}

function isValidDate($date, $format = DATE_FORMAT) {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) == $date;
}

function createPhpDate($date, $format) {
    $phpDate = date_create_from_format($format, $date);   
    if ($date == FALSE) {
        // Return false instead of dying to allow graceful logging
        return false; 
    }
    return $phpDate;
}

function convertToMySqlFormat($date, $format) {
    return date_format($date, $format);
}

function createMySQLDate($date, $time) {
    if (strtoupper($time) === "BYE") {
        $phpDate = createPhpDate($date, DATE_FORMAT);
        if(!$phpDate) return null;
        $formattedDate = convertToMySqlFormat($phpDate, "Y-m-d");
    } else {
        $phpDate = createPhpDate($date . " " . $time, DATE_FORMAT. " " . TIME_FORMAT);
        if(!$phpDate) return null;
        $formattedDate = convertToMySqlFormat($phpDate, "Y-m-d H:i:s");
    }
    return $formattedDate;
}

function isValidTeamName($teamName) {
    global $teamIds;
    $teamNames = array_keys($teamIds);
    return in_array($teamName, $teamNames);
}

function createGame($game) {
    global $season;
    global $teamIds;
    global $wpdb;
    global $loadScores;
    
    // Extract fields
    $dateTime = createMySQLDate($game[DATE], $game[TIME]);
    if (!$dateTime) return "<span class='log-error'>Error: Invalid Date/Time format.</span>";
    
    $fieldNumber = trim($game[LOCATION], "Field ");
    $visitorName = $game[VISITOR];
    $homeName = $game[HOME];
    
    $visitorScore = null;
    $homeScore = null;

    if ($loadScores) {
        $visitorScore = $game[VISITOR_SCORE];
        $homeScore = $game[HOME_SCORE];
    }

    // Validate Teams
    if (isValidTeamName($homeName)) {
        $homeId = $teamIds[$homeName];    
    } else {
        return "<span class='log-error'>Error: '$homeName' is not a valid team.</span>";
    }
    if (isValidTeamName($visitorName)) {
        $visitorId = $teamIds[$visitorName];
    } else {
        return "<span class='log-error'>Error: '$visitorName' is not a valid team.</span>";
    }

    // Check Duplicate
    $check = $wpdb->get_results("SELECT * FROM ness_games 
                        WHERE season = '$season'
                        AND date_time = '$dateTime'
                        AND home_id = $homeId
                        AND visitor_id = $visitorId;");
                        
     if ($wpdb->num_rows > 0) {
        return "<span class='log-info'>Skipped: Game already exists.</span>";     
     } 
     
     // Insert
     $data = array(
        'season' => $season, 
        'date_time' => $dateTime,
        'home_id' => $homeId,
        'visitor_id' => $visitorId,
        'field_num' => $fieldNumber,
        'location' => 'La Vista'
     );
     $format = array('%s','%s','%d','%d','%s','%s');

     if ($loadScores) {
        $data['visitor_score'] = $visitorScore;
        $data['home_score'] = $homeScore;
        $format[] = '%d';
        $format[] = '%d';
     }

     $wpdb->insert("ness_games", $data, $format);
     
     if($wpdb->last_error !== '') {
        return "<span class='log-error'>DB Error: " . $wpdb->last_error . "</span>";
     }
     
     return "<span class='log-success'>Success: Game ID " . $wpdb->insert_id . " created.</span>";        
}

function buildGame($csvRow) {
    global $loadScores;
    $game = array();
    $column = explode(",", $csvRow);
    
    // Safety check for empty rows
    if(count($column) < LOCATION_COLUMN) return null;

    $game[DATE] = $column[DATE_COLUMN];
    $game[TIME] = $column[TIME_COLUMN];
    $game[VISITOR] = $column[VISITOR_COLUMN];
    $game[HOME] = $column[HOME_COLUMN];
    
    if ($loadScores && isset($column[VISITOR_SCORE_COLUMN])) {
        $game[VISITOR_SCORE] = $column[VISITOR_SCORE_COLUMN];
        $game[HOME_SCORE] = $column[HOME_SCORE_COLUMN];
    }
    $game[LOCATION] = $column[LOCATION_COLUMN];
    return $game;
}

function processRow($csvRow) {
    $column = explode(",", $csvRow);
    if (!isset($column[DATE_COLUMN])) return "";
    
    $date = $column[DATE_COLUMN]; 
    $result = "";
    
    if (isValidDate($date)) {
        $game = buildGame($csvRow);  
        if($game) {
            $visitor = $game[VISITOR];
            if ($visitor != "No games") {
                $result .= "<div class='log-entry'>Processing: $visitor vs " . $game[HOME] . " on $date... " . createGame($game) . "</div>";
            } else {
                $result .= "<div class='log-entry log-info'>Skipping empty game slot.</div>";        
            }
        }
    } else {
        // Don't log every header/empty line to keep log clean, unless verbose needed
        // $result .= "<div class='log-entry'>Skipping non-game line.</div>";
    }
    return $result;
}

// --- Page Logic ---

$allowedUsers = array('cantoyac', 'markopfer', 'd.sanderson');
$contents = "";
$showForm = false;

if (is_user_logged_in()) {
    $wpUser = wp_get_current_user();
    $wpUserLogin = $wpUser->user_login;
    
    // Check permission (Legacy Array Logic)
    if (in_array($wpUserLogin, $allowedUsers)) {
        $showForm = true;
        
        // Handle Form Submit
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            if (!empty($_POST['tournament'])) {
                $season = getSeasonInProgress(); // Logic from original
            }
            
            if (!empty($_POST['load_scores'])) {
                $loadScores = TRUE;
            }        
            
            $teamIds = createTeamMap($season);

            // Handle File
            if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] == 0) {
                $fileNameFacts = $_FILES['csv_file'];
                $actualName = $fileNameFacts['name'];
                $assignedName = $fileNameFacts['tmp_name'];
                
                $contents .= "<h4 style='color:#fff; border-bottom:1px solid #555; padding-bottom:10px;'>Log for: $actualName</h4>";
                
                $csvFile = fopen($assignedName, 'r');
                if ($csvFile) {
                    while (!feof($csvFile)) {
                        $csvRow = fgets($csvFile);
                        if(trim($csvRow) != "") {
                            $contents .= processRow($csvRow);
                        }
                    }
                    fclose($csvFile);
                } else {
                    $contents .= "<div class='log-error'>Error: Can't open the tmp file.</div>";
                }
            } else {
                $contents .= "<div class='log-error'>Error: No CSV file uploaded.</div>";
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
<title>Load Schedule</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">
    <h2>Load Schedule Results</h2> 
    
    <?php if ($showForm) { ?>
        <form method="post" enctype="multipart/form-data">
            
            <div class="upload-box">
                <label for="csv_file" class="file-label">
                    Choose CSV File
                </label>
                <input type="file" name="csv_file" id="csv_file" accept=".csv" onchange="updateFileName(this)">
                <div id="fileName" class="file-name-display" style="display:none;"></div>
                <p style="margin-top:10px; color:#888; font-size:0.9rem;">Accepted format: CSV</p>
            </div>

            <div class="checkbox-group">
                <label>
                    <input type="checkbox" name="tournament" value="1">
                    Is Tournament?
                </label>
                <label>
                    <input type="checkbox" name="load_scores" value="1">
                    Load Scores?
                </label>
            </div>

            <div style="text-align:center;">
                <input type="submit" class="ness-btn" value="Process Schedule">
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