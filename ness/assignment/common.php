<?php

function getTeamId($season, $teamName) {
    global $wpdb;
    $query = "
        SELECT team_id
        FROM ness_teams
        WHERE season = '$season'
        AND name = '$teamName'
        ";
    $teamId = $wpdb->get_var("$query");
    if ($wpdb->last_error) {
        echo $query . PHP_EOL;
        echo 'getTeam SQL error: ' . $wpdb->last_error . PHP_EOL;
    }
    return $teamId;    
}

