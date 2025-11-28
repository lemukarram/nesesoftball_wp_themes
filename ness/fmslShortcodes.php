<?php

add_shortcode('teamtablefmsl', 'teamtable_cb_fmsl');
function teamtable_cb_fmsl($atts, $content) {
    global $wpdb;
    extract(shortcode_atts(array('season' => '', 'style' => 'block', 'printable' => false), $atts));
    global $wp_query;
    if (isset($wp_query->query_vars['season']) && $season == '') {
        $season = $wp_query->query_vars['season'];
    } elseif ($season == '') {
        $season = get_latest_season();
    }

$results = $wpdb->get_results("SELECT 
					t.name,
					t.team_id,
					t.division,
					t.manager_id,
					p.name_last,
					p.name_first,
					t.logo_file
				FROM {$wpdb->prefix}fmsl_teams t LEFT JOIN ness_fmsl_players p on t.manager_id=p.player_id 
				WHERE t.season='$season'
				ORDER BY t.division, t.name");
    $games_started = false;
    $divisions_set = false;
    $divisions = array();
    $team_info = array();

    foreach ($results as $k => $i) {
        $winage = number_format(get_win_percent_fmsl($i->team_id), 3);
$wl = get_won_loss_fmsl($i->team_id);
$divwl = get_won_loss_fmsl($i->team_id, true);
$rundif = $wl['rs'] - $wl['ra'];

        if ($winage < 1.0)
            $winage = substr($winage, strpos($winage, "."));
        $team_info[$k] = array($winage, $wl['won'], $divwl['won'], $rundif, $i);
        if (!$games_started)
            $games_started = $winage > 0.0;
        if (!$divisions_set)
            $divisions_set = $i->division != '';
    }
    if ($games_started) {
        array_multisort($team_info, SORT_DESC);
    }
 $href = "standings?season={$season}";
    //$printablelink = $printable? "" : "<a href='{$href}'>[printable standings]</a>";

    $content .= "<link rel='stylesheet' href='http://www.neseniorsoftball.com/ness/wp-content/themes/ness/tableFormat/css/centerStyle.css'><table><tr><td><div id='teamdiv_$season' style='display:$style' align='center'>{$printablelink}";

    $content .= "<table id='playerlist' class='centerTable'><thead><tr><td colspan=9><img src='/ness/images/fmslLeagueHeader.png'></td></tr><tr>";
    if ($divisions_set) {

        $divisions = get_divisions($season);
    }
    $content .= "<th class='hdrrow' colspan='2'><strong>Team</th>
					
					<th class='hdrrow'><strong>Manager</th>
					<th class='hdrrow'><strong>W-L</th>
					<th class='hdrrow'><strong>GB</th>
					<th class='hdrrow'><strong>RS</th>
					<th class='hdrrow'><strong>RA</th>
					<th class='hdrrow'><strong>DIFF</th>";
    if ($divisions_set) {
        $content .= "<th class='hdrrow'><strong>DIV WL</th></tr></thead><tbody>";
    } else {
        $content .= "</tr></thead><tbody>";
    }

    $count = 0;
    $leader = false;
    $statcolstyle = "style='border:1px solid black'";
//if ($season == "2014S"){print_r($divisions);}
    foreach ($team_info as $k) {
        $winage = $k[0];
        $i = $k[4];

        // if teams are in divisions, first time through, we list only the first division teams
        if ($divisions_set && ($i->division != $divisions[0]))
            continue;

        $count++;
        $leader = $leader ? $leader : $i->team_id;
        $cls = ($count % 2) ? 'oddrow' : 'evenrow';

        $wlt = get_won_loss_fmsl($i->team_id);
        $gb = get_games_back_fmsl($leader, $i->team_id);
        $wl_display = ($wlt['tie'] > 0) ? $wlt['won'] . '-' . $wlt['loss'] . '-' . $wlt['tie'] : $wlt['won'] . '-' . $wlt['loss'];
        $rdiff = $wlt['rs'] - $wlt['ra'];

        if ($divisions_set) {
            $div_wlt = get_won_loss_fmsl($i->team_id, true);
            $div_wl_display = ($div_wlt['tie'] > 0) ? $div_wlt['won'] . '-' . $div_wlt['loss'] . '-' . $div_wlt['tie'] : $div_wlt['won'] . '-' . $div_wlt['loss'];
            $div_winage = number_format(get_win_percent($i->team_id, true), 3);
            if ($div_winage < 1.0)
                $div_winage = substr($div_winage, strpos($div_winage, "."));

            $content .= "<tr>";
        } else {
            $content .= "<tr>";
        }

        $content .= $printable ? "<td class='{$cls}'>{$i->name}</td> 
			<td class='{$cls}'>&nbsp;</td>
			<td class='{$cls}'>&nbsp;</td>
			<td class='{$cls}'>{$i->name_first} {$i->name_last}</td>
			<td class='{$cls}' {$statcolstyle}>{$wl_display} ({$winage})</td>
			<td class='{$cls}' {$statcolstyle}>{$gb}</td>
			<td class='{$cls}' {$statcolstyle}>{$wlt['rs']}</td>
			<td class='{$cls}' {$statcolstyle}>{$wlt['ra']}</td>
			<td class='{$cls}' {$statcolstyle}>{$rdiff}</td>" :
                "<td NOWRAP width=60 class='{$cls}'><a title='Games' href='fmsl-games?teamid={$i->team_id}'><img src='/ness/images/{$i->logo_file}' style='max-height:60px;' /></a></td> 
			<td NOWRAP width=30 class='{$cls}'><a style='text-decoration:none;' title='Roster' href='fmsl-players?teamid={$i->team_id}&season={$season}'><img src='/ness/images/player.gif'/></a><br/></td>
			
			<td class='{$cls}' ><a href='javascript:popup(\"{$i->manager_id}\");'>{$i->name_first} {$i->name_last}</a>&nbsp;</td>
			<td NOWRAP  class='{$cls}'>{$wl_display} ({$winage})</td>
			<td  class='{$cls}'>{$gb}</td>
			<td  class='{$cls}'>{$wlt['rs']}</td>
			<td class='{$cls}'>{$wlt['ra']}</td>
			<td  NOWRAP class='{$cls}'>{$rdiff}</td>";
        if ($divisions_set) {
            $content .= "<td NOWRAP class='{$cls}'>{$div_wl_display} ({$div_winage})</td></tr>";
        } else {
            $content .= "</tr>";
        }
    }
    $content .= "</tbody></table></td><td>";

    // if this season has divisions set, create another table for the second division
    if ($divisions_set) {
        $content .= "<table id='playerlist' class='centerTable'>";
        $content .= "<thead><tr><td colspan=9><img src='/ness/images/nationalLeagueHeader.png'></td></tr><tr>";
        $content .= "
						<th class='hdrrow' colspan='2'><strong>Team Name</th>
						<th class='hdrrow'><strong>Manager</th>
						<th class='hdrrow'><strong>W-L</th>
						<th class='hdrrow'><strong>GB</th>
						<th class='hdrrow'><strong>RS</th>
						<th class='hdrrow'><strong>RA</th>
						<th class='hdrrow'><strong>DIFF</th>
						<th class='hdrrow'><strong>DIV WL</th>
						</tr></thead><tbody>";

        $leader = false;
        foreach ($team_info as $k) {
            $winage = $k[0];
            $i = $k[4];
            // this time, we list only the second division teams
            if ($i->division != $divisions[1])
                continue;

            $count++;
            $leader = $leader ? $leader : $i->team_id;
            $cls = ($count % 2) ? 'oddrow' : 'evenrow';
            $wlt = get_won_loss($i->team_id);
            $gb = get_games_back($leader, $i->team_id);
            $wl_display = ($wlt['tie'] > 0) ? $wlt['won'] . '-' . $wlt['loss'] . '-' . $wlt['tie'] : $wlt['won'] . '-' . $wlt['loss'];
            $rdiff = $wlt['rs'] - $wlt['ra'];

            $div_wlt = get_won_loss($i->team_id, true);
            $div_wl_display = ($div_wlt['tie'] > 0) ? $div_wlt['won'] . '-' . $div_wlt['loss'] . '-' . $div_wlt['tie'] : $div_wlt['won'] . '-' . $div_wlt['loss'];
            $div_winage = number_format(get_win_percent($i->team_id, true), 3);
            if ($div_winage < 1.0)
                $div_winage = substr($div_winage, strpos($div_winage, "."));

            $content .= "<tr>";
            $content .= $printable ? "<td class='{$cls}'>{$i->name}</td> 
				<td class='{$cls}'>&nbsp;</td>
				<td class='{$cls}'>&nbsp;</td>
				<td class='{$cls}'>{$i->name_first} {$i->name_last}</td>
				<td class='{$cls}' {$statcolstyle}>{$wl_display} ({$winage})</td>
				<td class='{$cls}' {$statcolstyle}>{$gb}</td>
				<td class='{$cls}' {$statcolstyle}>{$wlt['rs']}</td>
				<td class='{$cls}' {$statcolstyle}>{$wlt['ra']}</td>
				<td class='{$cls}' {$statcolstyle}>{$rdiff}</td>
				<td class='{$cls}'>{$div_wl_display} ({$div_winage})</td></tr>" :
                    "<td NOWRAP width=60 class='{$cls}'><a title='Games' href='games?teamid={$i->team_id}'><img src='/ness/images/{$i->logo_file}' style='max-height:60px;' /></a></td> 
			     <td NOWRAP width=30 class='{$cls}'><a style='text-decoration:none;' title='Roster' href='players?teamid={$i->team_id}&season={$season}'><img src='/ness/images/player.gif'/></a><br/></td>
				
				<td class='{$cls}' ><a href='javascript:popup(\"{$i->manager_id}\");'>{$i->name_first} {$i->name_last}</a></td>
				<td NOWRAP class='{$cls}'>{$wl_display} ({$winage})</td>
				<td class='{$cls}'>{$gb}</td>
				<td class='{$cls}'>{$wlt['rs']}</td>
				<td class='{$cls}'>{$wlt['ra']}</td>
				<td class='{$cls}'>{$rdiff}</td>
				<td NOWRAP class='{$cls}'>{$div_wl_display} ({$div_winage})</td></tr>";
        }
        $content .= "</tbody></table>";
    }

    // if this season has 3 divisions set, create another table for the third division
    if ($divisions_set && (sizeof($divisions) > 2)) {
        $content .= "<table id='playerlist'>";
        $content .= "<thead><tr>";
        $content .= "<th class='hdrrow'><strong>Division</th>
						<th class='hdrrow' colspan='2'><strong>Team Name</th>
						<th class='hdrrow'>&nbsp;</th>
						<th class='hdrrow'><strong>Manager</th>
						<th class='hdrrow'><strong>W-L</th>
						<th class='hdrrow'><strong>GB</th>
						<th class='hdrrow'><strong>RS</th>
						<th class='hdrrow'><strong>RA</th>
						<th class='hdrrow'><strong>DIFF</th>
						<th class='hdrrow'><strong>DIV WL</th>
						</tr></thead><tbody>";

        $leader = false;
        foreach ($team_info as $k) {
            $winage = $k[0];
            $i = $k[4];
            // this time, we list only the third division teams
            if ($i->division != $divisions[2])
                continue;

            $count++;
            $leader = $leader ? $leader : $i->team_id;
            $cls = ($count % 2) ? 'oddrow' : 'evenrow';
            $wlt = get_won_loss($i->team_id);
            $gb = get_games_back($leader, $i->team_id);
            $wl_display = ($wlt['tie'] > 0) ? $wlt['won'] . '-' . $wlt['loss'] . '-' . $wlt['tie'] : $wlt['won'] . '-' . $wlt['loss'];
            $rdiff = $wlt['rs'] - $wlt['ra'];

            $div_wlt = get_won_loss($i->team_id, true);
            $div_wl_display = ($div_wlt['tie'] > 0) ? $div_wlt['won'] . '-' . $div_wlt['loss'] . '-' . $div_wlt['tie'] : $div_wlt['won'] . '-' . $div_wlt['loss'];
            $div_winage = number_format(get_win_percent($i->team_id, true), 3);
            if ($div_winage < 1.0)
                $div_winage = substr($div_winage, strpos($div_winage, "."));

            $content .= "<tr><td class='{$cls}'>{$i->division}</td>";
            $content .= $printable ? "<td class='{$cls}'>{$i->name}</td> 
				<td class='{$cls}'>&nbsp;</td>
				<td class='{$cls}'>&nbsp;</td>
				<td class='{$cls}'>{$i->name_first} {$i->name_last}</td>
				<td class='{$cls}' {$statcolstyle}>{$wl_display} ({$winage})</td>
				<td class='{$cls}' {$statcolstyle}>{$gb}</td>
				<td class='{$cls}' {$statcolstyle}>{$wlt['rs']}</td>
				<td class='{$cls}' {$statcolstyle}>{$wlt['ra']}</td>
				<td class='{$cls}' {$statcolstyle}>{$rdiff}</td>
				<td class='{$cls}'>{$div_wl_display} ({$div_winage})</td></tr>" :
                    "<td class='{$cls}'><a title='Games' href='games?teamid={$i->team_id}'>{$i->name}</a></td> 
				<td class='{$cls}'><a style='text-decoration:none;' title='Roster' href='fmsl-players?teamid={$i->team_id}&season={$season}'>
				<img style='vertical-align:middle;' src='/ness/images/player.gif'/></a></td>
				<td class='{$cls}'>" . get_thumbnail($i->name, $season) . "</td></td>
				<td class='{$cls}'><a href='javascript:popup(\"{$i->manager_id}\");'>{$i->name_first} {$i->name_last}</a></td>
				<td class='{$cls}'>{$wl_display} ({$winage})</td>
				<td class='{$cls}'>{$gb}</td>
				<td class='{$cls}'>{$wlt['rs']}</td>
				<td class='{$cls}'>{$wlt['ra']}</td>
				<td class='{$cls}'>{$rdiff}</td>
				<td class='{$cls}'>{$div_wl_display} ({$div_winage})</td></tr>";
        }
        $content .= "</tbody></table>";
    }

    $content .= "</div></td></tr></table>";

    $content .= '<script type="text/javascript">function popup(id){var url="/ness/wp-content/themes/ness/player-popup.php?id="+id+"&nav=no";';
    $content .= 'window.open(url,"Homepage","width=665,height=490,resizable=no,status=no,scrollbars=no");}</script>';

    return $content;


}

add_shortcode('schedtablefmsl', 'schedtable_cb_fmsl');

function schedtable_cb_fmsl($atts, $content) {
    global $wpdb;
    //extract( shortcode_atts( array('season' => get_latest_season()), $atts ) );
    extract(shortcode_atts(array('season' => '', 'team' => ''), $atts));
    global $wp_query;

    $season_display = parse_season($season);



    $query = "SELECT g.game_id as gameid,
					ht.name as home,
					vt.name as visitor,
					g.date_time as sched,
					g.field_num as fld,
					g.home_id as homeid,
					g.visitor_id as visid,
					g.home_score as hruns,
					g.visitor_score as vruns,
					g.season as season
				FROM {$wpdb->prefix}fmsl_games g 
				JOIN {$wpdb->prefix}fmsl_teams ht ON ht.team_id=g.home_id 
				JOIN {$wpdb->prefix}fmsl_teams vt ON vt.team_id=g.visitor_id
				WHERE g.season='$season'
				ORDER BY g.date_time";

    $results = $wpdb->get_results($query);
    $teamname = get_team_name_fmsl($team);
    //$season_display .= " - " . $teamname . " &nbsp; " . get_thumbnail($teamname, $season);
    $content = "<link rel='stylesheet' href='http://www.neseniorsoftball.com/ness/wp-content/themes/ness/tableFormat/css/centerStyle.css'><div id='seasontitle'><h3>{$season_display}</h3></div>";

    $content .= "<div id='gametable'><table id='gamelist'>";
    /*
      $content .= "<thead><tr>
      <th class='hdrrow'><strong>Time</th>
      <th class='hdrrow'><strong>Visitor</th>
      <th class='hdrrow'><strong>Home</th>
      <th class='hdrrow'><strong>Field</th>
      <th class='hdrrow'><strong>Score</th></tr></thead><tbody>";
     */
    $count = 0;
    $lastDate = "";

    foreach ($results as $k => $i) {
        $dateStr = mysql2date('D, M d', $i->sched, false);
        if ($lastDate != $dateStr) {
            $content .= "<tr>
					<th class='hdrrow'><strong>$dateStr</th>
					<th class='hdrrow'><strong>Visitor</th>
					<th class='hdrrow'><strong>Home</th>
					<th class='hdrrow'><strong>Field</th>
					<th class='hdrrow'><strong>Score</th></tr></thead><tbody>";
        }
        $lastDate = $dateStr;

        $count++;
        $cls = ($count % 2) ? 'oddrow' : 'evenrow';
        $homecls = $i->homeid == $team ? 'team' : $cls;
        $viscls = $i->visid == $team ? 'team' : $cls;
        $visteam = "<td class='{$viscls}'>{$i->visitor}</td>";
        $hometeam = "<td class='{$homecls}'>{$i->home}</td>";
        $score = get_scores_entry($i, $team, true);
        //$schedule = mysql2date( 'D, M d', $i->sched, false ) . " ";
        $schedule = mysql2date('g:i a', $i->sched, false);
        $content .= "<tr><td class='{$cls}'>{$schedule}</td>{$visteam}{$hometeam}<td class='{$cls}'>{$i->fld}</td>
			<td class='{$cls}'>{$score}</td></tr>";
    }
    $content .= "</tbody></table></div>";

    return $content;
}

add_shortcode('playertableFmsl', 'playertable_cb_fmsl');
function playertable_cb_fmsl($atts, $content) {
    global $wpdb;
    extract(shortcode_atts(array('season' => '', 'style' => 'none', 'printable' => false), $atts));
    global $wp_query;
    if (isset($wp_query->query_vars['season']) && $season == '') {
        $season = $wp_query->query_vars['season'];
    }
    $where = " AND r.season='{$season}' ";
    $teamid = NULL;
    if (isset($wp_query->query_vars['teamid'])) {

        $teamid = $wp_query->query_vars['teamid'];
//        $team_season = get_team_season($teamid);
//        if ($team_season == $season) {
//            $where .= " AND r.team_id='{$teamid}' ";
//        }
    }

//print_r($style);
    $order = $printable ? "ORDER BY r.team_id, p.name_last, p.name_first" :
            "ORDER BY p.name_last, p.name_first";
    $query = "SELECT 
					p.player_id as pid, 
					p.name_last as last,
					p.name_first as first,
					p.date_birth as dob,
					p.size as size,
					p.phone_eve as eve,
					p.phone_day as day,
					p.ok2pub_ph as okph,
					p.email as email,
					p.ok2pub_email as okem,
					p.position as pos,
					p.city as city,
					p.state as st,
					p.name_contact as econtact,
					p.phone_contact as ephone,
					r.team_id as teamid,
					r.mon_games as mon,
					r.wed_games as wed,
					r.number_pref as nbr,
					r.mgr_ok as okmgr,
					r.payment as pymt,
					r.is_new as newbie,
					t.manager_id as mgrid
				FROM {$wpdb->prefix}fmsl_players p 
				JOIN ness_fmsl_registrations r on p.player_id=r.player_id $where
				LEFT JOIN ness_fmsl_teams t on r.team_id=t.team_id 
				$order ";
//print_r($query);
    $results = $wpdb->get_results($query);

    // create another array to sort by team id
    $players = array();
    $n = 0;
    foreach ($results as $k => $i) {
        if (isset($i->teamid)) {
            $tid = $i->teamid;
        } else {
            $tid = 0;
//			$tid = get_last_team($i->pid);
        }
        $players[$n]['teamid'] = $tid;
        $players[$n]['player'] = $i;
        $n++;
    }

//	if ($printable) {
//		array_multisort($players, SORT_ASC);
//	}

    $content = "<link rel='stylesheet' href='http://www.neseniorsoftball.com/ness/wp-content/themes/ness/tableFormat/css/centerStyle.css'><script language='javascript'>function Handle{$season}Change() {
				var thishref = document.location.href;
				if (thishref.indexOf('?')>0) thishref = thishref.split('?')[0];
				var elem = document.getElementById(\"teams_$season\");
				document.location.href= thishref + \"?teamid=\" + elem.value + \"&season={$season}\";}</script>";
    if (!$printable) {
        $content .= "<link rel='stylesheet' href='http://www.neseniorsoftball.com/ness/wp-content/themes/ness/tableFormat/css/centerStyle.css'><link rel='stylesheet' href='http://www.neseniorsoftball.com/ness/wp-content/themes/ness/tableFormat/css/style.css'><table id='playerlist' class='flatTable'>";
        $content .= '<tr class="titleTr"><td>&nbsp;</td>
    <td class="titleTd" colspan="5">Players</td></tr>';
        $content .= "<tr class='headingTr'><td>&nbsp;</td>
					<td>Last Name</td>
					<td>First</td>
					<td>Position</td>
					<td>Team</td>";
    } else {
        $content .= "<table id='playerlist'>";

        $content .= "<thead><tr><th class='nofill'>&nbsp;</th>
                    <th class='hdrrow'>Last Name</th>
                    <th class='hdrrow'>First</th>
                    <th class='hdrrow'>Position</th>
                    <th class='hdrrow'>Team</th>";
    }


    // toAllText() function is declared in nifty.js
    $content .= $printable ? "<th class='hdrrow' style='text-align:center' onclick='toAllText()'>Will Manage?</th>
							 <th class='hdrrow' onclick='toAllText()'>Payment</th>
							 <th class='hdrrow'>Mon</th>
							 <th class='hdrrow'>Wed</th>
							 <th class='hdrrow'>DOB</th>
							 <th class='hdrrow' title='(Effective Age: player age at year end)'>Age</th>
							 <th class='hdrrow'>Size</th>
							 <th class='hdrrow'>Pref. No.s</th>
							 <th class='hdrrow'>City</th>
 							 <th class='hdrrow'>St</th>
 							 <th class='hdrrow'>Email</th>
 							 <th class='hdrrow'>Home</th>
 							 <th class='hdrrow'>Mobile</th>
							 <th class='hdrrow'>Em. Contact</th>
 							 <th class='hdrrow'>Em. Phone</th><th/>" : "";
    $content .= "</tr><tbody>";
    $count = 0;
    $non_players = 0;

    foreach ($players as $k => $i) {
        $player = $i['player'];
        if (isset($teamid) && $teamid != $player->teamid) {
            continue;
        }
        $count++;
        $cls = ($count % 2) ? 'oddrow' : 'evenrow';
        if ($player->mgrid == $player->pid)
            $cls = 'mgrrow';

        $upperPos = strtoupper($player->pos);
        $nbrPref = strtoupper($player->nbr);
        if (strpos($nbrPref, 'MGR') !== false) {
            $upperPos = $nbrPref;
        }
        if (strpos($upperPos, 'MGR') !== false) {
            $non_players++;
        }

        $email = 'not available';
        if ($player->email != NULL) {
            $email = $player->email;
        }

        if (!$player->okem && !isContributor()) {
            $email = '<i>Withheld</i>';
        }


        $phone_day = 'not available';
        if ($player->day != NULL) {
            $phone_day = format_phone($player->day);
        }
        if (!$player->okph && !isContributor()) {
            $phone_day = '<i>Withheld</i>';
        }

        $phone_eve = 'not available';
        if ($player->eve != NULL) {
            $phone_eve = format_phone($player->eve);
        }
        if (!$player->okph && !isContributor()) {
            $phone_eve = '<i>Withheld</i>';
        }

        $phone_econtact = 'not available';
        if ($player->ephone != NULL) {
            $phone_econtact = format_phone($player->ephone);
        }
        if (!$player->okph && !isContributor()) {
            $phone_econtact = '<i>Withheld</i>';
        }

        $team = "";
        if (isset($player->teamid) && ($player->teamid > 0)) {
            $teamname = get_team_name_fmsl($player->teamid);
            $team = "<a href='players?teamid={$player->teamid}&season={$season}'>{$teamname}</a>";
        } else {
            $team = "[ draft ]";
            if ($player->newbie) {
                $team = "[ new player ]";
            }
//			$team = "(".get_team_name(get_last_team($player->pid)).")";
        }

        $age = get_registration_age($player->dob);
        if ($age > 69)
            $content .= "<tr><td class='nofill'>*</td>";
        else
            $content .= "<tr><td class='nofill'>&nbsp;</td>";

        $okmgr = "";
        if ($player->okmgr > 0) {
            $okmgr = "<img src='/ness/images/checkbox.jpg' title='X'/>";
        }

        $p = "";
        if ($printable && isset($player->pymt) && strlen($player->pymt) > 10) {
            $p = "<img src='/ness/images/pp.gif' title='PayPal'/>";
        } elseif ($printable && isset($player->pymt)) {
            $p = $player->pymt;
        }

        $args = "{$player->pid},{$season},{$teamid}";
        $content .= "<td nowrap='nowrap' class='{$cls}'><a href='javascript:popup(\"{$args}\");'>{$player->last}</a></td>
					<td nowrap='nowrap' class='{$cls}'>{$player->first}</td>
					<td nowrap='nowrap' class='{$cls}'>$upperPos</td>
					<td nowrap='nowrap' class='{$cls}'>$team</td>";

        $content .= $printable ? "<td align='center'>{$okmgr}</td>
							 <td >{$p}</td>
							 <td class='{$cls}'>{$player->mon}</td>
							 <td class='{$cls}'>{$player->wed}</td>
							 <td nowrap='nowrap' class='{$cls}'>{$player->dob}</td>
							 <td nowrap='nowrap' class='{$cls}'>{$age}</td>
							 <td nowrap='nowrap' class='{$cls}'>{$player->size}</td>
							 <td nowrap='nowrap' class='{$cls}'>{$nbrPref}</td>
							 <td nowrap='nowrap' class='{$cls}'>{$player->city}</td>
 							 <td nowrap='nowrap' class='{$cls}'>{$player->st}</td>
							 <td nowrap='nowrap' class='{$cls}'>$email</td>
							 <td nowrap='nowrap' class='{$cls}'>$phone_day</td>
							 <td nowrap='nowrap' class='{$cls}'>$phone_eve</td>
							 <td nowrap='nowrap' class='{$cls}'>{$player->econtact}</td>
 							 <td nowrap='nowrap' class='{$cls}'>$phone_econtact</td>" : "";

        $content .= "</tr>";
    }

    $content .= '</tbody></table><link href="http://fonts.googleapis.com/css?family=Lato:100,300,400,700,900" rel="stylesheet" type="text/css">
  <script src="http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

    <script src="http://www.neseniorsoftball.com/ness/wp-content/themes/ness/tableFormat/js/index.js"></script><script type="text/javascript">';

    $content .= 'function popup(args) {var argary = args.split(",");var url="/ness/wp-content/themes/ness/player-popup.php?id="+argary[0]+"&season="+argary[1]+"&team="+argary[2];';

    $content .= 'window.open(url,"Homepage","width=665,height=490,resizable=no,status=no,scrollbars=no");}</script>';

    $teamfilterlist = "Team Filter: <div class='teamselect' id='teamfilter_{$season}'>"
            . get_select_teams_fmsl(array('season' => $season, 'name' => 'teams_' . $season, 'select' => $teamid, 'onchange' => 'Handle' . $season . 'Change();'))
            . "</div>";

    $team_count = count(explode("/option", $teamfilterlist)) - 2;  // how many option elements beyond the empty one
    if ($team_count == 0) {
        $teamfilterlist = "&nbsp;";
    }
    $player_count = $count - $non_players;

    $href = isset($teamid) ? "printplayers?season={$season}&teamid={$teamid}" : "printplayers?season={$season}";
    if (can_update()) {
        $printablelink = $printable ? "" : "<a href='{$href}'>[printable roster]</a>";
    }
    $season_display = $printable ? "<h2>Season: " . parse_season($season) . "</h2>" : "";

    return "<div id='teamdiv_$season' style='display:$style' align='center'>$season_display
		<table style='padding:0;' width='90%'>
		<tr>
			<td align='center' width='20%' style='color:#669;' title='Does not include non-playing managers.'>(Player Count = $player_count)</td>
			<td align='center' width='30%' style='color:#669;'>$teamfilterlist</td>
			<td align='center' width='30%' style='color:#669;'>$printablelink</td>
			<td align='right' width='20%' style='color:#669;font-weight:bold;'>&nbsp;</td>
		</tr></table>" . $content . "</div>";
}

add_shortcode('gametablefmsl', 'gametable_cb_fmsl');

function gametable_cb_fmsl($atts, $content) {
    global $wpdb;
    extract(shortcode_atts(array('season' => '', 'team' => '', 'printable' => false), $atts));

    global $wp_query;
    if (isset($wp_query->query_vars['teamid'])) {
        $team = $wp_query->query_vars['teamid'];
    }
    if (isset($wp_query->query_vars['season'])) {
        $season = $wp_query->query_vars['season'];
    } else if ($season == "") {
        $season = get_latest_season();
    }


    if (isset($wp_query->query_vars['entrygame'])) {
        $gameid = $wp_query->query_vars['entrygame'];
        if ($gameid > 0 && can_update()) {
            $content = get_result_entry_form_fmsl($gameid, $team);
            return $content;
        }
    }

    if (isset($wp_query->query_vars['umpinputs'])) {
        // quotes get escaped for some reason, so unescape them now
        $cleaned = str_replace('\"', '"', $wp_query->query_vars['umpinputs']);
        $cleaned = str_replace("\'", "", $cleaned);
        $umpinputs = json_decode(utf8_encode($cleaned), true);
        //add_umpinputs($umpinputs);		
    }

    if (isset($_GET['updategame'])) {
        $hr = $_GET['updatehruns'];
        $vr = $_GET['updatevruns'];
        $note = $_GET['updatenote'];
        $start = $_GET['updatestart'];
        $inn = $_GET['updateinn'];
        $gameid = $_GET['updategame'];
        do_game_update_fmsl($gameid, $hr, $vr, $note, $start, $inn);
    }

    $season_display = parse_season($season);

    if ($team == '') {

        $args = array('season' => $season, 'name' => 'teamselect', 'div_prefix' => '_');
        $r = shortcode_atts($args, $atts);
        $content = "<div id='seasontitle'><h3>{$season_display}</h3></div>";

        $content .= get_dropdown_teams_fmsl($r);

        //$href = $printable? "play-ball/printgames?teamid=" : "fmsl-games?teamid=";
        $href = "fmsl-games?teamid=";
        $content .= "<script type='text/javascript'>
			function go(){var drpdwn = document.getElementById('teamselect');window.location.href=\"{$href}\"+drpdwn.value;
			}</script>";

        $content .= "<a href='#' onclick=\"go();\" >Go</a>";
        return $content;
    } else if ($team == 'all') {
        $season_display = parse_season($season);
        $where = " WHERE g.season='$season' ";
    } else {

        $teaminfo = get_team_fmsl($team);
        $season_display = parse_season($teaminfo['season']);
        $season = $teaminfo['season'];
        $where = " WHERE (ht.team_id='$team' OR vt.team_id='$team') ";
    }

    $query = "SELECT g.game_id as gameid,
					ht.name as home,
					vt.name as visitor,
					g.date_time as sched,
					g.field_num as fld,
					g.home_id as homeid,
					g.visitor_id as visid,
					ht.logo_file as homelogo,
					vt.logo_file as vislogo,
					g.home_score as hruns,
					g.visitor_score as vruns,
					g.comment as note,
					g.season as season,
					g.is_cancelled as cancelled
				FROM {$wpdb->prefix}fmsl_games g 
				LEFT JOIN {$wpdb->prefix}fmsl_teams ht ON ht.team_id=g.home_id 
				LEFT JOIN {$wpdb->prefix}fmsl_teams vt ON vt.team_id=g.visitor_id
				$where ORDER BY g.date_time";

    $results = $wpdb->get_results($query);
    if ($team != 'all') {
        $teamname = get_team_name_fmsl($team);
        $season_display .= " - " . $teamname . " &nbsp; " . get_thumbnail($teamname, $season);
    } else {
        $seasonparm = "&season=$season";
    }
    $content = "<div id='seasontitle'><h3>{$season_display}</h3></div>";

    if ($printable) {
        $content .= "<div id='gametable'><table id='gamelist'>";
        $umpheader = '';
    } else {
        $content .= "<div id='gametable'><table id='gamelist'>";
        //$content .= "<div id='gametable'><a href='play-ball/printgames?teamid={$team}{$seasonparm}'>[printable]</a><table id='gamelist'>";
//  commented out when not rating umps - Dave Janda doesn't want it starting 2012
//		if (can_update()){
//			$umpheader = '(umps)';
//		}
    }

    $content .= "<thead><tr>
					<th class='hdrrow'><strong>When</th>
					<th class='hdrrow'><strong>Visitor</th>
					<th class='hdrrow'><strong>Home</th>
					<th class='hdrrow'><strong>Field</th>
					<th class='hdrrow'><strong>Score</th>
					
					<th class='nofill' style='font-weight:normal'>$umpheader</th>
					</tr></thead><tbody>";
    $count = 0;
    foreach ($results as $k => $i) {
        $count++;
        $cls = ($count % 2) ? 'oddrow' : 'evenrow';
        $homecls = $i->homeid == $team ? 'team' : $cls;
        $viscls = $i->visid == $team ? 'team' : $cls;

        if (($i->homeid > 0) && file_exists(ABSPATH . 'images/' . $i->homelogo) && !$printable)
            $hometeam = "<td class='{$homecls}'><a href='games?teamid={$i->homeid}'>
				<img title='{$i->home}' src='/ness/images/{$i->homelogo}' style='max-height:65px;' /></a></td>";
        elseif (is_null($i->home))
            $hometeam = "<td class='{$homecls}'>BYE</td>";
        else
            $hometeam = "<td class='{$homecls}'><a href='games?teamid={$i->homeid}'><b>{$i->home}</b></a></td>";

        if (($i->visid > 0) && file_exists(ABSPATH . 'images/' . $i->vislogo) && !$printable)
            $visteam = "<td class='{$viscls}'><a href='games?teamid={$i->visid}'>
				<img title='{$i->visitor}' src='/ness/images/{$i->vislogo}' style='max-height:65px;' /></a></td>";
        elseif (is_null($i->visitor))
            $visteam = "<td class='{$viscls}'>BYE</td>";
        else
            $visteam = "<td class='{$viscls}'><a href='games?teamid={$i->visid}'><b>{$i->visitor}</b></a></td>";

        $score = get_scores_entry_fmsl($i, $team, $printable);
        $notes = get_notes_entry_fmsl($i, $team, $printable);


//  commented out when not rating umps - Dave Janda doesn't want it starting 2012
//		$umplink = get_ump_rating_entry($i, $printable);
        $umplink = "";

        $schedule = mysql2date('D, M d', $i->sched, false) . " ";
        $schedule .= mysql2date('g:i a', $i->sched, false);
        $smallcls = $cls . 'sm';
        $content .= "<tr><td class='{$cls}'>{$schedule}</td>{$visteam}{$hometeam}<td class='{$cls}'>{$i->fld}</td>
<td class='{$cls}'>{$score}</td>
			<td class='nofillsm'>{$umplink}</td>
			</tr>";
    }
    $content .= "</tbody></table></div>";

    $content .= '<script type="text/javascript">';
    $content .= 'function popupRating(gid) {var url="/ness/wp-content/themes/ness/ump-rating-popup.php?gameid="+gid+"&teamid=' . $team . '";';
    $content .= 'window.open(url,"Homepage","width=665,height=490,resizable=no,status=no,scrollbars=no");}</script>';

    return $content;
}
?>