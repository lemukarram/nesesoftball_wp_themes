<?php

function updateDraftPosition($dbc, $season, $playerId, $draftRound, $overallPick) {
    $sql = "UPDATE ness_registrations "
            . "SET draft_round = $draftRound, overall_pick = $overallPick "
            . "WHERE season = '$season' and player_id = $playerId;";
    print "$sql <br>";
    if (!mysqli_query($dbc, $sql)) {
        echo("UPDATE ERROR: " . mysqli_error($dbc));
        return false;
    } else {
        return true;
    }
}

function initalizeColumn($draftRound, $oppositeDirection, $numberOfTeams) {
    if (isOdd($draftRound)) {
        if ($oppositeDirection) {
            return $numberOfTeams;
        } else {
            return 1;            
        }
    } else {
        if ($oppositeDirection) {
            return 1;            
        } else {
            return $numberOfTeams;
        }         
    }
}

function incrementColumn($draftRound, $oppositeDirection, $column) {
    if (isOdd($draftRound)) {
        if ($oppositeDirection) {
            $column--;
        } else {
            $column++;
        }
    } else {
        if ($oppositeDirection) {
            $column++;
        } else {
            $column--;
        }
    }
    return $column;
}

/**
 * Author:  cantoyac
 * Created: Aug 12, 2018
 */

// TODO: Change assign-draft-players to have an select button for round (1-12)

// Use this to see something more than "500 - Internal Server Error"
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once('../../common/generic-functions.php');
require_once('../../common/load-functions.php');

$dbc = createDatabaseConnection();
mysqli_set_charset($dbc, 'utf8');
date_default_timezone_set("America/Chicago");

$season = computeRegistrationSeason();

/*
 * TODO: Write some extra code to figure out how many teams
 *  so we can remove this hard-coding.
 */
$numberOfTeams = 15; 

$overallPick = 1;
$fileName = extractFileName();
if ($fileName == NULL) {
    echo "Usage: load-draft-results?fileName=(CSV filename that has draft results) <br>";
    exit;
}

$oppositeDirection = FALSE;
$rows = readCSV($fileName);
foreach ($rows as $row) {    
//  var_dump($row);

    $draftRound = $row[0];
    if ($draftRound > 5) {
        $oppositeDirection = TRUE;
    }
    $column = initalizeColumn($draftRound, $oppositeDirection, $numberOfTeams);

    // check end of data for even row numbers && odd row numbers
    while ($column > 0 && strlen($row[$column]) > 0) {
        $playerName = trim($row[$column]);
        // Mostly just last names; but sometimes partial first name
        if (strpos($playerName, " ") > 0) {
            // Replace multiple spaces between names with single space
            $playerName = preg_replace('!\s+!', ' ', $playerName);
            // Break the names apart
            $names = explode(" ", $playerName);
            $firstName = $names[0];
            $lastName = $names[1];
        } else {
            $lastName = $playerName;
            $firstName = NULL;
        }
        $pid = findPlayerId($dbc, $lastName, $firstName);
        if (!empty($pid)) {
            echo("[$draftRound, $column, $overallPick] $lastName, $firstName ($pid) <br>");
            $updateSucceeded = updateDraftPosition($dbc, $season, $pid, $draftRound, $overallPick);
            if (!$updateSucceeded) {
                echo("ERROR: Update failed for '$playerName'<br>");                
            }      
        } else {
            if ($playerName == "Bye") {
                echo("Bye<br>");
                $overallPick--;
            } else {
                echo("ERROR: No player id found for '$playerName'<br>");
            }
        }
        $column = incrementColumn($draftRound, $oppositeDirection, $column);
        $overallPick++;
    }
}

?>