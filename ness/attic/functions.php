<?php

/**
 * @name NESS Seasons API
 *
 * The seasons API provides functionality to getting getting and setting season information for games and teams.
 * @author Paul Williams
 */

/**
 * Player name.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param string $player_id the players ID
 * @return string "last, first"
 */
function get_player_name($player_id) {
    global $wpdb;
    $where = "WHERE player_id=$player_id";
    $result = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}players $where");
    if ($result[0])
        return $result[0]->name_last . ', ' . $result[0]->name_first;
    else
        return null;
}

/**
 * Player email address.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param string $player_id the players ID
 * @return string email address
 */
function get_player_email($player_id) {
    global $wpdb;
    $where = "WHERE player_id=$player_id";
    $result = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}players $where");
    if ($result[0])
        return $result[0]->email;
    else
        return null;
}

function get_umpire_id($name_last, $name_first) {
    global $wpdb;
    $where = "WHERE name_last='$name_last' AND name_first='$name_first'";
    $result = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}umpires $where");
    if ($result[0])
        return $result[0]->id;
    else
        return null;
}

function get_umpire_id_from_number($number, $season) {
    global $wpdb;
    $where = " WHERE number_pref='$number' AND season='$season' ";
    $result = $wpdb->get_results("SELECT ump_id, season 
		FROM {$wpdb->prefix}registrations $where");

    if ($result[0])
        return $result[0]->ump_id;

    return null;
}

function get_umpire_num($umpid) {
    global $wpdb;
    $where = "WHERE ump_id='$umpid'";
    $result = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}registrations $where");
    if ($result[0])
        return $result[0]->number_pref;
    else
        return null;
}

function get_umpire_name($number, $season) {
    global $wpdb;
    $where = " WHERE r.number_pref='$number' AND r.season='$season' ";
    $result = $wpdb->get_results("SELECT r.number_pref, r.season, u.name_last, u.name_first 
		FROM {$wpdb->prefix}registrations r JOIN {$wpdb->prefix}umpires u on u.id=r.ump_id $where");

    if ($result[0])
        return $result[0]->name_first . " " . $result[0]->name_last;

    return null;
}

function get_umpire_name_from_id($id) {
    global $wpdb;
    $where = " WHERE id='$id' ";
    $result = $wpdb->get_results("SELECT name_last, name_first 
		FROM {$wpdb->prefix}umpires $where");

    if ($result[0])
        return $result[0]->name_first . " " . $result[0]->name_last;

    return null;
}

function get_umpire_ratings($game) {
    global $wpdb;
    $where = " WHERE ur.game_id='$game'";
    $results = $wpdb->get_results("SELECT *	FROM {$wpdb->prefix}ump_ratings ur JOIN {$wpdb->prefix}games g on ur.game_id=g.game_id
				$where ");
    return $results;
}

/**
 * Number of players in the db.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @return int Number of players in the db.
 */
function count_players() {
    global $wpdb;
    $count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}players ");
    return $count;
}

/**
 * Number of teams for a season.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param string $season the season (e.g., "2011S").
 * @return int Number of teams for the season.
 */
function count_teams($season) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE season = %s', $season);
    $count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}teams $where");
    return $count;
}

/**
 * Retrieve teams for a season.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param string $season the season (e.g., "2011S").
 * @return mixed Database query results
 */
function get_teams($season) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE season = %s', $season);
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}teams $where");
    return $results;
}

function get_teams_fmsl($season) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE season = %s', $season);
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}fmsl_teams $where");
    return $results;
}

/**
 * Retrieve team data.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param string $team_id the team id.
 * @return mixed Database query results
 */
function get_team($team_id) {
    global $wpdb;
    $where = "WHERE team_id = $team_id";
    $row = $wpdb->get_row("SELECT * FROM {$wpdb->prefix}teams $where", ARRAY_A);
    return $row;
}

function get_team_fmsl($team_id) {
    global $wpdb;
    $where = "WHERE team_id = $team_id";
    $row = $wpdb->get_row("SELECT * FROM {$wpdb->prefix}fmsl_teams $where", ARRAY_A);
    return $row;
}

/**
 * Get a team's name.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param int $id of the team.
 * @return string the team name.
 */
function get_team_name_fmsl($id) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE team_id = %s', $id);
    $name = $wpdb->get_var("SELECT name FROM {$wpdb->prefix}fmsl_teams $where");
    return isset($name) ? $name : "No Team";
}

/**
 * Get a team's name.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param int $id of the team.
 * @return string the team name.
 */
function get_team_name($id) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE team_id = %s', $id);
    $name = $wpdb->get_var("SELECT name FROM {$wpdb->prefix}teams $where");
    return isset($name) ? $name : "No Team";
}

/**
 * Get an array of teams that have byes.  Finds teams in the given season taht are not in the array of scheduled teams.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param string $season 
 * @param string $sched_teams array of team ids that are scheduled to play
 * @return array of team names
 */
function get_bye_teams($season, $sched_teams) {
    $teams = get_teams($season);
    $byes = array();
    foreach ($teams as $k => $i) {
        $team = $i->team_id;
        if (!in_array($team, $sched_teams))
            array_push($byes, $i->name);
    }
    return $byes;
}

/**
 * Get a team's id.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param int $name of the team.
 * @return string the team name.
 */
function get_team_id($name, $season) {
    global $wpdb;
    $where = "WHERE name = '$name' AND season = '$season'";
    $id = $wpdb->get_var("SELECT team_id FROM {$wpdb->prefix}teams $where");
    return isset($id) ? $id : 0;
}

/**
 * Get a team's latest seasonal id.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param int $name of the team.
 * @return string the team name.
 */
function get_latest_team_id($name) {
    global $wpdb;
    $where = "WHERE name = '$name'";
    $id = $wpdb->get_var("SELECT team_id FROM {$wpdb->prefix}teams $where ORDER BY team_id DESC");
    return isset($id) ? $id : 0;
}

/**
 * Get a team manager's last name.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param int $id of the team.
 * @return string the team manager's last name.
 */
function get_team_mgr_lname($id) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE team_id = %s', $id);
    $lname = $wpdb->get_var("SELECT name_last FROM {$wpdb->prefix}teams t JOIN {$wpdb->prefix}players p on t.manager_id=p.player_id $where");
    return $lname;
}

/**
 * Get a team's season.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param int $id of the team.
 * @return string the season (e.g., "2011S").
 */
function get_team_season($id) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE team_id = %s', $id);
    $season = $wpdb->get_var("SELECT season FROM {$wpdb->prefix}teams $where");
    return $season;
}

/**
 * Get a team's division.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param int $id of the team.
 * @return string the team division.
 */

if (!function_exists('get_division')) {
    function get_division($id) {
        global $wpdb;
        $where = $wpdb->prepare('WHERE team_id = %s', $id);
        $div = $wpdb->get_var("SELECT division FROM {$wpdb->prefix}teams $where");
        return $div;
    }
}
/**
 * Number of registrations for a season.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param string $season the season (e.g., "2011S").
 * @return int Number of registrations for the season.
 */
function count_registrations($season) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE season = %s', $season);
    $count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}registrations $where");
    return $count;
}

/**
 * Retrieve registrations for a season.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param string $season the season (e.g., "2011S").
 * @return mixed Database query results
 */
function get_registrations($season) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE season = %s', $season);
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}registrations $where");
    return $results;
}

/**
 * Retrieve registered player data for a season.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param string $season the season (e.g., "2011S").
 * @return mixed Database query results
 */
function get_registered_players($season) {
    global $wpdb;
    $where_regs = $wpdb->prepare('WHERE season = %s', $season);
    $in = "(SELECT player_id FROM {$wpdb->prefix}registrations $where_regs)";
    $where = "WHERE player_id IN $in";
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}players $where");
    return $results;
}

/**
 * Retrieve registered players' email addresses.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param string $season the season (e.g., "2011S").
 * @return mixed Database query results
 */
function get_registered_emails($season) {
    global $wpdb;
    $where_regs = $wpdb->prepare('WHERE season = %s', $season);
    $in = "(SELECT player_id FROM {$wpdb->prefix}registrations $where_regs)";
    $where = "WHERE email!='' AND player_id IN $in";
    $emails = $wpdb->get_col("SELECT email FROM {$wpdb->prefix}players $where");
    return $emails;
}

/**
 * Retrieve site subscribers' email addresses.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @return mixed Database query results
 */
function get_user_emails() {
    global $wpdb, $blog_id;

    $id = (int) $blog_id;
    $blog_prefix = $wpdb->get_blog_prefix($id);
    $emails = $wpdb->get_col("SELECT user_email FROM $wpdb->users, $wpdb->usermeta WHERE {$wpdb->users}.ID = {$wpdb->usermeta}.user_id AND meta_key = '{$blog_prefix}capabilities' ORDER BY {$wpdb->usermeta}.user_id");
    return $emails;
}

function get_ump_rating($gameid, $name) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE game_id = %s AND rater_name = %s', $gameid, $name);
    $entry = $wpdb->get_row("SELECT * FROM {$wpdb->prefix}ump_ratings $where ", ARRAY_A);
    return $entry;
}

function get_ump_list($season) {
    global $wpdb;
    $where = "WHERE r.season='$season' ";
    $results = $wpdb->get_results("SELECT r.number_pref, u.name_last, u.name_first 
		FROM {$wpdb->prefix}registrations r JOIN {$wpdb->prefix}umpires u on u.id=r.ump_id $where", ARRAY_A);
    return $results;
}

function get_ump_info_list($season) {
    global $wpdb;
    $where = "WHERE r.season='$season' ";
    $results = $wpdb->get_results("SELECT r.number_pref, u.name_last, u.name_first, 
		u.id, u.dob, u.city, u.state, u.phone_eve, u.exp_asa, u.exp_nss, u.exp_nhcs, u.exp_usssa 
		FROM {$wpdb->prefix}registrations r JOIN {$wpdb->prefix}umpires u on u.id=r.ump_id $where", ARRAY_A);
    return $results;
}

/**
 * Retrieve all game data for a season.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param string $season the season (e.g., "2011S").
 * @return mixed Database query results
 */
function get_games($season) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE season = %s', $season);
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}games $where ORDER BY date_time,field_num");
    return $results;
}

/**
 * Retrieve all game data for a season.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param string $season the season (e.g., "2011S").
 * @return mixed Database query results
 */
function get_past_games($season) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE season = %s', $season);
    $where = "WHERE season = '$season' AND date_time < curdate()";
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}games $where ORDER BY date_time,field_num");
    return $results;
}

/**
 * Retrieve the team that the player last played with in any season
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param integer $player the id of the player.
 * @return integer Team id last registered
 */
function get_last_team($player, $season = '') {
    global $wpdb;
    $regs = get_player_registrations($player, $season);
    $team = 0;
    foreach ($regs as $k => $i) {
        if ($i->team_id && $i->team_id > $team)
            $team = $i->team_id;
    }
    return $team;
}

/**
 * Retrieve the team that the player last played with in a Summer season
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param integer $player the id of the player.
 * @return integer Team id last registered
 */
function get_last_summer_team($player) {
    global $wpdb;
    $regs = get_player_summer_registrations($player);
    $team = 0;
    foreach ($regs as $k => $i) {
        if ($i->team_id && $i->team_id > $team)
            $team = $i->team_id;
    }
    return $team;
}

/**
 * Retrieve the players summer registration records
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param integer $player the id of the player.
 * @return mixed Database query results
 */
function get_player_summer_registrations($player, $season) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE player_id = %s', $player);
    if ($season != '') {
        $where .= $wpdb->prepare(' AND season LIKE %s', '%S');
    }
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}registrations $where ORDER BY season DESC");
    return $results;
}

/**
 * Determine the previous season. If given season is a FALL 
 * season, then use same year and SUMMER.  Otherwise use 
 * previous year and FALL.
 *
 * @param string $season the given season.
 * @return string 
 */
function get_previous_season($season) {
    $year = substr($season, 0, 4);
    $prev = $year - 1;
    $s_f = substr($season, 4);

    return $s_f == "F" ? $year . "S" : $prev . "F";
}

function is_registered($player, $season) {
    $regs = get_player_registrations($player, $season);
    foreach ($regs as $k => $i) {
        if ($i->season == $season)
            return true;
    }
    return false;
}

/**
 * Retrieve the umpire registration records
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param integer $ump the id of the umpire.
 * @return mixed Database query results
 */
function get_ump_registrations($ump, $season = '') {
    global $wpdb;
    $where = $wpdb->prepare('WHERE ump_id = %s', $ump);
    if ($season != '') {
        $where .= $wpdb->prepare(' AND season = %s', $season);
    }
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}registrations $where ORDER BY season DESC");
    return $results;
}

function is_ump_registered($ump, $season) {
    $regs = get_ump_registrations($ump, $season);
    foreach ($regs as $k => $i) {
        if ($i->season == $season)
            return true;
    }
    return false;
}

/**
 * Retrieve the seasons for which registration records exist
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @return mixed Database query results
 */
function get_registered_seasons($order) {
    global $wpdb;
    $results = $wpdb->get_results("SELECT DISTINCT season FROM {$wpdb->prefix}registrations");
    foreach ($results as $k => $i) {
        $i->season = strpos($i->season, 'S') > 0 ? str_replace('S', '0', $i->season) : str_replace('F', '1', $i->season);
    }

    array_multisort($results, $order);
    foreach ($results as $k => $i) {
        $i->season = substr($i->season, -1) == '0' ? substr($i->season, 0, 4) . 'S' : substr($i->season, 0, 4) . 'F';
    }
    return $results;
}

function get_latest_season() {
    $seasons = get_registered_seasons(SORT_DESC);
    return $seasons[0]->season;
}

/**
 * Query database for a game with the specified game_id
 *
 * @since 0.3
 * @param string $game_id
 * @returns obj
 */
function get_game($game_id) {
    global $wpdb;
    $sql = "SELECT g.*, ht.name as home, vt.name as visitor
				FROM {$wpdb->prefix}games g 
				JOIN {$wpdb->prefix}teams ht ON ht.team_id=g.home_id 
				JOIN {$wpdb->prefix}teams vt ON vt.team_id=g.visitor_id
				WHERE (g.game_id = '{$game_id}')";
    $game = $wpdb->get_row($sql, ARRAY_A);
    return $game;
}

function year_only($dob) {
    if (strlen($dob) > 4)
        return substr($dob, 0, 4);
}

/**
 * Retrieve the umpire's info for the popup
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param integer $umpire the id of the player.
 * @param string $season the season.
 * @return mixed Database query results
 */
function get_umpire_popup_data($umpire, $season) {
    global $wpdb;

    if (isset($season) && $season != '') {
        $query = "SELECT * FROM {$wpdb->prefix}umpires u 
			JOIN {$wpdb->prefix}registrations r ON u.id=r.ump_id
			WHERE r.season='{$season}'
			ORDER BY r.ump_id";
    } else
        $query = "SELECT * FROM {$wpdb->prefix}umpires ORDER BY name_last, name_first";

    $foundump = false;
    $umpires = $wpdb->get_results($query, ARRAY_A);

    foreach ($umpires as $k => $row) {
        if ($row['ump_id'] == $umpire) {
            // save this player data
            $foundump = $row;
        }
    }

    $results = array();
    $results['umpire'] = $foundump;
    return $results;
}

/**
 * Display the Registration or Admin link.
 *
 * Display a link which allows the user to navigate to the registration page if
 * not logged in and registration is enabled.
 *
 * @uses apply_filters() Calls 'register' hook on register / admin link content.
 *
 */
function ness_register() {
    if (!is_user_logged_in()) {
        if (get_option('users_can_register'))
            $link = '<a href="' . site_url('wp-login.php?action=nssregister', 'login') . '">' . __(antispambot('Register')) . '</a>';
        else
            $link = '';
    }
    return apply_filters('register', $link);
}

/**
 * Display or retrieve the HTML dropdown list of seasons.
 *
 * The list of arguments is below:
 *     'order' (string) default is 'DESC' - What direction to order seasons.
 *     'tab_index' (int) - Tab index for select element.
 *     'name' (string) - The name attribute value for select element.
 *     'id' (string) - The ID attribute value for select element. Defaults to name if omitted.
 *     'class' (string) - The class attribute value for select element.
 *     'div_prefix' (string) - Optional. Prefix for a set of divs to be hidden/shown onchange to the dropdown
 *     		example: list_2010F, list_2011S, list_2011F ... div_prefix='list_'
 *
 * @param string|array $args Optional. Override default arguments.
 * @return string HTML content.
 */
function get_dropdown_seasons($args, $selected) {
    $defaults = array(
        'order' => SORT_DESC,
        'tab_index' => 0,
        'name' => 'seasons',
        'id' => '',
        'class' => 'postform',
        'hide_divs' => false
    );

    $r = wp_parse_args($args, $defaults);
    extract($r);

    $seasons = get_registered_seasons($order);
    $output = '';
    $name = esc_attr($name);
    $class = esc_attr($class);
    $id = $id ? esc_attr($id) : $name;

    $tab_index_attribute = '';
    if ((int) $tab_index > 0)
        $tab_index_attribute = " tabindex=\"$tab_index\"";

    $onchange_attribute = '';
    if ($hide_divs) {
        // toggle (hide or show) any divs whose id ends with the season identifier string, e.g. xxx2011S, xxx2010F
        $output = "<script language='javascript'> 
		function show(season) {var divs = document.getElementsByTagName('div');
		for (j = 0; j < divs.length; j++) {if (divs[j].id.match(season+'$'))divs[j].style.display=\"block\";}}
		function hide(season) {var divs = document.getElementsByTagName('div');
		for (j = 0; j < divs.length; j++) {if (divs[j].id.match(season+'$'))divs[j].style.display=\"none\";}}
		function showonly(select){var season = select.value;";
        foreach ($seasons as $k => $i) {
            $season = $i->season;
            $output .= "season == \"$season\"? show(\"$season\") : hide(\"$season\");\n ";
        }
        $output .= "}function showinit(){
		if (document.getElementById('$id')) showonly(document.getElementById('$id'));}\n";
        $output .= "var oldonload = null;
		function addLoadEvent(func){oldonload=window.onload;
          if(typeof window.onload!='function') {window.onload = func;}
          else{
          window.onload = function() {if(oldonload){oldonload();}func();}}}
          addLoadEvent(showinit);</script>\n";

        //for IE8, need "new", but fires before elements loaded ...  window.onload = new function() {if(oldonload){oldonload();}func();}}}

        $onchange_attribute = " onchange=\"showonly(this);\"";
    }

    $output .= "<select name='$name' id='$id' class='$class' $tab_index_attribute $onchange_attribute>\n";
    foreach ($seasons as $k => $i) {
        $season = $i->season;
        $season_display = parse_season($season);
        if (isset($selected) && ($season === $selected)) {
            $output .= "\t<option selected value='$season'>$season_display</option>\n";
        } else {
            $output .= "\t<option value='$season'>$season_display</option>\n";
        }
    }
    $output .= "</select>\n";

    return $output;
}
if (!function_exists('get_games_back')) {
    function get_games_back($season) {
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
}
/**
 * Display or retrieve the HTML dropdown list of teams.
 *
 * The list of arguments is below:
 *     'season' (string) default is '2010F' - Which season to get teams for.
 *     'tab_index' (int) - Tab index for select element.
 *     'name' (string) - The name attribute value for select element.
 *     'id' (string) - The ID attribute value for select element. Defaults to name if omitted.
 *     'class' (string) - The class attribute value for select element.
 *     'div_prefix' (string) - Optional. Prefix for a set of divs to be hidden/shown onchange to the dropdown
 *     		example: list_1, list_2, list_3 ... div_prefix='list_'
 *
 * @param string|array $args Optional. Override default arguments.
 * @return string HTML content.
 */
function get_dropdown_teams($args) {
    $defaults = array(
        'season' => '2010F',
        'tab_index' => 0,
        'name' => 'teams',
        'id' => '',
        'class' => 'postform',
        'div_prefix' => ''
    );

    $r = wp_parse_args($args, $defaults);
    extract($r);

    $teams = get_teams($season);
    $output = '';
    $name = esc_attr($name);
    $class = esc_attr($class);
    $id = $id ? esc_attr($id) : $name;

    $tab_index_attribute = '';
    if ((int) $tab_index > 0)
        $tab_index_attribute = " tabindex=\"$tab_index\"";

    $onchange_attribute = '';
    if ($div_prefix) {
        $output = "<script language='javascript'> function show(team) {var elem = document.getElementById(\"$div_prefix\"+team);
		if (elem != null)elem.style.display = \"block\";} function hide(team) {var elem = document.getElementById(\"$div_prefix\"+team);
		if (elem != null)elem.style.display = \"none\";} function showonly(select){var team = select.value;";
        foreach ($teams as $k => $i) {
            $team = $i->team_id;
            $output .= "team == \"$team\"? show(\"$team\") : hide(\"$team\");\n ";
        }
        $output .= "}function showinit(){showonly(document.getElementById('$id'));}</script>";

        $onchange_attribute = " onchange=\"showonly(this);\"";
    }

    $output .= "<select name='$name' id='$id' class='$class' $tab_index_attribute $onchange_attribute>\n";
    foreach ($teams as $k => $i) {
        $teamname = $i->name;
        $team = $i->team_id;
        $output .= "\t<option value='$team'>$teamname</option>\n";
    }
    $output .= "</select>\n";
    $output .= "<script language='javascript'>window.onload = showinit;</script>\n";

    return $output;
}

function get_dropdown_teams_fmsl($args) {
    $defaults = array(
        'season' => '2010F',
        'tab_index' => 0,
        'name' => 'teams',
        'id' => '',
        'class' => 'postform',
        'div_prefix' => ''
    );

    $r = wp_parse_args($args, $defaults);
    extract($r);

    $teams = get_teams_fmsl($season);
    $output = '';
    $name = esc_attr($name);
    $class = esc_attr($class);
    $id = $id ? esc_attr($id) : $name;

    $tab_index_attribute = '';
    if ((int) $tab_index > 0)
        $tab_index_attribute = " tabindex=\"$tab_index\"";

    $onchange_attribute = '';
    if ($div_prefix) {
        $output = "<script language='javascript'> function show(team) {var elem = document.getElementById(\"$div_prefix\"+team);
		if (elem != null)elem.style.display = \"block\";} function hide(team) {var elem = document.getElementById(\"$div_prefix\"+team);
		if (elem != null)elem.style.display = \"none\";} function showonly(select){var team = select.value;";
        foreach ($teams as $k => $i) {
            $team = $i->team_id;
            $output .= "team == \"$team\"? show(\"$team\") : hide(\"$team\");\n ";
        }
        $output .= "}function showinit(){showonly(document.getElementById('$id'));}</script>";

        $onchange_attribute = " onchange=\"showonly(this);\"";
    }

    $output .= "<select name='$name' id='$id' class='$class' $tab_index_attribute $onchange_attribute>\n";
    foreach ($teams as $k => $i) {
        $teamname = $i->name;
        $team = $i->team_id;
        $output .= "\t<option value='$team'>$teamname</option>\n";
    }
    $output .= "</select>\n";
    $output .= "<script language='javascript'>window.onload = showinit;</script>\n";

    return $output;
}

function get_select_teams_fmsl($args) {
    $defaults = array(
        'season' => '2010F',
        'onchange' => '',
        'select' => '',
        'name' => 'teams',
        'id' => '',
        'class' => 'postform'
    );

    $r = wp_parse_args($args, $defaults);
    extract($r);

    $teams = get_teams_fmsl($season);
    $output = '';
    $name = esc_attr($name);
    $class = esc_attr($class);
    $id = $id ? esc_attr($id) : $name;

    $onchange_attribute = '';
    if ($onchange) {
        $onchange_attribute = " onchange=\"{$onchange}\"";
    }

    $output .= "<select name='$name' id='$id' class='$class' $onchange_attribute>\n";
    $output .= "\t<option value=''>&nbsp;</option>\n";
    foreach ($teams as $k => $i) {
        $teamname = $i->name;
        $team = $i->team_id;
        if ($select == $team)
            $output .= "\t<option selected value='$team'>$teamname</option>\n";
        else
            $output .= "\t<option value='$team'>$teamname</option>\n";
    }
    $output .= "</select>\n";
    return $output;
}

function get_select_teams($args) {
    $defaults = array(
        'season' => '2010F',
        'onchange' => '',
        'select' => '',
        'name' => 'teams',
        'id' => '',
        'class' => 'postform'
    );

    $r = wp_parse_args($args, $defaults);
    extract($r);

    $teams = get_teams($season);
    $output = '';
    $name = esc_attr($name);
    $class = esc_attr($class);
    $id = $id ? esc_attr($id) : $name;

    $onchange_attribute = '';
    if ($onchange) {
        $onchange_attribute = " onchange=\"{$onchange}\"";
    }

    $output .= "<select name='$name' id='$id' class='$class' $onchange_attribute>\n";
    $output .= "\t<option value=''>&nbsp;</option>\n";
    foreach ($teams as $k => $i) {
        $teamname = $i->name;
        $team = $i->team_id;
        if ($select == $team)
            $output .= "\t<option selected value='$team'>$teamname</option>\n";
        else
            $output .= "\t<option value='$team'>$teamname</option>\n";
    }
    $output .= "</select>\n";
    return $output;
}

/**
 * Retrieve all game data for a team.
 *
 * @uses $wpdb WordPress database object for queries.
 *
 * @param string $team the team id.
 * @return mixed Database query results
 */
function get_team_games($team) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE home_id = %s OR visitor_id = %s', array($team, $team));
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}games $where ORDER BY date_time,field_num");
    return $results;
}

function get_divisions($season) {
    $teams = get_teams($season);
    $divisions = array();
    foreach ($teams as $k => $i) {
        $div = $i->division;
        if (!in_array($div, $divisions)) {
            $divisions[] = $div;
        }
    }
    return $divisions;
}

function get_won_loss($team, $divonly = false) {
    $games = get_team_games($team);
    $won_loss = array('won' => 0, 'loss' => 0, 'tie' => 0, 'ra' => 0, 'rs' => 0);
    foreach ($games as $k => $i) {
        if (($i->home_score + $i->visitor_score) == 0) {
            continue;
        }

        if ($divonly && !is_intradiv_game($i)) {
            continue;
        }

        $home_winner = $i->home_score > $i->visitor_score;
        $vis_winner = $i->visitor_score > $i->home_score;
        if (($team == $i->home_id) && $home_winner) {
            $won_loss['won'] ++;
        } elseif (($team == $i->visitor_id) && $vis_winner) {
            $won_loss['won'] ++;
        } elseif ($i->visitor_score == $i->home_score) {
            $won_loss['tie'] ++;
        } else {
            $won_loss['loss'] ++;
        }

        if ($team == $i->home_id) {
            $won_loss['rs'] += $i->home_score;
            $won_loss['ra'] += $i->visitor_score;
        } elseif ($team == $i->visitor_id) {
            $won_loss['ra'] += $i->home_score;
            $won_loss['rs'] += $i->visitor_score;
        }
    }
    return $won_loss;
}
if (!function_exists('is_intradiv_game')) {
    function is_intradiv_game($game) {
        $home_div = get_division($game->home_id);
        $visitor_div = get_division($game->visitor_id);
        return $home_div == $visitor_div;
    }
}

function get_games_back($leader, $trailer) {
    $leaderwl = get_won_loss($leader);
    $trailerwl = get_won_loss($trailer);
    $gb = ( (($leaderwl['won'] - $leaderwl['loss']) - ($trailerwl['won'] - $trailerwl['loss'])) / 2 ) - (($leaderwl['tie'] - $trailerwl['tie']) / 4 );
    $gb = $gb == 0 ? '-' : $gb;
    return $gb;
}

function get_win_percent($team, $divonly = false) {
    $wl = get_won_loss($team, $divonly);
    $wins = $wl['won'] + ($wl['tie'] / 2);
    $losses = $wl['loss'] + ($wl['tie'] / 2);
    $winage = ($wins + $losses) > 0 ? $wins / ($wins + $losses) : 0.0;
    return $winage;
}

/**
 *  CSV formatted string from an array.
 */
function array2csv($array) {
    if (!is_array($array))
        return false;

    foreach ($array as $key => $val) {
        $tmp .= ',' . $val;
    }
    return substr($tmp, 1);
}

function playerimage_dir() {
    $dir = dirname(__FILE__);
    $rootend = strpos($dir, "ness") + 5;
    $dir = substr($dir, 0, $rootend) . "images/players/";
    return $dir;
}

function update_player_data($data) {
    global $wpdb;

    $pfields['player_id'] = $data['player_id'];
    $pfields['date_birth'] = $data['date_birth'];
    $pfields['position'] = $data['position'];
    $pfields['city'] = $data['city'];
    $pfields['state'] = $data['state'];
    $pfields['email'] = $data['email'];
    $pfields['ok2pub_email'] = ($data['ok2pub_email'] == "on");
    $pfields['phone_day'] = $data['phone_day'];
    $pfields['phone_eve'] = $data['phone_eve'];
    $pfields['ok2pub_ph'] = ($data['ok2pub_ph'] == "on");
    $pfields['name_contact'] = $data['name_contact'];
    $pfields['phone_contact'] = $data['phone_contact'];
    $where = array('player_id' => $data['player_id']);
    $wpdb->update("{$wpdb->prefix}players", $pfields, $where);

    $rfields['number_pref'] = $data['number'];
    $where = array('player_id' => $data['player_id'], 'season' => $data['season']);
    $wpdb->update("{$wpdb->prefix}registrations", $rfields, $where);
}

function capitalize($str) {
    if ($str != null)
        return ucwords(strtolower($str));

    return "";
}

function do_player_registration($pfields, $rfields, $mgr_only) {
    global $wpdb;
    $pfields["phone_day"] = unformat_phone($pfields["phone_day"]);
    $pfields["phone_eve"] = unformat_phone($pfields["phone_eve"]);
    $pfields["phone_contact"] = unformat_phone($pfields["phone_contact"]);

    $pfields["name_first"] = capitalize($pfields["name_first"]);
    $pfields["name_last"] = capitalize($pfields["name_last"]);
    $pfields["name_suf"] = capitalize($pfields["name_suf"]);
    $pfields["name_contact"] = capitalize($pfields["name_contact"]);
    $pfields["rel_contact"] = capitalize($pfields["rel_contact"]);

    if ($mgr_only) {
        $rfields["payment"] = "Mgr Only";
        $pfields["position"] = "mgr";
    }

    if (!$rfields["is_new"]) {
        $message = "1) not new player (" . $rfields["player_id"] . ")";
        if ($rfields["player_id"] == "") {
            $rfields["player_id"] = get_returning_pid($pfields["name_first"], $pfields["name_last"], $pfields["name_suf"]);
            $message .= "\r\n2) player_id:" . $rfields["player_id"] . " found for: " . $pfields["name_first"] . " " . $pfields["name_last"] . ", " . $pfields["name_suf"];

            if ($rfields["player_id"] == "0" || $rfields["player_id"] == "") {
                // maybe they didn't have the suffix
                $rfields["player_id"] = get_returning_pid($pfields["name_first"], $pfields["name_last"]);
                $message .= "\r\n3) player_id:" . $rfields["player_id"] . " found for: " . $pfields["name_first"] . " " . $pfields["name_last"];
            }
        }
        if ($rfields["player_id"] == "0" || $rfields["player_id"] == "") {
            $sent = wp_mail(array("paul.wms@gmail.com"), "PID not found", $message, "");
        } else {
            $where = array('player_id' => $rfields["player_id"]);
            $wpdb->update("{$wpdb->prefix}players", $pfields, $where);
        }
    } else {
        $wpdb->insert("{$wpdb->prefix}players", $pfields);
        $rfields["player_id"] = get_returning_pid($pfields["name_first"], $pfields["name_last"], $pfields["name_suf"]);
    }
    if (!already_registered($rfields)) {
        $result = $wpdb->insert("{$wpdb->prefix}registrations", $rfields);
    } else {
        $result = "duplicate";
    }
    return $rfields["player_id"] . ":" . $result;
}

function already_registered($data) {
    $season = get_last_registration_season($data["player_id"]);
    return $season === $data["season"];
}

function value_or_null($fields, $key, $value, $capitalize = FALSE) {
    if (isset($value) && $value != null) {
        $fields[$key] = $capitalize ? ucwords(strtolower($value)) : $value;
    }
    return $fields;
}

function remove_player($pid) {
    global $wpdb;
    $user = wp_get_current_user();
    // must be admin
    if (isset($user) && in_array("administrator", $user->roles)) {
        $query = "DELETE FROM ness_players WHERE player_id='{$pid}'";
        print_r($query);
        $result = $wpdb->query($query);
        print_r($result);
    }
}

function remove_reg($rid) {
    global $wpdb;
    $user = wp_get_current_user();
    // must be admin
    if (isset($user) && in_array("administrator", $user->roles)) {
        $query = "DELETE FROM ness_registrations WHERE id='{$rid}'";
        print_r($query);
        $result = $wpdb->query($query);
        print_r($result);
    }
}

function update_player_photo($id, $file) {
    global $wpdb;

    $pfields = array('photo_file' => $file);
    $where = array('player_id' => $id);
    $updated = $wpdb->update("{$wpdb->prefix}players", $pfields, $where);

//	if (!$updated)
//	print_r("Error file=$file");
}

function get_pic_uploader($action, $hidden = true) {
    $phpallowuploads = (bool) ini_get('file_uploads');

    $style = $hidden ? "style='display:none'" : "";
    if ($phpallowuploads) {
        $content = "<div id='picloader' {$style} ><form method='post' action='{$action}' enctype='multipart/form-data'>
				<table><tr><td align='center'><input type='file' name='file' size='25'/></td></tr>
				<tr><td align='center'><input type='submit' value='Upload' />&nbsp;<input type='button' onclick='hidepicloader()' value='Cancel'></td></tr></table>
				</form></div>";
    } else {
        $content = "<div id='picloader' {$style} >Uploading is disabled!</div>";
    }
    return $content;
}

function isASSTMGR($pid, $lastseason) {
    $regs = get_player_registrations($pid, $lastseason);
    foreach ($regs as $k => $i) {
        if ($i->number_pref)
            return $i->number_pref == "ASST MGR";
    }
}

function isContributor() {
    $user = wp_get_current_user();
    if (isset($user)) {
//print_r($user->roles);
        return in_array("contributor", $user->roles) || isAuthor();
    }
    return false;
}

function isAdministrator() {
    $user = wp_get_current_user();
    if (isset($user)) {
        return in_array("administrator", $user->roles);
    }
    return false;
}

function isAuthor() {
    $user = wp_get_current_user();
    if (isset($user)) {
        return in_array("author", $user->roles) || in_array("administrator", $user->roles);
    }
    return false;
}

function updateteams($lastseason, $thisseason) {
    global $wpdb;
    $last_season_players = $wpdb->get_results("SELECT r.player_id as pid, r.team_id as teamid
			FROM {$wpdb->prefix}registrations r WHERE season='{$lastseason}' AND player_id > '0'", OBJECT_K);
    echo "Last season ($lastseason) player count:" . sizeof($last_season_players) . "\r\n";
    $this_season_players = $wpdb->get_results("SELECT r.player_id as pid, r.team_id as teamid
			FROM {$wpdb->prefix}registrations r WHERE season='{$thisseason}' AND player_id > '0'", OBJECT_K);
    echo "This season ($thisseason) player count:" . sizeof($this_season_players) . "\r\n";

    foreach ($this_season_players as $k => $i) {
        $pid = $k;
        if (!isset($i->teamid)) {
            if (isset($last_season_players[$pid]) && get_team_id(get_team_name($last_season_players[$pid]->teamid), $thisseason) > 0 && !isASSTMGR($pid, $lastseason)) { // asst mgrs are new players
                $team = $last_season_players[$pid]->teamid;
                $newteam = get_team_id(get_team_name($team), $thisseason);
                $pfields = array('team_id' => $newteam);
                $where = array('player_id' => $pid, 'season' => $thisseason);

                $updated = true; // $wpdb->update("{$wpdb->prefix}registrations", $pfields, $where);  ** uncomment to actually make updates **

                if ($updated) {
                    print_r("updated," . get_player_name($pid) . ",$pid," . get_team_name($newteam) . ",$newteam\r\n");
                } else {
                    print_r("update ERROR," . get_player_name($pid) . ",$pid," . get_team_name($newteam) . ",$newteam\r\n");
                }
            } else {
                print_r("new player," . get_player_name($pid) . ",$pid\r\n");
            }
        } else {
            print_r("already," . get_player_name($pid) . ",$pid," . get_team_name($i->teamid) . ",$i->teamid\r\n");
        }
    }
}

function fixteams() {
    global $wpdb;
    $regs = $wpdb->get_results("SELECT r.id as rid, r.player_id as pid, r.team_id as tid, t.name as teamname, r.season as rseason, t.season as tseason
								FROM {$wpdb->prefix}registrations r JOIN {$wpdb->prefix}teams t ON r.team_id=t.team_id", OBJECT_K);
    foreach ($regs as $k => $i) {
        $regid = $k;
        if ($i->rseason != $i->tseason) {
            //replace reg team_id with same name using rseason
            $newteam = get_team_id($i->teamname, $i->rseason);
            if ($newteam != 0) {
                // this path fixes all players Team ids after new teams are created for the season, it
                // updates them by name to the new team id for the new season
                $pfields = array('team_id' => $newteam);
                $where = array('id' => $regid);
                $updated = true;
//				$updated = $wpdb->update("{$wpdb->prefix}registrations", $pfields, $where);  //** uncomment to actually make updates **
                if ($updated) {
                    print_r("updated  **NEW**," . get_player_name($i->pid) . ",$i->pid," . get_team_name($newteam) . ",$newteam<br>");
                } else {
                    print_r("update ERROR," . get_player_name($i->pid) . ",$i->pid," . get_team_name($newteam) . ",$newteam<br>");
                }
            } else if ($i->tid != 999) {  // don't worry about pool players
                print_r("team ERROR," . get_player_name($i->pid) . ",$i->pid,$i->teamname,$i->rseason<br>");
                $pfields = array('team_id' => 0);
                $where = array('id' => $regid);
                $updated = true;
//				$updated = $wpdb->update("{$wpdb->prefix}registrations", $pfields, $where);  //** uncomment to actually make updates **
                if ($updated) {
                    print_r("updated," . get_player_name($i->pid) . ",$i->pid,No Team,0<br>");
                } else {
                    print_r("update ERROR," . get_player_name($i->pid) . ",$i->pid,No Team,0<br>");
                }
            }
        }
    }
}

function prev_season($season) {
    if (strpos($season, 'F') > 0) {
        return substr($season, 0, 4) . 'S';
    } else if (strpos($season, 'S') > 0) {
        $prev_year = intval(substr($season, 0, 4)) - 1;
        return $prev_year . 'F';
    }
    return null;
}

function prev_summer_season($season) {
    $ps = prev_season($season);
    if (strpos($ps, 'F') > 0) {
        return prev_season($ps);
    } else {
        return $ps;
    }
}

if (!function_exists('get_won_loss_fmsl')) {
    function get_won_loss_fmsl($team, $divonly = false) {
        $games = get_team_games_fmsl($team);
        $won_loss = array('won' => 0, 'loss' => 0, 'tie' => 0, 'ra' => 0, 'rs' => 0);
        foreach ($games as $k => $i) {
            if (($i->home_score + $i->visitor_score) == 0) {
                continue;
            }

            if ($divonly && !is_intradiv_game($i)) {
                continue;
            }

            $home_winner = $i->home_score > $i->visitor_score;
            $vis_winner = $i->visitor_score > $i->home_score;
            if (($team == $i->home_id) && $home_winner) {
                $won_loss['won'] ++;
            } elseif (($team == $i->visitor_id) && $vis_winner) {
                $won_loss['won'] ++;
            } elseif ($i->visitor_score == $i->home_score) {
                $won_loss['tie'] ++;
            } else {
                $won_loss['loss'] ++;
            }

            if ($team == $i->home_id) {
                $won_loss['rs'] += $i->home_score;
                $won_loss['ra'] += $i->visitor_score;
            } elseif ($team == $i->visitor_id) {
                $won_loss['ra'] += $i->home_score;
                $won_loss['rs'] += $i->visitor_score;
            }
        }
        return $won_loss;
    }
}

if (!function_exists('get_team_games_fmsl')) {
function get_team_games_fmsl($team) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE home_id = %s OR visitor_id = %s', array($team, $team));
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}fmsl_games $where ORDER BY date_time,field_num");
    return $results;
}
}

if (!function_exists('get_win_percent_fmsl')) {
function get_games_back_fmsl($leader, $trailer) {
    $leaderwl = get_won_loss_fmsl($leader);
    $trailerwl = get_won_loss_fmsl($trailer);
    $gb = ( (($leaderwl['won'] - $leaderwl['loss']) - ($trailerwl['won'] - $trailerwl['loss'])) / 2 ) - (($leaderwl['tie'] - $trailerwl['tie']) / 4 );
    $gb = $gb == 0 ? '-' : $gb;
    return $gb;
}
}

if (!function_exists('get_win_percent_fmsl')) {
function get_win_percent_fmsl($team, $divonly = false) {
    $wl = get_won_loss_fmsl($team, $divonly);
    $wins = $wl['won'] + ($wl['tie'] / 2);
    $losses = $wl['loss'] + ($wl['tie'] / 2);
    $winage = ($wins + $losses) > 0 ? $wins / ($wins + $losses) : 0.0;
    return $winage;
}
}

?>