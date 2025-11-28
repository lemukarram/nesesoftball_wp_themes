<?php

define("ADMINISTRATOR", 'administrator');
define("SUPER_USER", 'editor');
define("BOARD", 'author');
define("COACH", 'contributor');

function extractFormField($fieldName)
{
    $value = NULL;
    if (!empty($_REQUEST[$fieldName])) {
        $value = $_REQUEST[$fieldName];
    }
    return $value;
}

function passHiddenFields()
{
    $league = extractFormField('league');
    if (isset($league)) {
        echo '<input type="hidden" name="league" value="' . $league . '">' . PHP_EOL;
    }
    $season = extractFormField('season');
    if (isset($season)) {
        echo '                <input type="hidden" name="season" value="' . $season . '">' . PHP_EOL;
    }
    $completeRedraft = extractFormField('complete_redraft');
    if (isset($completeRedraft)) {
        echo '                <input type="hidden" name="complete_redraft" value="' . $completeRedraft . '">' . PHP_EOL;
    }
    $poolPlayer = extractFormField('pool_player');
    if (isset($poolPlayer)) {
        echo '                <input type="hidden" name="pool_player" value="' . $poolPlayer . '">' . PHP_EOL;
    }
}

/*
 * Function: computerCurrentSeason
 * Purpose: A way of figuring out what season we're in without being told.
 */
function computeRegistrationSeason($today = NULL)
{
    if (empty($today)) {
        $today = date('Y-m-d');
    }
    $year = date('Y');
    $dividerDate = $year . "-06-01";
    //  echo("today = $today, divider date = $dividerDate <br>");

    $todayTime = strtotime($today);
    $dividerTime = strtotime($dividerDate);

    $season = $year;
    if ($todayTime < $dividerTime) {
        $season .= "S";
    } else {
        $season .= "F";
    }

    // In 2020, due to Chinese flu (covid-19), we only had one season
    if ($season == "2020F") {
        $season = "2020S";
    }

    //  echo "currentSeason = $season <br>";
    return $season;
}

function checkPrivs($allowedRoles)
{
    $user = wp_get_current_user();
    if (array_intersect($allowedRoles, $user->roles)) {
        return true;
    } else {
        return false;
    }
}

// TODO: Rename this to userIsManangerOrHigher
function userIsCoachOrHigher()
{
    return checkPrivs(array(ADMINISTRATOR, SUPER_USER, BOARD, COACH));
}

function userIsBoardOrHigher()
{
    return checkPrivs(array(ADMINISTRATOR, SUPER_USER, BOARD));
}

// TODO: Rename this to userIsSuperUserOrHigher
function userIsEditorOrHigher()
{
    return checkPrivs(array(ADMINISTRATOR, SUPER_USER));
}

function specifyLogFile($season, $fileName)
{
    $logFile = WP_CONTENT_DIR . "/logs/" . $season . "_" . $fileName;
    touch($logFile); // In case the file doesn't exist yet
    date_default_timezone_set("America/Chicago");
    return $logFile;
}

/* 
 * Expecting a full name like: "John Smith"
 */
function imageName($fullName)
{
    // make everything lower case
    $pieces = explode(" ", strtolower($fullName));

    // swap first and last name positions
    $temp = $pieces[0];
    $pieces[0] = $pieces[1];
    $pieces[1] = $temp;

    // <last>_<first>.jpg (smith_john.jpg)
    $fileName = implode("_", $pieces) . ".jpg";
    $imageName = "/images/players/$fileName";
    return $imageName;
}

function getPlayerThumbnail($fullName) {
    // 1. Reconstruct name logic (matches legacy imageName function)
    $pieces = explode(" ", strtolower($fullName));
    if (count($pieces) >= 2) {
        $temp = $pieces[0];
        $pieces[0] = $pieces[1];
        $pieces[1] = $temp;
    }
    // E.g., smith_john.jpg
    $baseName = implode("_", $pieces) . ".jpg";
    
    // 2. Define Paths
    // Adjust this if your images folder location changes
    $relPath = "/images/players/";
    $absPath = $_SERVER['DOCUMENT_ROOT'] . $relPath;
    
    $originalFile = $absPath . $baseName;
    
    // Define the thumbnail name: smith_john_100x100.jpg
    $thumbName = str_replace('.jpg', '_100x100.jpg', $baseName);
    $thumbFile = $absPath . $thumbName;
    $thumbUrl  = $relPath . $thumbName;

    // 3. CACHE HIT: If thumb exists, return it immediately
    if (file_exists($thumbFile)) {
        return $thumbUrl;
    }

    // 4. CACHE MISS: Create thumb if original exists
    if (file_exists($originalFile)) {
        // Use WordPress's built-in Image Editor class
        $editor = wp_get_image_editor($originalFile);
        if (!is_wp_error($editor)) {
            // Resize and crop to exact 100x100 center
            $editor->resize(100, 100, true); 
            $editor->save($thumbFile);
            return $thumbUrl;
        }
    }

    // 5. FALLBACK: If original missing or error, return legacy full path
    return $relPath . $baseName;
}

// from: https://stackoverflow.com/questions/7959247/test-if-number-is-odd-or-even
function isOdd($number)
{
    return ($number % 2) != 0;
}

function formatPhone($phone)
{
    $onlyNumbers = preg_replace("/[^0-9]/", "", $phone);
    $formatted = preg_replace("/([0-9]{3})([0-9]{3})([0-9]{4})/", "($1) $2-$3", $onlyNumbers);
    return $formatted;
}

function unformatPhone($phone)
{
    return preg_replace("/[^0-9]/", "", $phone);
}

/*
 * 10 Oct 2020: C Cantoya
 * 
 * Discovered that PHP default time zone is set to UTC (even
 * through it is set to 'America/Chicago' in php.ini.
 * 
 * So every time I need to get a system date, I set the
 * timezone to insure it is Central time.
 * 
 * For ease of comparision, I'm returning the date in the 
 * standard MySQL date format
 * 
 */
function getLocalTime()
{
    date_default_timezone_set('America/Chicago');
    return date('Y-m-d H:i:s', time());
}

function computeGamesPerSeason($season)
{
    if (substr($season, 4) === 'S') {
        $numberOfGames = 12;
    } else {
        $numberOfGames = 8;
    }
    return $numberOfGames;
}

function numberOfGamesOptions($season, $preferredNumber = NULL)
{
    $numberOfGames = computeGamesPerSeason($season);
    $options = NULL;
    for ($i = 0; $i <= $numberOfGames; $i++) {
        $selectedClause = NULL;
        if (!empty($preferredNumber) && $preferredNumber == $i) {
            $selectedClause = "selected=\"selected\"";
        }
        $options .= "<option value='" . $i . "' $selectedClause>" . $i . "</option>" . PHP_EOL;
    }
    return $options;
}
