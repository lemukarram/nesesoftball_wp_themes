<?php

define("NOT_A_BYE", "(visitor_id != 0 AND home_id != 0)");
define("NOT_ALREADY_CANCELED", "is_cancelled != true");
define("NO_SCORE_RECORDED", "(IFNULL(visitor_score,0) = 0 AND IFNULL(home_score,0) = 0)");

function prepareInClauseFormat($count) {
    $placeHolders = array_fill(0, $count, '%d');
    return implode(", ", $placeHolders);
}

function parseSeason($season) {
    $display = "ERROR";
    if ($season && strlen($season) == 5 && intval(substr($season, 0, 4)) > 2000) {
        $s_f = substr($season, 4, 1);
        $display = substr($season, 0, 4);
        if ($s_f == 'S')
            $display .= " Summer";
        elseif ($s_f == 'F')
            $display .= " Fall";
        else
            $display = "ERROR";
    }
    return $display;
}

function delimitGameTimes($gameTimes) {
    $gameTimeString = NULL;
    $initialLoop = TRUE;
    foreach($gameTimes as $gameTime) {
        if ($initialLoop) {
            $initialLoop = FALSE;            
        } else {
            $gameTimeString .= ", ";
        }
        $gameTimeString .= "'$gameTime'";    
    }
    return $gameTimeString;
}

function determineTeamName($teamId) {
    if (empty($teamId)) {
        return "BYE";
    } else {
        return getTeamName($teamId);
    }    
}
