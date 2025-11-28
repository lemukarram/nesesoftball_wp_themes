<?php
function is_intradiv_game($game) {
    $home_div = get_division($game->home_id);
    $visitor_div = get_division($game->visitor_id);
    return $home_div == $visitor_div;
}
function get_division($id) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE team_id = %s', $id);
    $div = $wpdb->get_var("SELECT division FROM {$wpdb->prefix}teams $where");
    return $div;
}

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

function get_team_games_fmsl($team) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE home_id = %s OR visitor_id = %s', array($team, $team));
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}fmsl_games $where ORDER BY date_time,field_num");
    return $results;
}

function get_games_back_fmsl($leader, $trailer) {
    $leaderwl = get_won_loss_fmsl($leader);
    $trailerwl = get_won_loss_fmsl($trailer);
    $gb = ( (($leaderwl['won'] - $leaderwl['loss']) - ($trailerwl['won'] - $trailerwl['loss'])) / 2 ) - (($leaderwl['tie'] - $trailerwl['tie']) / 4 );
    $gb = $gb == 0 ? '-' : $gb;
    return $gb;
}

function get_win_percent_fmsl($team, $divonly = false) {
    $wl = get_won_loss_fmsl($team, $divonly);
    $wins = $wl['won'] + ($wl['tie'] / 2);
    $losses = $wl['loss'] + ($wl['tie'] / 2);
    $winage = ($wins + $losses) > 0 ? $wins / ($wins + $losses) : 0.0;
    return $winage;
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

function get_teams($season) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE season = %s', $season);
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}teams $where");
    return $results;
}

function get_games_back($leader, $trailer) {
    $leaderwl = get_won_loss($leader);
    $trailerwl = get_won_loss($trailer);
    $gb = ( (($leaderwl['won'] - $leaderwl['loss']) - ($trailerwl['won'] - $trailerwl['loss'])) / 2 ) - (($leaderwl['tie'] - $trailerwl['tie']) / 4 );
    $gb = $gb == 0 ? '-' : $gb;
    return $gb;
}

function parse_season($season) {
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

function get_team_name_fmsl($id) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE team_id = %s', $id);
    $name = $wpdb->get_var("SELECT name FROM {$wpdb->prefix}fmsl_teams $where");
    return isset($name) ? $name : "No Team";
}

function get_scores_entry($game, $team, $printable) {
    if ($game->cancelled)
        return '(cancelled)';

    if (($game->hruns + $game->vruns) > 0) {
        if ($team == 'all') {
            $result = ' ';
        } else {
            // scores have been entered, so display them
            if ($game->hruns > $game->vruns)
                $result = ($team == $game->homeid) ? 'W ' : 'L ';
            elseif ($game->vruns > $game->hruns)
                $result = ($team == $game->visid) ? 'W ' : 'L ';
            elseif ($game->vruns == $game->hruns)
                $result = 'T ';  // must be a tie
        }
        $result .= $game->vruns . '-' . $game->hruns;
    } elseif ($game->visid == 0 || $game->homeid == 0) {
        $result = '';  // for a bye
    } elseif (strtotime($game->sched) < time() && can_update() && !$printable) {
        // game has occurred, so enter scores
        $href = self_uri() . "?teamid={$team}&entrygame={$game->gameid}";
        $result = "<a href='{$href}'>add</a>";
    } else {
        $result = '-';
    }
    return $result;
}
function isContributor() {
/*
    $user = wp_get_current_user();
    if (isset($user)) {

        return in_array("contributor", $user->roles) || isAuthor();
    }
*/
    return false;
}

function get_registration_age($dob) {
    if ($dob > 0) {
        $ageparts = explode("-", $dob);
        return date('Y') - $ageparts[0];
    } else
        return 0;
}

function can_update() {
    return is_user_logged_in() && current_user_can('level_1');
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
function get_teams_fmsl($season) {
    global $wpdb;
    $where = $wpdb->prepare('WHERE season = %s', $season);
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}fmsl_teams $where");
    return $results;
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

function get_team_fmsl($team_id) {
    global $wpdb;
    $where = "WHERE team_id = $team_id";
    $row = $wpdb->get_row("SELECT * FROM {$wpdb->prefix}fmsl_teams $where", ARRAY_A);
    return $row;
}

function get_thumbnail($team, $season) {
    $teamname = str_replace(" ", "", $team) . $season;
    $teampic = "/ness/images/teams/team{$teamname}_750.jpg";
    $teamtn = "/ness/images/teams/team{$teamname}_tn.jpg";
    if (file_exists("../ness/images/teams/team{$teamname}_tn.jpg")) {
        return "<a href='#' onClick='jkpopimage(\"$teampic\", 1150, 775, \"\"); return false'>
				<img style='vertical-align:middle;' src='$teamtn' /></a>";
    } else {
        if (substr($teamname, -1) == "F") {  // try again with summer season
            $teamname = str_replace("F", "S", $teamname);
            $teampic = "/ness/images/teams/team{$teamname}_750.jpg";
            $teamtn = "/ness/images/teams/team{$teamname}_tn.jpg";
            if (file_exists("../ness/images/teams/team{$teamname}_tn.jpg")) {
                return "<a href='#' onClick='jkpopimage(\"$teampic\", 1150, 775, \"\"); return false'>
						<img style='vertical-align:middle;' src='$teamtn' /></a>";
            } else {
                return "&nbsp;";
            }
        }
        return "&nbsp;";
    }
}

function get_scores_entry_fmsl($game, $team, $printable) {
   if ($game->cancelled)
        return '(cancelled)';

    if (($game->hruns + $game->vruns) > 0) {
        if ($team == 'all') {
            $result = ' ';
        } else {
            // scores have been entered, so display them
            if ($game->hruns > $game->vruns)
                $result = ($team == $game->homeid) ? 'W ' : 'L ';
            elseif ($game->vruns > $game->hruns)
                $result = ($team == $game->visid) ? 'W ' : 'L ';
            elseif ($game->vruns == $game->hruns)
                $result = 'T ';  // must be a tie
        }
        $result .= $game->vruns . '-' . $game->hruns;
    } elseif ($game->visid == 0 || $game->homeid == 0) {
        $result = '';  // for a bye
    } elseif (strtotime($game->sched) < time() && can_update() && !$printable) {
        // game has occurred, so enter scores
        $href = self_uri() . "?teamid={$team}&entrygame={$game->gameid}";
        $result = "<a href='{$href}'>add</a>";
    } else {
        $result = '-';
    }
    return $result;
}
function get_notes_entry_fmsl($game, $team, $printable) {
    if ($game->cancelled)
        return '';

    if (strtotime($game->sched) < time()) {
        // game has occurred, so show the note or, if scores already reported, allow entry 
        $href = self_uri() . "?teamid={$team}&entrygame={$game->gameid}";
        $scored = ($game->hruns + $game->vruns) > 0;
        $note = substr($game->note, 0, 50);  // truncate to 50 chars
        $no_note = $game->note == '' || stristr($game->note, "makeup");
        $result = ($scored && $no_note && can_update()) && !$printable ? "<a href='{$href}'>add</a>" : $note;
    } elseif (stristr($game->note, "makeup")) {
        $result = $game->note;
    } else {
        $result = '';
    }
    return $result;

}

function self_uri() {
    $request = $_SERVER['REQUEST_URI'];
    $addr_end = strpos($request, '?');
    $request = $addr_end ? substr($request, 0, $addr_end) : $request;
    return $request;
}

function get_result_entry_form_fmsl($gameid, $teamid) {
    global $wpdb;
    $query = "SELECT ht.name as home,
					vt.name as visitor,
					g.home_score as hruns,
					g.visitor_score as vruns,
					g.comment as note
				FROM {$wpdb->prefix}fmsl_games g 
				JOIN {$wpdb->prefix}fmsl_teams ht ON ht.team_id=g.home_id 
				JOIN {$wpdb->prefix}fmsl_teams vt ON vt.team_id=g.visitor_id
				WHERE g.game_id='{$gameid}'";
    $game = $wpdb->get_row($query, ARRAY_A);

    $content = "<div id=gameentry>Enter runs scored:
		<form action='" . self_uri() . "' method='get' ><table>
		<tr><td>{$game['home']}:</td><td><input name='updatehruns' type='text' size=2 value='{$game['hruns']}' /></td></tr>
		<tr><td>{$game['visitor']}:</td><td><input name='updatevruns' type='text' size=2 value='{$game['vruns']}' /></td></tr>

		<tr><td>Actual Start Time (ex: 19:23):</td><td><input name='updatestart' type='text' size=10 value='{$game['actual_start']}' /></td></tr>
		<tr><td>Innings Played:</td><td><input name='updateinn' type='text' size=2 value='{$game['actual_innings']}' default='7'/></td></tr>
		</table>
		<input name='teamid' type='hidden' value='{$teamid}' />
		<input name='updategame' type='hidden' value='{$gameid}' />
		<input type='submit' class='button' value='Update' /></form>
		</div>";
    return $content;
}

function do_game_update_fmsl($gameid, $hr, $vr, $note, $start, $inn) {
    global $wpdb;
    $home_score = $hr ? $hr : 0;
    $visitor_score = $vr ? $vr : 0;
    $comment = $note;
    $actual_start = $start;
    $actual_innings = $inn;
    $wpdb->update("{$wpdb->prefix}fmsl_games", compact('home_score', 'visitor_score', 'comment', 'actual_start', 'actual_innings'), array('game_id' => $gameid));
}

?>