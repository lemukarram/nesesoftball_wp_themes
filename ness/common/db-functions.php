<?php

// In case we want to change this, define a reusable constant
define("DRAFT", "(draft)");

/**
 * Retrieve the players registration records
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param integer $player the id of the player.
 * @return mixed Database query results
 * 
 * from functions.php
 */
function getPlayerRegistrations($player, $season = '') {
    global $wpdb;
    $where = $wpdb->prepare('WHERE player_id = %d', $player);
    if ($season != '') {
        $where .= $wpdb->prepare(' AND season = %s', $season);
    }
    $results = $wpdb->get_results("SELECT * FROM ness_registrations $where ORDER BY id DESC");
    return $results;
}

/**
 * Get a team's name.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param int $teamId of the team.
 * @return string the team name.
 * 
 * from functions.php
 */
function getTeamName($teamId) {
	global $wpdb;
	$where = $wpdb->prepare('WHERE team_id = %s', $teamId);
	$name = $wpdb->get_var( "SELECT name FROM ness_teams $where" );
	return isset($name)? $name : DRAFT;
}

/*
 * Group all related team_ids under the matching team name.
 * These ids will be used in an IN clause to find all players for a team.
 */
function consolidateTeamIds($results) {
    $teams = array();  // key = team name, value = team id(s)
    $prevTeamName = "none";
    foreach ($results as $result) {
        $teamName = $result->name;
        $teamId = $result->team_id;
        if ($teamName === $prevTeamName) {
            $teamIds .= ", $teamId";
        } else {
            $teamIds = $teamId;
        }
        $prevTeamName = $teamName;
        $teams[$teamName] = $teamIds;
    }
    return $teams;
}

/*
 * Besides the teams for the current season, we also add "All" and "(draft)"
 * as options. 
 * 
 * Found several cases where a particular season has different 'team_id's
 * for the same team name. For example: 2017S, Athletics - most players
 * have a team id = 1002.  But one player has a team id = 154.  Like maybe
 * when new team ids were created, one guy didn't get updated.  This causes
 * some problems for the legacy software too.
 * 
 * Even though I'll try and fix it, I have to compensate for this legacy anomlay.
 */
function createExtendedTeamOptions($season, $chosenTeam) {
    $options = "";    
    global $wpdb;

    $query = "select distinct t.team_id, t.name 
              from ness_registrations r, ness_teams t 
              where r.season = '$season'
              and t.team_id = r.team_id
              order by t.name, t.team_id;";
    $results = $wpdb->get_results($query);

    $teams = consolidateTeamIds($results);
    $teams[DRAFT] = "0";
    
//  var_dump($season);
//  var_dump($chosenTeam);
//  var_dump($teams);

    // build one option for each team
    $options .= "<option>All</option>" . PHP_EOL;
    foreach ($teams as $name => $ids) {
        $selectedClause = NULL;
        if (isset($chosenTeam) && $chosenTeam === $ids) {
            $selectedClause = "selected=\"selected\"";
        }
        $options .= "<option value=\"$ids\" $selectedClause>$name</option>" . PHP_EOL;
    }
    return $options;
}

function createTeamOptions($season, $chosenTeamId = NULL) {
    global $wpdb;

    $query = "select team_id, name 
              from ness_teams 
              where season = '$season'
              and name != '(pool)'
              and name != 'TBD'
              order by name;";
    $results = $wpdb->get_results($query);

    $teams = array();
    foreach ($results as $result) {
        $teams[$result->name] = $result->team_id;
    }

//  echo("teams = " . var_export($teams, true) . PHP_EOL);

    // build an option for each team
    $options = NULL;
    foreach ($teams as $name => $id) {      
        $selectedClause = NULL;
        if ($chosenTeamId != NULL && $id === $chosenTeamId) {
            $selectedClause = "selected=\"selected\"";
        }
        $options .= "<option value=\"$id\" $selectedClause>$name</option>" . PHP_EOL;
    }
    return $options;
}

/*
 * Feature: major ASC and minor DESC sorts on a single column
 */

function createSeasonOptions($chosenSeason = NULL) {
    $options = "";
    global $wpdb;

    $query = "select distinct season 
              from ness_registrations
              order by substring(season, 1, 4) desc, substring(season, 5, 1) asc";
    $results = $wpdb->get_results($query);

    foreach ($results as $result) {
        $season = $result->season;
        $selectedClause = NULL;
        if (!empty($chosenSeason) && $chosenSeason === $season) {
            $selectedClause = "selected=\"selected\"";
        }
        $options .= "<option value=\"$season\" $selectedClause>$season</option>" . PHP_EOL;
    }
    return $options;
}

/**
 * Get the current playing season
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @return string the name of the current season
 * 
 */
function getSeasonInProgress() {
	global $wpdb;
        $query = "select season "
                . "from ness_games "
                . "where date_time = (select max(date_time) "
                .                    "from ness_games "
                .                    "where season != '') "
                . "limit 1";
	return $wpdb->get_var($query);
}

function getPlayerName($playerId) {
    global $wpdb;
    $query = "SELECT CONCAT(name_first, ' ', name_last) "
           . "FROM ness_players "
           . "WHERE player_id = $playerId;";
    $result = $wpdb->get_var($query);
    return $result;
}

function isRegistered($season, $playerId) {
    global $wpdb;
    $query = "SELECT COUNT(*) "
            . "FROM ness_registrations "
            . "WHERE season = '$season' AND player_id = $playerId";
    $count = $wpdb->get_var($query);
    return $count;
}
