<?php

// Support for localization
load_theme_textdomain('travelogue', get_template_directory() . '/languages');
date_default_timezone_set("America/Chicago");

if (file_exists(ABSPATH . 'wp-content/themes/ness/admin-functions.php'))
    include( ABSPATH . 'wp-content/themes/ness/admin-functions.php' );

if (file_exists(ABSPATH . 'db-admin/functions.php'))
    include( ABSPATH . 'db-admin/functions.php' );

// The New Dynamic Sidebar
if (function_exists('register_sidebar'))
    register_sidebar(array(
        'name' => 'Main Sidebar (Left)',
        'before_widget' => '<div class="boxhead_cont">',
        'after_widget' => '</div></div>',
        'before_title' => '<div class="boxhead"><h3>',
        'after_title' => '</h3></div>
			</div>
			<div class="boxbody_cont">
				<div class="boxbody">',
    ));

if (function_exists('register_sidebar'))
    register_sidebar(array(
        'name' => 'Mini Sidebar (Right)',
        'before_widget' => '<div class="mini_sidebar_widget_cont">',
        'after_widget' => '</div>',
        'before_title' => '<div><span class="mini_title">',
        'after_title' => '</span></div>',
    ));

if (function_exists('register_sidebar'))
    register_sidebar(array(
        'name' => 'Menu Sidebar (Left)',
        'before_widget' => '<div class="boxhead_cont">',
        'after_widget' => '</div></div>',
        'before_title' => '<div class="boxhead"><h3>',
        'after_title' => '</h3></div>
			</div>
			<div class="boxbody_cont">
				<div class="boxbody">',
    ));

/* Test to determine if a particular sidebar has widgets or not, to output the layer container. */

function is_sidebar_active($index = 1) {
    $sidebars = wp_get_sidebars_widgets();
    $key = (string) 'sidebar-' . $index;

    return (isset($sidebars[$key]));
}

function format_phone($phone) {
    $phone = preg_replace("/[^0-9]/", "", $phone);
    $formatted = "";
    if (strlen($phone) == 7)
        $formatted = preg_replace("/([0-9]{3})([0-9]{4})/", "$1-$2", $phone);
    elseif (strlen($phone) == 10)
        $formatted = preg_replace("/([0-9]{3})([0-9]{3})([0-9]{4})/", "($1) $2-$3", $phone);
    else
        $formatted = $phone;

    // antispambot() encodes the email address to fool bots ...
    return antispambot($formatted);
}

add_shortcode('tabledump', 'tabledump_cb');
function tabledump_cb($atts, $content) {
    global $wpdb;
    extract(shortcode_atts(array('table' => '', 'orderby' => '', 'season' => '', 'printable' => true), $atts));
    $user = wp_get_current_user();
    if (isset($user) && $user->id > 0 && current_user_can('edit_pages')) {
        if ($season == '') {
            $query = "SELECT * FROM {$wpdb->prefix}{$table} ORDER BY {$orderby}";
        } else {
            $query = "SELECT * FROM {$wpdb->prefix}{$table} WHERE season='{$season}' ORDER BY {$orderby}";
        }
        $result = mysql_query($query);
        $fields_num = mysql_num_fields($result);
        $content .= "<h1>Database Table: {$table}</h1>";
        $content .= "<table border='1'><tr>";

        $booleans = array();

        // printing table headers
        for ($i = 0; $i < $fields_num; $i++) {
            $field = mysql_fetch_field($result);
            $content .= "<td>{$field->name}</td>";
            if (strpos($field->name, 'ok') !== false) {
                $booleans[] = $i;
            }
            if (strpos($field->name, 'is_') !== false) {
                $booleans[] = $i;
            }
        }
        $content .= "</tr>\n";
        // printing table rows
        while ($row = mysql_fetch_row($result)) {
            $content .= "<tr>";
            foreach ($row as $i => $cell) {
                if (in_array($i, $booleans)) {
                    if ($cell === '1') {
                        $value = "yes";
                    } else {
                        $value = "no";
                    }
                } else {
                    $value = $cell;
                }
                $content .= "<td>$value</td>";
            }
            $content .= "</tr>\n";
        }
        $content .= "</table>";
    } else {
        $content .= "<h1>You are not authorized to view this page!</h1>";
    }
    return $content;
}

add_shortcode('playerdump', 'playerdump_cb');
function playerdump_cb($atts, $content) {
    global $wpdb;
    extract(shortcode_atts(array('season' => '', 'printable' => true), $atts));
    $user = wp_get_current_user();
    if (isset($user) && $user->id > 0 && current_user_can('edit_pages')) {
        $order = "ORDER BY p.name_last, p.name_first";
        $query = "SELECT 
					p.player_id as pid, 
					p.name_last as last,
					p.name_first as first,
					p.date_birth as dob,
					p.phone_eve as eve,
					p.phone_day as day,
					p.ok2pub_ph as okph,
					p.email as email,
					p.ok2pub_email as okemail,
					p.position as pos,
					p.addr1 as address1,
					p.addr2 as address2,
					p.city as city,
					p.state as st,
					p.postal as zip,
					p.name_contact as econtact,
					p.phone_contact as ephone,
					p.size as size,
					r.mon_games as mon,
					r.wed_games as wed,
					r.number_pref as nbr,
					r.mgr_ok as okmgr,
					r.payment as pymt,
					r.is_new as isnew,
					r.season as season
				FROM {$wpdb->prefix}players p 
				JOIN {$wpdb->prefix}registrations r on p.player_id=r.player_id WHERE r.season='{$season}' 
				$order ";

        $result = mysql_query($query);

        $fields_num = mysql_num_fields($result);
        $content .= "<h1>Registrations: </h1>(new players highlighted)";
        $content .= "<table border='1'><tr>";

        $booleans = array();
        $newcell = 0;

        // printing table headers
        for ($i = 0; $i < $fields_num; $i++) {
            $field = mysql_fetch_field($result);
            $content .= "<td>{$field->name}</td>";
            if (strpos($field->name, 'ok') !== false) {
                $booleans[] = $i;
            }
            if (strpos($field->name, 'is') === 0) {
                $booleans[] = $i;
                $newcell = $i;
            }
        }
        $content .= "</tr>\n";
        // printing table rows
        while ($row = mysql_fetch_row($result)) {
            if ($row[$newcell]) {
                $content .= "<tr style='background-color:yellow;'>";
            } else {
                $content .= "<tr>";
            }

            foreach ($row as $i => $cell) {
                if (in_array($i, $booleans)) {
                    if ($cell === '1') {
                        $value = "yes";
                    } else {
                        $value = "no";
                    }
                } else {
                    $value = $cell;
                }
                $content .= "<td>$value</td>";
            }
            $content .= "</tr>\n";
        }
        $content .= "</table>";
    } else {
        $content .= "<h1>You are not authorized to view this page!</h1>";
    }
    return $content;
}

add_shortcode('playertable', 'playertable_cb');
function playertable_cb($atts, $content) {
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
        $team_season = get_team_season($teamid);
        if ($team_season == $season) {
            $where .= " AND r.team_id='{$teamid}' ";
        }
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
					p.number_pref as nbr,
					r.team_id as teamid,
					r.mon_games as mon,
					r.wed_games as wed,
					r.mgr_ok as okmgr,
					r.payment as pymt,
					r.is_new as newbie,
					t.manager_id as mgrid
				FROM {$wpdb->prefix}players p 
				JOIN ness_registrations r on p.player_id=r.player_id $where
				LEFT JOIN ness_teams t on r.team_id=t.team_id 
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
        $content .= '<tr class="titleTr"><td>&nbsp;</td><td class="titleTd" colspan="5">Players</td></tr>';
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
            $teamname = get_team_name($player->teamid);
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
            . get_select_teams(array('season' => $season, 'name' => 'teams_' . $season, 'select' => $teamid, 'onchange' => 'Handle' . $season . 'Change();'))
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
			<td align='right' width='20%' style='color:#669;font-weight:bold;'>* 'Miken' Club members (Rule V.1 eligible)</td>
		</tr></table>" . $content . "</div>";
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
        $team_season = get_team_season($teamid);
        if ($team_season == $season) {
            $where .= " AND r.team_id='{$teamid}' ";
        }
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

//calculate years of age
function get_age($dob) {
    if ($dob > 0) {
        $ageparts = explode("-", $dob);
        $age = date("Y-m-d") - $dob;
        return (date("nd") < $ageparts[1] . str_pad($ageparts[2], 2, '0', STR_PAD_LEFT)) ? $age -= 1 : $age;
    } else
        return 0;
}

function get_registration_age($dob) {
    if ($dob > 0) {
        $ageparts = explode("-", $dob);
        return date('Y') - $ageparts[0];
    } else
        return 0;
}

add_shortcode('teamtable', 'teamtable_cb');
function teamtable_cb($atts, $content) {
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
				FROM {$wpdb->prefix}teams t LEFT JOIN ness_players p on t.manager_id=p.player_id 
				WHERE t.season='$season'
				ORDER BY t.division, t.name");
    $games_started = false;
    $divisions_set = false;
    $divisions = array();
    $team_info = array();
    foreach ($results as $k => $i) {
        $winage = number_format(get_win_percent($i->team_id), 3);
        $wl = get_won_loss($i->team_id);
        $divwl = get_won_loss($i->team_id, true);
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

    $content .= "<table id='playerlist' class='centerTable'><thead><tr><td colspan=9><img src='/ness/images/americanLeagueHeader.png'></td></tr><tr>";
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

        $wlt = get_won_loss($i->team_id);
        $gb = get_games_back($leader, $i->team_id);
        $wl_display = ($wlt['tie'] > 0) ? $wlt['won'] . '-' . $wlt['loss'] . '-' . $wlt['tie'] : $wlt['won'] . '-' . $wlt['loss'];
        $rdiff = $wlt['rs'] - $wlt['ra'];

        if ($divisions_set) {
            $div_wlt = get_won_loss($i->team_id, true);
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
                "<td NOWRAP width=60 class='{$cls}'><a title='Games' href='games?teamid={$i->team_id}'><img src='/ness/images/{$i->logo_file}' style='max-height:60px;' /></a></td> 
			<td NOWRAP width=30 class='{$cls}'><a style='text-decoration:none;' title='Roster' href='players?teamid={$i->team_id}&season={$season}'><img src='/ness/images/player.gif'/></a><br/></td>
			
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
				<td class='{$cls}'><a style='text-decoration:none;' title='Roster' href='players?teamid={$i->team_id}&season={$season}'>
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

add_shortcode('sdrop', 'sdrop_cb');
function sdrop_cb($atts, $content) {
    $selected = NULL;
    // get arguments array and extract them
    $args = array('order' => SORT_DESC,
        'tab_index' => 0,
        'name' => 'seasons',
        'id' => '',
        'class' => 'postform',
        'hide_divs' => false);
    $r = shortcode_atts($args, $atts);
    global $wp_query;
    if (isset($wp_query->query_vars['season'])) {
        $selected = $wp_query->query_vars['season'];
    }
    $content .= get_dropdown_seasons($r, $selected);
    return $content;
}

add_shortcode('playercounts', 'playercounts_cb');
function playercounts_cb() {
    global $wpdb;
    $query = "SELECT DISTINCT S.season, C.cnt FROM {$wpdb->prefix}registrations S
              INNER JOIN (SELECT season, COUNT( player_id ) AS cnt FROM {$wpdb->prefix}registrations GROUP BY season) C ON S.season = C.season";
    $swhere = " WHERE S.season LIKE  '%S' ORDER BY S.season";
    $fwhere = " WHERE S.season LIKE  '%F' ORDER BY S.season";
    $sresults = $wpdb->get_results($query . $swhere);
    $fresults = $wpdb->get_results($query . $fwhere);

    $content = "<div style='text-align:center;'>
<span style='vertical-align:top'>Player Counts (sum/fall)</span><br>
<canvas id='playerChart' width='180' height='120'></canvas>\n";

    $content .= "<script type='text/javascript' src='" . get_option('siteurl') . "/include/Chart.min.js'></script>
	<script type='text/javascript'>
    // Get the context of the canvas element we want to select
	var ctx = document.getElementById('playerChart').getContext('2d');
	var data = {labels: [";
    foreach ($sresults as $k => $i) {
        $content .= "'" . substr($i->season, 0, 4) . "'";
        if ($i->season != "2016S") {
            $content .= ",";
        }
    }
    $content .= "], datasets: [
        {
            label: 'Summer',
            fillColor: 'rgba(150,200,255,0.5)',
            strokeColor: 'rgba(180,180,180,1)',
            highlightStroke: 'rgba(255,220,0,1)',
            data: [";
    foreach ($sresults as $k => $i) {
        $content .= "'{$i->cnt}'";
        if ($i->season != "2016S") {
            $content .= ",";
        }
    }
    $content .= "] }, {
            label: 'Fall',
            fillColor: 'rgba(40,140,255,0.5)',
            strokeColor: 'rgba(180,180,180,1)',
            highlightStroke: 'rgba(255,220,0,1)',
            data: [";
    foreach ($fresults as $k => $i) {
        if ($i->season == "2010F") {
            
        } else {
            $content .= "'{$i->cnt}'";
            if ($i->season != "2015F") {
                $content .= ",";
            }
        }
    }
    $content .= "] } ] };
	var myNewChart = new Chart(ctx).Bar(data); \n";
    $content .= "</script></div>\n";
    return $content;
}


add_shortcode('schedtable', 'schedtable_cb');
function schedtable_cb($atts, $content) {
    global $wpdb;
    extract(shortcode_atts(array('season' => get_latest_season()), $atts));
    global $wp_query;
    if (isset($wp_query->query_vars['teamid'])) {
        $team = $wp_query->query_vars['teamid'];
    }
    $season_display = parse_season($season);
    if ($team == '') {
        
    } else {
        $teaminfo = get_team($team);
        $season_display = parse_season($teaminfo['season']);
        $season = $teaminfo['season'];
    }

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
				FROM {$wpdb->prefix}games g 
				JOIN {$wpdb->prefix}teams ht ON ht.team_id=g.home_id 
				JOIN {$wpdb->prefix}teams vt ON vt.team_id=g.visitor_id
				WHERE (ht.team_id='$team' OR vt.team_id='$team')
				ORDER BY g.date_time";

    $results = $wpdb->get_results($query);
    $teamname = get_team_name($team);
    $season_display .= " - " . $teamname . " &nbsp; " . get_thumbnail($teamname, $season);
    $content = "<link rel='stylesheet' href='http://www.neseniorsoftball.com/ness/wp-content/themes/ness/tableFormat/css/centerStyle.css'><div id='seasontitle'><h3>{$season_display}</h3></div>";

    $content .= "<div id='gametable'><table id='gamelist'>";
    $content .= "<thead><tr>
					<th class='hdrrow'><strong>When</th>
					<th class='hdrrow'><strong>Visitor</th>
					<th class='hdrrow'><strong>Home</th>
					<th class='hdrrow'><strong>Field</th>
					<th class='hdrrow'><strong>Score</th></tr></thead><tbody>";
    $count = 0;
    foreach ($results as $k => $i) {
        $count++;
        $cls = ($count % 2) ? 'oddrow' : 'evenrow';
        $homecls = $i->homeid == $team ? 'team' : $cls;
        $viscls = $i->visid == $team ? 'team' : $cls;
        $visteam = "<td class='{$viscls}'>{$i->visitor}</td>";
        $hometeam = "<td class='{$homecls}'>{$i->home}</td>";
        $score = get_scores_entry($i, $team, true);
        $schedule = mysql2date('D, M d', $i->sched, false) . " ";
        $schedule .= mysql2date('g:i a', $i->sched, false);
        $content .= "<tr><td class='{$cls}'>{$schedule}</td>{$visteam}{$hometeam}<td class='{$cls}'>{$i->fld}</td>
			<td class='{$cls}'>{$score}</td><</tr>";
    }
    $content .= "</tbody></table></div>";

    return $content;
}

add_shortcode('umptable', 'umptable_cb');
function umptable_cb($atts, $content) {
    global $wpdb;
    extract(shortcode_atts(array('season' => get_latest_season()), $atts));

    global $wp_query;
    if (isset($wp_query->query_vars['umpinputs'])) {
        // quotes get escaped for some reason, so unescape them now
        $cleaned = str_replace('\"', '"', $wp_query->query_vars['umpinputs']);
        $cleaned = str_replace("\'", "", $cleaned);
        $umpinputs = json_decode(utf8_encode($cleaned), true);
        add_new_umpire($umpinputs);
    }

    $where = " WHERE r.season='$season' ";

    $results = $wpdb->get_results("SELECT 
					u.id as umpid, 
					u.name_last as last,
					u.name_first as first,
					u.dob as dob,
					u.city as city,
					u.state as st,
					u.email as email,
					u.ok2pub_email as okemail,
					u.phone_eve as ph,
					u.ok2pub_ph as okph,
					u.exp_asa as asa,
					u.exp_nss as nss,
					u.exp_nhcs as nhcs,
					u.exp_usssa as usssa,
					r.number_pref as number
				FROM {$wpdb->prefix}umpires u 
				JOIN ness_registrations r on u.id=r.ump_id 
				$where ORDER BY cast(r.number_pref as unsigned)");

    $content = "<script language='javascript'>function HandleChange() {
				var thishref = document.location.href;
				if (thishref.indexOf('?')>0) thishref = thishref.split('?')[0];
				var elem = document.getElementById(\"teams\");
				document.location.href= thishref + \"?teamid=\" + elem.value + \"&season={$season}\";}</script>";

    $content .= '<table id="playerlist">';
    $content .= "<thead>
					<tr><th class='hdrrow'>No.</th>
					<th class='hdrrow'>Name</th>
					<th class='hdrrow'>Email</th>
					<th class='hdrrow'>Phone</th>
				</tr></thead><tbody>";
    $count = 0;
    foreach ($results as $k => $i) {
        $count++;
        $cls = ($count % 2) ? 'oddrow' : 'evenrow';
        $name = $i->first . ' ' . $i->last;
        $phone = 'not available';
        if ($i->okph && $i->ph != NULL) {
            $phone = format_phone($i->ph);
        } elseif (!$i->okph) {
            $phone = '<i>Withheld</i>';
        }
        $email = 'not available';
        if ($i->okemail && $i->email != NULL) {
            $email = $i->email;
        } elseif (!$i->okemail) {
            $email = '<i>Withheld</i>';
        }

        $home = $i->city . ', ' . $i->st;
        $age = get_age($i->dob);

        $args = "{$i->umpid},{$season}";
        $namelink = "<a href='javascript:popup(\"{$args}\");'>{$name}</a>";
        $content .= "<tr><td class='{$cls}'>{$i->number}</td>
			<td class='{$cls}'>$namelink</td>
			<td class='{$cls}'>$email</td>
			<td class='{$cls}'>$phone</td>
			</tr>";
    }


    $addump = get_addump_entry($season);
    $content .= "</tbody></table><div id='addumplink'>{$addump}</div>";
    $content .= '<script type="text/javascript">';
    $content .= 'function popup(args) {var argary = args.split(",");var url="/ness/wp-content/themes/ness/ump-popup.php?id="+argary[0]+"&season="+argary[1];';
    $content .= 'window.open(url,"Homepage","width=333,height=490,resizable=no,status=no,scrollbars=no");}';
    $content .= 'function popupNew(s) {var url="/ness/wp-content/themes/ness/newumpire-popup.php";var param=s!=null?"?season="+s:"";';
    $content .= 'window.open(url+param,"Homepage","width=665,height=490,resizable=no,status=no,scrollbars=no");}</script>';

    return "<div id='umpdiv_$season' align='center'>$content</div>";
}

add_shortcode('umpratingstable', 'umpratingstable_cb');
function umpratingstable_cb($atts, $content) {
    global $wpdb;
    extract(shortcode_atts(array('season' => get_latest_season()), $atts));
    $user = wp_get_current_user();
    if (isset($user) && $user->id > 0) {
        $where = " WHERE ur.season='$season'";
        $results = $wpdb->get_results("SELECT *	FROM {$wpdb->prefix}ump_ratings ur JOIN {$wpdb->prefix}games g on ur.game_id=g.game_id
					$where ORDER BY ur.ump_id, ur.game_id");

        $content = '<table id="ratingschart">';
        $content .= "<thead>
						<tr><th class='hdrrow'>No.</th>
						<th class='hdrrow'>Game</th>
						<th class='hdrrow'>Manager</th>
						<th class='hdrrow'>Timeliness</th>
						<th class='hdrrow'>Knowledge</th>
						<th class='hdrrow'>Judgement</th>
						<th class='hdrrow'>Hustle</th>
						<th class='hdrrow'>Relations</th>
						<th class='hdrrow'>Other</th>
						<th class='hdrrow'>Comments</th>
						</tr></thead><tbody>";
        foreach ($results as $k => $i) {
            $clss = 'rowsm';
            $clsc = 'rowsmcenter';
            $num = $i->ump_id;
            $date = format_date($i->date_time, 'n/j g:i');
            $comments = htmlspecialchars_decode(html_entity_decode($i->comments));
            $content .= "<tr valign='top' style='padding:2;height:12px'>
				<td class='{$clsc}'>$num</td>
				<td nowrap='nowrap' class='{$clss}'>$date</td>
				<td nowrap='nowrap' class='{$clss}'>$i->rater_name</td>
				<td class='{$clsc}'>$i->rating_time</td>
				<td class='{$clsc}'>$i->rating_know</td>
				<td class='{$clsc}'>$i->rating_judge</td>
				<td class='{$clsc}'>$i->rating_hustle</td>
				<td class='{$clsc}'>$i->rating_relate</td>
				<td class='{$clsc}'>$i->rating_other</td>
				<td class='{$clss}' style='width:350px'>$comments</td>
				</tr>";
        }
        $content .= "</tbody></table>";
        return "<div id='umprtgtbldiv_$season' align='center'>$content</div>";
    } else {
        return "";
    }
}

function is_missing($ump_rating, $team_id) {
    $mgr = get_team_mgr_lname($team_id);
    $rater = $ump_rating->rater_name;
    return (strpos($rater, $mgr) === false);
}

add_shortcode('umpratingsmissingtable', 'umpratingsmissingtable_cb');
function umpratingsmissingtable_cb($atts, $content) {
    global $wpdb;
    extract(shortcode_atts(array('season' => get_latest_season()), $atts));
    $user = wp_get_current_user();
    if (isset($user) && $user->id > 0) {
        $missings = array();
        $games = get_past_games($season);
        foreach ($games as $k => $i) {
            if (($i->home_score + $i->visitor_score) > 0) {
                $ump_ratings = get_umpire_ratings($i->game_id);
                if (count($ump_ratings) == 0) {
                    $missings[] = array('game' => $i, 'team' => $i->home_id);
                    $missings[] = array('game' => $i, 'team' => $i->visitor_id);
                } elseif (count($ump_ratings) == 1) {
                    if (is_missing($ump_ratings[0], $i->home_id)) {
                        $missings[] = array('game' => $i, 'team' => $i->home_id);
                    }
                    if (is_missing($ump_ratings[0], $i->visitor_id)) {
                        $missings[] = array('game' => $i, 'team' => $i->visitor_id);
                    }
                }
            }
        }

        $content = '<table id="ratingschart">';
        $content .= "<thead>
						<th class='hdrrow'>Game</th>
						<th class='hdrrow'>Umpire</th>
						<th class='hdrrow'>Manager Team</th>
						</tr></thead><tbody>";
        foreach ($missings as $i) {
            $clss = 'rowsm';
            $game = $i['game'];

            $game_date = format_date($game->date_time, 'n/j g:i');
            $umpire_name = get_umpire_name_from_id($game->umpire_id);
            $team_name = get_team_name($i['team']);

            $content .= "<tr valign='top' style='padding:2;height:12px'>
				<td nowrap='nowrap' class='{$clss}'>$game_date</td>
				<td nowrap='nowrap' class='{$clss}'>$umpire_name</td>
				<td nowrap='nowrap' class='{$clss}'>$team_name</td>
				</tr>";
        }
        $content .= "</tbody></table>";
        return "<div id='umprtgmisstbldiv_$season' align='center'>$content</div>";
    } else {
        return "";
    }
}

add_shortcode('umpratings', 'umpratings_cb');
function umpratings_cb($atts, $content) {
    global $wpdb;
    extract(shortcode_atts(array('season' => get_latest_season()), $atts));

    $where = " WHERE ur.season='$season'";
    $results = $wpdb->get_results("SELECT 
					ur.ump_id as umpid, 
					ur.ump_name as name,
					ur.game_id as game,
					ur.rating_time as rt,
					ur.rating_know as rk,
					ur.rating_judge as rj,
					ur.rating_hustle as rh,
					ur.rating_relate as rr
				FROM {$wpdb->prefix}ump_ratings ur 
				$where ORDER BY ur.ump_id");

    $ratings = array();
    foreach ($results as $k => $i) {
        //we'll add to the counter only for non-zero entries	
        $cntrt = $i->rt > 0 ? 1 : 0;
        $cntrk = $i->rk > 0 ? 1 : 0;
        $cntrj = $i->rj > 0 ? 1 : 0;
        $cntrh = $i->rh > 0 ? 1 : 0;
        $cntrr = $i->rr > 0 ? 1 : 0;

        // first entry for this umpire, so create a new record
        if (!isset($ratings[$i->umpid])) {
            $name = isset($i->name) && (strlen($i->name) > 1) ? $i->name : get_umpire_name($i->umpid, $season);
            $cntrt = $i->rt > 0 ? 1 : 0;
            $cntrk = $i->rk > 0 ? 1 : 0;
            $cntrj = $i->rj > 0 ? 1 : 0;
            $cntrh = $i->rh > 0 ? 1 : 0;
            $cntrr = $i->rr > 0 ? 1 : 0;
            $ratings[$i->umpid] = array(
                'countrt' => $cntrt, 'rt' => $i->rt,
                'countrk' => $cntrk, 'rk' => $i->rk,
                'countrj' => $cntrj, 'rj' => $i->rj,
                'countrh' => $cntrh, 'rh' => $i->rh,
                'countrr' => $cntrr, 'rr' => $i->rr,
                'name' => $name);
        } else {
            $ratings[$i->umpid]['rt'] += $i->rt;
            $ratings[$i->umpid]['countrt'] += $cntrt;
            $ratings[$i->umpid]['rk'] += $i->rk;
            $ratings[$i->umpid]['countrk'] += $cntrk;
            $ratings[$i->umpid]['rj'] += $i->rj;
            $ratings[$i->umpid]['countrj'] += $cntrj;
            $ratings[$i->umpid]['rh'] += $i->rh;
            $ratings[$i->umpid]['countrh'] += $cntrh;
            $ratings[$i->umpid]['rr'] += $i->rr;
            $ratings[$i->umpid]['countrr'] += $cntrr;
        }
    }

    $content = '<table id="barchart">';
    $content .= "<thead><tr><th colspan='3'>&nbsp;</th>
					<th class='prehdrrow' colspan='5'>Average Manager Rating (5.0 scale)</th></tr>
					<tr><th class='hdrrow'>No.</th>
					<th nowrap='nowrap' class='hdrrow'>Name</th>
					<th nowrap='nowrap' class='hdrrow'># Ratings</th>
					<th nowrap='nowrap' class='hdrrow'>Timeliness</th>
					<th nowrap='nowrap' class='hdrrow'>Knowledge</th>
					<th nowrap='nowrap' class='hdrrow'>Judgement</th>
					<th nowrap='nowrap' class='hdrrow'>Hustle</th>
					<th nowrap='nowrap' class='hdrrow'>Relations</th></tr></thead><tbody>";
    $count = 0;
    foreach ($ratings as $k => $umpratings) {
        $count++;
        $cls = ($count % 2) ? 'oddrow' : 'evenrow';
        $clsc = ($count % 2) ? 'oddrowcenter' : 'evenrowcenter';
        $clss = ($count % 2) ? 'oddrowsm' : 'evenrowsm';
        $name = $umpratings['name'];
        $rt = number_format(round($umpratings['rt'] / $umpratings['countrt'], 1), 1);
        $rk = number_format(round($umpratings['rk'] / $umpratings['countrk'], 1), 1);
        $rj = number_format(round($umpratings['rj'] / $umpratings['countrj'], 1), 1);
        $rh = number_format(round($umpratings['rh'] / $umpratings['countrh'], 1), 1);
        $rr = number_format(round($umpratings['rr'] / $umpratings['countrr'], 1), 1);

        $content .= "<tr style='padding:0;height:12px'><td class='{$cls}'>$k</td><td nowrap='nowrap' class='{$cls}'>$name</td><td class='{$clsc}'>$games</td>
			<td class='{$clss}'><table style='padding:0;height:11px'><tr><td width='5px'>$rt</td><td><div id='chartbar_{$rt}'/></td></tr></table></td>
			<td class='{$clss}'><table style='padding:0;height:11px'><tr><td width='5px'>$rk</td><td><div id='chartbar_{$rk}'/></td></tr></table></td>
			<td class='{$clss}'><table style='padding:0;height:11px'><tr><td width='5px'>$rj</td><td><div id='chartbar_{$rj}'/></td></tr></table></td>
			<td class='{$clss}'><table style='padding:0;height:11px'><tr><td width='5px'>$rh</td><td><div id='chartbar_{$rh}'/></td></tr></table></td>
			<td class='{$clss}'><table style='padding:0;height:11px'><tr><td width='5px'>$rr</td><td><div id='chartbar_{$rr}'/></td></tr></table></td></tr>";
    }
    $content .= "</tbody></table>";
    return "<div id='umprtgdiv_$season' align='center'>$content</div>
		<script type='text/javascript'>function drawbars(scale){var divs = document.getElementById('umprtgdiv_$season').getElementsByTagName('div');var maxwidth = 60;for (i=0;i< divs.length;i++) {if (divs[i].id.indexOf('chartbar_')===0){var bar = divs[i];var value = bar.id.match(/\d\.?\d?$/);var barwidth = (value/scale)*maxwidth;bar.style.width = barwidth + 'px';bar.style.height = '10px';bar.style.backgroundColor = 'blue';bar.style.fontSize = '6px';bar.value = value;}}}
		drawbars(5.0);</script>";
}

add_shortcode('umpsched', 'umpsched_cb');
function umpsched_cb($atts, $content) {
    global $wpdb;
    extract(shortcode_atts(array('season' => get_latest_season()), $atts));

    $where = " WHERE g.season='$season' ";

    $results = $wpdb->get_results("SELECT DISTINCT DATE(g.date_time) as date, g.field_num as fld,
									g.season, u.name_first as fname, u.name_last as lname
									FROM {$wpdb->prefix}games g JOIN {$wpdb->prefix}umpires u on u.id=g.umpire_id 
									$where ORDER BY g.date_time, g.field_num");

    $last_date = '';
    $last_field = '';
    $tablecontent = '';
    $fields = array();
    $count = 0;
    foreach ($results as $k => $game) {
        $new_date = format_date($game->date, 'D n/j');
        if ($new_date != $last_date) {
            // start a row
            $count++;
            $cls = ($count % 2) ? 'oddrow' : 'evenrow';
            $tablecontent .= "<tr><td class='$cls'>$new_date</td>";
            $tablecontent .= "<td class='$cls'>{$game->fname} {$game->lname}</td>";
            $last_date = $new_date;
            $last_field = $game->fld;
        } else if ($last_field != $game->fld) {
            $tablecontent .= "<td class='$cls'>{$game->fname} {$game->lname}</td>";
            $tablecontent .= "</tr>";
            $last_field = $game->fld;
        } else { // same field on the same date as previous
            $count++;
            $cls = ($count % 2) ? 'oddrow' : 'evenrow';
            $tablecontent .= "<tr><td class='$cls'>$new_date</td>";
            if ($game->fld == $fields[0]) {
                $tablecontent .= "<td class='$cls'>{$game->fname} {$game->lname}</td>";
                $tablecontent .= "<td class='$cls'/>";
            } else {
                $tablecontent .= "<td class='$cls'/>";
                $tablecontent .= "<td class='$cls'>{$game->fname} {$game->lname}</td>";
            }
            $tablecontent .= "</tr>";
            $last_date = $new_date;
            $last_field = $game->fld;
        }
        if (!in_array($game->fld, $fields)) {
            array_push($fields, $game->fld);
        }
    }

    $content .= '<table id="playerlist">';
    $content .= "<thead><tr><th class='hdrrow'>When</th>";
    foreach ($fields as $fnum) {
        $content .= "<th class='hdrrow'>FIELD $fnum</th>";
    }
    $content .= "</tr></thead><tbody>";
    $content .= $tablecontent;
    $content .= "</tbody></table>";
    return "<div id='umpscheddiv_$season' align='center'>$content</div>";
}

function format_date($string, $fmt) {
    $datetime = new DateTime($string);
    return $datetime->format($fmt);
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

function get_notes_entry($game, $team, $printable) {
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

function get_ump_rating_entry($game, $printable) {
    if ($game->cancelled)
        return '';

    $user = wp_get_current_user();
    $ump_entry = get_ump_rating($game->gameid, $user->display_name);
    $has_entry = isset($ump_entry['ump_id']);

    if (!can_update() || $printable || strtotime($game->sched) > time())
        return '';

    $content = $has_entry ? 'ok' : "<a href='javascript:popupRating(\"{$game->gameid}\");'>rate</a>";
    return $content;
}

function get_addump_entry($season) {
    if (!can_update())
        return '';
    $content = "<a href='javascript:popupNew(\"{$season}\");'>add new</a>";
    return $content;
}

function get_result_entry_form($gameid, $teamid) {
    global $wpdb;
    $query = "SELECT ht.name as home,
					vt.name as visitor,
					g.home_score as hruns,
					g.visitor_score as vruns,
					g.comment as note
				FROM {$wpdb->prefix}games g 
				JOIN {$wpdb->prefix}teams ht ON ht.team_id=g.home_id 
				JOIN {$wpdb->prefix}teams vt ON vt.team_id=g.visitor_id
				WHERE g.game_id='{$gameid}'";
    $game = $wpdb->get_row($query, ARRAY_A);

    $content = "<div id=gameentry>Enter runs scored:
		<form action='" . self_uri() . "' method='get' name='entryForm' onsubmit='return(validateEnterGame());'><table>
		<tr><td>{$game['home']}:</td><td><input name='updatehruns' type='text' size=2 value='{$game['hruns']}' /></td></tr>
		<tr><td>{$game['visitor']}:</td><td><input name='updatevruns' type='text' size=2 value='{$game['vruns']}' /></td></tr>

		<tr><td>Actual Start Time (ex: 19:23):</td><td><input name='updatestart' type='text' size=10 value='{$game['actual_start']}' /></td></tr>
		<tr><td>Innings Played:</td><td><input name='updateinn' type='text' size=2 value='{$game['actual_innings']}' default='7'/></td></tr>
		</table>
		<input name='teamid' type='hidden' value='{$teamid}' />
		<input name='updategame' type='hidden' value='{$gameid}' />
		<input type='submit' class='button' value='Update' /></form>
		</div><script>function validateEnterGame() {
if( document.entryForm.updatestart.value == '' )
         {
            alert( 'Please provide a start time!' );
            document.updatestart.updatestart.focus() ;
            return false;
         }
if( document.entryForm.updateinn.value == '' )
         {
            alert( 'Please provide number of innings!' );
            document.updatestart.updateinn.focus() ;
            return false;
         }
return true;
}</script>";
    return $content;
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

function do_game_update($gameid, $hr, $vr, $note, $start, $inn) {
    global $wpdb;
    $home_score = $hr ? $hr : 0;
    $visitor_score = $vr ? $vr : 0;
    $comment = $note;
    $actual_start = $start;
    $actual_innings = $inn;
    $wpdb->update("{$wpdb->prefix}games", compact('home_score', 'visitor_score', 'comment', 'actual_start', 'actual_innings'), array('game_id' => $gameid));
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

function add_return_registration($pfields) {
    global $wpdb;
    if (is_registered($pfields['player_id'], $pfields['season'])) {
        // already registered, so allow them to update these fields...
        $updfields = array('mgr_ok' => $pfields['mgr_ok'], 'mon_games' => $pfields['mon_games'], 'wed_games' => $pfields['wed_games'], 'is_new' => $pfields['is_new']);
        $where = array('player_id' => $pfields['player_id'], 'season' => $pfields['season']);
        return $wpdb->update("{$wpdb->prefix}registrations", $updfields, $where);
    } else {
        // fresh registration for returning player
        return $wpdb->insert("{$wpdb->prefix}registrations", $pfields);
    }
}

// used by registration submit called by form
function process_registration_submit($pid, $rfields) {
    //		$rfields = compact('mon_games','wed_games','number_pref','mgr_ok','season','team_id','is_new');
    global $wpdb;
    $log = "";
    $success = null;
    $where = array('player_id' => $pid, 'season' => $rfields['season']);

    if (is_registered($pid, $rfields['season'])) {
        // already registered, so allow them to update these fields...
        $rfields['reg_time'] = date('Y-m-d G:i:s', time());
        $success = $wpdb->update("{$wpdb->prefix}registrations", $rfields, $where);
        $log .= "(updating) ";
    } else {
        // fresh registration
        $rfields['player_id'] = $pid;
        $rfields['reg_time'] = date('Y-m-d G:i:s', time());
        $success = $wpdb->insert("{$wpdb->prefix}registrations", $rfields);
        $log .= "(inserting) ";
    }
    $ts = date("Y-m-d H:i:s", time());
    if (false === $success) {
        $log .= print_r($pid . " - Failure(" . $ts . "): ", true);
        $log .= print_r($rfields, true);
        $log .= "\nwhere: ";
        $log .= print_r($where, true);
    } else {
        $log .= print_r($pid . " - Success(" . $ts . "): ", true);
        $log .= print_r($rfields, true);
    }
    $file = WP_CONTENT_DIR . "/regs.txt";
    file_put_contents($file, $log, FILE_APPEND);
    return $success;
}

function process_player_submit($pid, $pfields, $new) {

    //    $pfields = compact('name_first','name_last','name_suf','date_birth','size','phone_day','phone_eve','ok2pub_ph',
    //					'addr1','addr2','city','state','postal','email','ok2pub_email','name_contact','rel_contact',
    //					'phone_contact','position');
    global $wpdb;
    $id = NULL;
    if ($new) {
        $success = $wpdb->insert("{$wpdb->prefix}players", $pfields);
        if (false === $success)
            return NULL;
        $id = get_player_id($pfields['name_first'], $pfields['name_last']);
    } else {
        $id = isset($pid) && ($pid > 0) ? $pid : get_player_id($pfields['name_first'], $pfields['name_last']);
        $where = array('player_id' => $id);
        $success = $wpdb->update("{$wpdb->prefix}players", $pfields, $where);
        if (false === $success)
            return NULL;
    }
    return $id;
}

function prev_team($player_id, $s) {
    // new registration, same team
    $prev_team_id = get_last_team($player_id, prev_season($s));
    $sum_team_id = get_last_team($player_id, prev_summer_season($s));
//print_r("get_last_team(".$player_id.", ".prev_season($s).") = ".$prev_team_id);
//print_r("get_last_team(".$player_id.", ".prev_summer_season($s).") = ".$sum_team_id);

    if ($sum_team_id == 0) { // never drafted for a summer team
        return '';
    } else if ($prev_team_id == 0) {
        return get_latest_team_id(get_team_name($sum_team_id));
    }

    // sometimes the previous team was a temporary assignment for the
    // fall league where teams are reduced, so if he played on a different
    // team in the previous summer, use that
    if (get_team_name($prev_team_id) <> get_team_name($sum_team_id)) {
        return $sum_team_id;
    } else {
        return $prev_team_id;
    }
}

function alreadyregistered($player, $season) {
    $regs = get_player_registrations($player, $season);
    if ($regs == null) {
        sleep(30); // let's wait and try again to see if stoopid mysql will update
        global $wpdb;
        $wpdb->flush();
        // retry
        $regs = get_player_registrations($player);
    }
    foreach ($regs as $k => $i) {
        if ($i->season == $season)
            return true;
    }
    return false;
}

function get_playerbyid_json($player_id) {
    global $wpdb;
    $where = "WHERE player_id='{$player_id}' ";
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}players $where");
    return json_encode($results);
}

function get_playerbyname_json($name_last, $name_first, $name_suf) {
    global $wpdb;
    if ($name_last && $name_first && $name_suf) {
        $where = "WHERE name_last='{$name_last}' AND name_first='{$name_first}' AND name_suf='{$name_suf}' ";
    } else if ($name_last && $name_first) {
        $where = "WHERE name_last='{$name_last}' AND name_first='{$name_first}' ";
    } else {
        $where = "WHERE name_last='{$name_last}' ";
    }
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}players $where");
    return json_encode($results);
}

function get_playerIdsbyname_json($name_last) {
    global $wpdb;
    $where = "WHERE name_last='{$name_last}' ";
    $results = $wpdb->get_results("SELECT player_id, name_last, name_first, name_suf FROM {$wpdb->prefix}players $where");
    return json_encode($results);
}

function get_playerIdsbynames_json($name_last, $name_first) {
    global $wpdb;
    $where = "WHERE name_last='{$name_last}' ";
    $results = $wpdb->get_results("SELECT player_id, name_last, name_first, name_suf FROM {$wpdb->prefix}players $where");

    // if we find an exact match of both first and last, then use that
    $players = array();
    foreach ($results as $k => $i) {
        if (strtolower($name_first) === strtolower($i->name_first))
            $players[] = $i;
    }
    if (count($players) > 0)
        return json_encode($players);

    // no match of both names so return all
    return json_encode($results);
}

/**
 * Try to find player by first and last name first,
 * if no match, try just last name.
 * 
 * @return number
 */
function get_player_ids($fname, $lname, $suffix) {
    global $wpdb;
    $where = "WHERE p.name_last='{$lname}' AND p.name_first='{$fname}' ";
    if ($suffix != null && $suffix != "") {
        $where .= "AND p.name_suf='{$suffix}' ";
    }
    $results = $wpdb->get_results("SELECT p.player_id as pid FROM {$wpdb->prefix}players p $where");
    foreach ($results as $k => $i) {
        return $i->pid;
    }
    // try to see if this name matches a nickname
    $pid = get_pid_for_nickname($fname, $lname);
    if ($pid > 0) {
        return $pid;
    }
    // try to see if this payer name is a contact for a player
    $pid = get_pid_for_contact("{$fname} {$lname}");
    if ($pid > 0) {
        return $pid;
    }
    return get_player_id_lname($lname);
}

function get_player_id($fname, $lname) {
    return get_player_ids($fname, $lname, null);
}

function get_pid_for_contact($contact) {
    global $wpdb;
    $where = "WHERE p.name_contact='{$contact}' ";
    $results = $wpdb->get_results("SELECT 
				p.player_id as pid
			FROM {$wpdb->prefix}players p $where");
    foreach ($results as $k => $i) {
        return $i->pid;
    }
    return 0;
}

function get_pid_for_nickname($fname, $lname) {
    global $wpdb;
    $where = "WHERE p.name_last='{$lname}' ";
    $results = $wpdb->get_results("SELECT 
				p.player_id as pid, 
				p.name_first as first
			FROM {$wpdb->prefix}players p $where");
    foreach ($results as $k => $i) {
        if (nickname_matches($fname, $i->first)) {
            return $i->pid;
        }
    }
    return 0;
}

function nickname_matches($str1, $str2) {
    $name1 = strtolower(trim($str1));
    $name2 = strtolower(trim($str2));
    if ($name1 == $name2)
        return true;  // if they are the same then nevermind the lookup

    $names = array(
        "andrew" => array("andy"),
        "benjamin" => array("ben"),
        "charles" => array("chuck"),
        "david" => array("dave"),
        "donald" => array("don"),
        "douglas" => array("doug"),
        "edward" => array("ed"),
        "gregory" => array("greg"),
        "james" => array("jim"),
        "joseph" => array("joe"),
        "kathleen" => array("kathy"),
        "michael" => array("mike"),
        "richard" => array("dick", "rich", "rick"),
        "robert" => array("bob", "rob"),
        "ronald" => array("ron"),
        "stephen" => array("steve"),
        "steven" => array("steve"),
        "timothy" => array("tim"),
        "vincent" => array("vince"),
        "william" => array("bill", "will", "billy"));

    if (strlen($name1) > strlen($name2)) {
        return (in_array($name2, $names[$name1]));
    } else {
        return (in_array($name1, $names[$name2]));
    }
}

function get_player_id_lname($lname) {
    global $wpdb;
    $where = "WHERE p.name_last='{$lname}' ";
    $results = $wpdb->get_results("SELECT 
				p.player_id as pid, 
				p.name_last as last
			FROM {$wpdb->prefix}players p $where");
    foreach ($results as $k => $i) {
        return $i->pid;
    }
    return 0;
}

function get_returning_pid($fname, $lname, $suffix) {
    global $wpdb;
    $where = "WHERE p.name_last='{$lname}' AND p.name_first='{$fname}' ";
    if ($suffix != null && $suffix != "") {
        $where .= "AND p.name_suf='{$suffix}' ";
    }
    $results = $wpdb->get_results("SELECT p.player_id as pid FROM {$wpdb->prefix}players p $where");
    foreach ($results as $k => $i) {
        return $i->pid;
    }
    return "0";
}

function get_pid($txid) {
    global $wpdb;
    $where = "WHERE r.payment='{$txid}' ";
    $results = $wpdb->get_results("SELECT r.player_id as pid FROM {$wpdb->prefix}registrations r $where");
    foreach ($results as $k => $i) {
        return $i->pid;
    }
    return false;
}

function is_new_txn($txid) {
    global $wpdb;
    $where = "WHERE r.payment='{$txid}' ";
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}registrations r $where");
    foreach ($results as $k => $i) {
        return false;
    }
    return true;
}

function add_new_umpire($umpinputs) {
    global $wpdb;
    $user = wp_get_current_user();

    $number_pref = $umpinputs['number'];
    $season = $umpinputs['season'];

    $name_last = $umpinputs['lname'];
    $name_first = $umpinputs['fname'];
    $city = $umpinputs['city'];
    $state = $umpinputs['st'];
    $dob = $umpinputs['dob'];
    $phone_eve = $umpinputs['phone'];

    $exp_asa = $umpinputs['asa'];
    $exp_nss = $umpinputs['nss'];
    $exp_nhcs = $umpinputs['nhcs'];
    $exp_usssa = $umpinputs['usssa'];

    $pfields = compact('name_last', 'name_first', 'city', 'state', 'dob', 'phone_eve', 'exp_asa', 'exp_nss', 'exp_nhcs', 'exp_usssa');
    $ump_id = get_umpire_id($name_last, $name_first);
    if ($ump_id > 0) {
        $where = "id='$ump_id'";
        $wpdb->update("{$wpdb->prefix}umpires", $pfields, $where);
    } else {
        $wpdb->insert("{$wpdb->prefix}umpires", $pfields);
        $ump_id = get_umpire_id($name_last, $name_first);
    }

    if (is_ump_registered($ump_id, $season)) {
        $where = "ump_id='$ump_id' AND season='$season'";
        $rfields = compact('number_pref');
        $wpdb->update("{$wpdb->prefix}registrations", $rfields, $where);
    } else {
        $rfields = compact('ump_id', 'season', 'number_pref');
        $wpdb->insert("{$wpdb->prefix}registrations", $rfields);
    }
}

function add_umpinputs($umpinputs) {
    global $wpdb;
    $user = wp_get_current_user();
    $game_id = $umpinputs['gameid'];
    $ump_name = $umpinputs['name'];

    if (isset($user) && isset($ump_name) && ($game_id > 0)) {
        $rating_time = $umpinputs['time'];
        $rating_know = $umpinputs['know'];
        $rating_judge = $umpinputs['judge'];
        $rating_hustle = $umpinputs['hustle'];
        $rating_relate = $umpinputs['relate'];
        $rating_other = $umpinputs['other'];
        $comments = $umpinputs['comments'];
        $game = get_game($game_id);
        $season = $game['season'];
        $ump_id = get_umpire_id_from_number($umpinputs['number'], $season);
        $rater_name = $user->display_name;

        $fields = compact('rater_name', 'ump_id', 'ump_name', 'rating_time', 'rating_know', 'rating_judge', 'rating_hustle', 'rating_relate', 'rating_other', 'comments', 'game_id', 'season');

        if (!already_rated($rater_name, $game_id)) {
            $wpdb->insert("{$wpdb->prefix}ump_ratings", $fields);
        }
    }
}

function already_rated($name, $game) {
    global $wpdb;
    $where = " WHERE rater_name='$name' AND game_id='$game' ";
    $result = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ump_ratings $where");
    if ($result[0])
        return true;
    else
        return false;
}

function can_update() {
    return is_user_logged_in() && current_user_can('level_1');
}

function can_author() {
    return is_user_logged_in() && current_user_can('level_2');
}

function self_uri() {
    $request = $_SERVER['REQUEST_URI'];
    $addr_end = strpos($request, '?');
    $request = $addr_end ? substr($request, 0, $addr_end) : $request;
    return $request;
}

add_shortcode('ataglance', 'ataglance_cb');

function ataglance_cb($atts, $content) {
    global $wpdb;
    extract(shortcode_atts(array('season' => '2010F', 'style' => 'block'), $atts));

    $results = $wpdb->get_results("SELECT 
					t.name,
					t.team_id,
					t.logo_file,
					t.division
				FROM {$wpdb->prefix}teams t 
				WHERE t.season='$season' AND NOT (t.team_id='999')
				ORDER BY t.division, t.name");

    $games_started = false;
    $divisions_set = false;
    $team_info = array();
    foreach ($results as $k => $i) {
        $winage = number_format(get_win_percent($i->team_id), 3);
        $wl = get_won_loss($i->team_id);
        $divwl = get_won_loss($i->team_id, true);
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

    $content .= "<link rel='stylesheet' href='http://www.neseniorsoftball.com/ness/wp-content/themes/ness/tableFormat/css/centerStyle.css'><div id='glancediv_$season' style='display:$style' align='center'>";
    $content .= "<table id='ataglance' class='centerTable'><thead><tr><th/>";
    $teams = array();

    $divisions = array();
    $leader1 = false;
    $leader2 = false;
    $leader3 = false;

    if ($divisions_set) {
        // first team listed determines first division
        $divisions = get_divisions($season);
        $first_div_hdrs = '';
        $first_div_count = 0;

        $second_div_hdrs = '';
        $second_div_count = 0;
        $second_div_teams = array();

        $third_div_hdrs = '';
        $third_div_count = 0;
        $third_div_teams = array();
        // add team names
        foreach ($team_info as $k) {
            if ($k[4]->division == $divisions[0]) {
                $leader1 = $leader1 ? $leader1 : $k[4]->team_id;
                $first_div_count++;
                $header = get_team_header($k[4], $leader1);
                $first_div_hdrs .= "<th>$header</th>";
                $teams[] = $k[4]->team_id;
            } else if ($k[4]->division == $divisions[1]) {
                $leader2 = $leader2 ? $leader2 : $k[4]->team_id;
                $second_div_count++;
                $header = get_team_header($k[4], $leader2);
                $second_div_hdrs .= "<th>$header</th>";
                $second_div_teams[] = $k[4]->team_id;
            } else {
                $leader3 = $leader3 ? $leader3 : $k[4]->team_id;
                $third_div_count++;
                $header = get_team_header($k[4], $leader3);
                $third_div_hdrs .= "<th>$header</th>";
                $third_div_teams[] = $k[4]->team_id;
            }
        }
        $content .= "<th class='hdrrow' colspan='$first_div_count'><strong>$divisions[0]</th>";
        $content .= "<th class='hdrrow' colspan='$second_div_count'><strong>$divisions[1]</th>";
        if (sizeof($divisions) == 2) {
            $content .= "</tr>";
            $content .= "<tr> <th/> $first_div_hdrs $second_div_hdrs </tr>";
            $teams = array_merge($teams, $second_div_teams);
        } else {
            // if there are more than 2 divs, we assume there are 3 for now
            $content .= "<th class='hdrrow' colspan='$third_div_count'><strong>$divisions[2]</th></tr>";
            $content .= "<tr> <th/> $first_div_hdrs $second_div_hdrs $third_div_hdrs </tr>";
            $teams = array_merge($teams, $second_div_teams, $third_div_teams);
        }
    } else {
        $div_hdrs = '';
        foreach ($team_info as $k) {
            $leader1 = $leader1 ? $leader1 : $k[4]->team_id;
            $header = get_team_header($k[4], $leader1);
            $div_hdrs .= "<th>$header</th>";
            $teams[] = $k[4]->team_id;
        }
        $content .= " $div_hdrs </tr>";
    }

    $content .= "</thead><tbody>";

    $count = 0;
    foreach ($team_info as $k) {
        $team = $k[4];
        // if teams are in divisions, first time through, we list only the first division teams
        if ($divisions_set && $team->division != $divisions[0])
            continue;

        $count++;
        $cls = ($count % 2) ? 'oddrow' : 'evenrow';
        $content .= "<tr><td class='$cls'>" . get_team_header($team, $leader1) . "</td>";
        foreach ($teams as $team_id) {
            $rec = get_record_between($team->team_id, $team_id);
            $content .= "<td class='$cls'>$rec</td>";
        }
        $content .= "</tr>";
    }

    // if this season has divisions set, add rows for the second division
    if ($divisions_set) {
        foreach ($team_info as $k) {
            $team = $k[4];
            // this time, we list only the second division teams
            if ($team->division != $divisions[1])
                continue;

            $count++;
            $cls = ($count % 2) ? 'oddrow' : 'evenrow';
            $content .= "<tr><td class='$cls'>" . get_team_header($team, $leader2) . "</td>";
            foreach ($teams as $team_id) {
                $rec = get_record_between($team->team_id, $team_id);
                $content .= "<td class='$cls'>$rec</td>";
            }
            $content .= "</tr>";
        }

        // if this season has 3 divisions set, add rows for the third division
        if (sizeof($divisions) > 2) {
            foreach ($team_info as $k) {
                $team = $k[4];
                // this time, we list only the third division teams
                if ($team->division != $divisions[2])
                    continue;

                $count++;
                $cls = ($count % 2) ? 'oddrow' : 'evenrow';
                $content .= "<tr><td class='$cls'>" . get_team_header($team, $leader3) . "</td>";
                foreach ($teams as $team_id) {
                    $rec = get_record_between($team->team_id, $team_id);
                    $content .= "<td class='$cls'>$rec</td>";
                }
                $content .= "</tr>";
            }
        }
    }
    $content .= "<tr><td/>";
    foreach ($teams as $team_id) {
        $wl = get_won_loss($team_id);
        $wl_display = $wl['won'] . '-' . $wl['loss'];
        $content .= "<td class='wlrow'>$wl_display</td>";
    }
    $content .= "</tr></tbody></table></div>";

    // insert script to manage the cute mouseover dynamic event displays...
    $myurl = get_option('siteurl');
    $content .= "<script type='text/javascript' src='http://ajax.googleapis.com/ajax/libs/jquery/1.3.2/jquery.min.js'></script>";
    $content .= "<link rel='stylesheet' type='text/css' href='" . $myurl . "/include/ddimgtooltip.css' />";
    $content .= "<script type='text/javascript' src='" . $myurl . "/include/ddimgtooltip.js'>";
    $content .= "/***********************************************";
    $content .= "* Image w/ description tooltip v2.0- (c) Dynamic Drive DHTML code library (www.dynamicdrive.com)";
    $content .= "* This notice MUST stay intact for legal use";
    $content .= "* Visit Dynamic Drive at http://www.dynamicdrive.com/ for this script and 100s more";
    $content .= "***********************************************/";
    $content .= "</script>";

    return $content;
}

function get_team_header($team, $leader) {
    if (file_exists(ABSPATH . 'images/' . $team->logo_file))
        $header = "<img title='{$team->name}' src='/ness/images/{$team->logo_file}' style='max-height:60px;' />";
    else
        $header = "{$team->name}";

    $id = $team->team_id;

    $winage = number_format(get_win_percent($id), 3);
    if ($winage < 1.0)
        $winage = substr($winage, strpos($winage, "."));
    $wlt = get_won_loss($id);
    $gb = get_games_back($leader, $id);
    $wl_display = ($wlt['tie'] > 0) ? $wlt['won'] . '-' . $wlt['loss'] . '-' . $wlt['tie'] : $wlt['won'] . '-' . $wlt['loss'];
    $wl_display .= " ($winage)";
    $rdiff = $wlt['rs'] - $wlt['ra'];

    $stats = "<input type=hidden id='WL' value='$wl_display'/>";
    $stats .= "<input type=hidden id='GB' value='$gb'/>";
    $stats .= "<input type=hidden id='RS' value='{$wlt['rs']}'/>";
    $stats .= "<input type=hidden id='RA' value='{$wlt['ra']}'/>";
    $stats .= "<input type=hidden id='DIFF' value='$rdiff'/>";

    if (isset($team->division) && $team->division != "") {
        $div_wlt = get_won_loss($id, true);
        $div_wl_display = ($div_wlt['tie'] > 0) ? $div_wlt['won'] . '-' . $div_wlt['loss'] . '-' . $div_wlt['tie'] : $div_wlt['won'] . '-' . $div_wlt['loss'];
        $div_winage = number_format(get_win_percent($id, true), 3);
        $div_wl_display .= " ($div_winage)";
        if ($div_winage < 1.0)
            $div_winage = substr($div_winage, strpos($div_winage, "."));
        $stats .= "<input type=hidden id='DivWL' value='$div_wl_display'/>";
    }

    return "<a href='games?teamid=$id' rel='imgtip[4]'>$header $stats</a>";
}

function get_record_between($id1, $id2) {
    global $wpdb;
    $results = $wpdb->get_results("SELECT home_id, home_score, visitor_id, visitor_score, ht.name as home_name, vt.name as visitor_name
							FROM {$wpdb->prefix}games
							JOIN {$wpdb->prefix}teams ht ON ht.team_id=home_id 
							JOIN {$wpdb->prefix}teams vt ON vt.team_id=visitor_id
							WHERE home_id IN ($id1, $id2) 
							AND visitor_id IN ($id1, $id2)");
    $won = 0;
    $lost = 0;
    $games = "";
    foreach ($results as $k => $game) {
        if ($game->home_id == $id1) {
            $score = $game->home_name . ":" . $game->home_score . " - " . $game->visitor_name . ":" . $game->visitor_score;
            if ($game->home_score > $game->visitor_score) {
                $won++;
                $games .= "<input type='hidden' value='$score' />";
            } elseif ($game->home_score < $game->visitor_score) {
                $lost++;
                $games .= "<input type='hidden' value='$score' />";
            }
        } elseif ($game->visitor_id == $id1) {
            $score = $game->visitor_name . ":" . $game->visitor_score . " - " . $game->home_name . ":" . $game->home_score;
            if ($game->home_score > $game->visitor_score) {
                $lost++;
                $games .= "<input type='hidden' value='$score' />";
            } elseif ($game->home_score < $game->visitor_score) {
                $won++;
                $games .= "<input type='hidden' value='$score' />";
            }
        }
    }

    $record = $won . '-' . $lost;
    if ($record == '0-0')
        $record = '-';

    return "<a href='' rel='imgtip[4]'>$record $games</a>";
}

add_shortcode('regtable', 'regtable_cb');

function regtable_cb($atts, $content) {
    global $wpdb;
    extract(shortcode_atts(array('season' => '', 'printable' => false), $atts));
    global $wp_query;
    if (isset($wp_query->query_vars['season']) && $season == '') {
        $season = $wp_query->query_vars['season'];
    }
    $where = " WHERE r.season='{$season}' ";
    $order = "ORDER BY r.team_id";
    $results = $wpdb->get_results("SELECT 
					p.player_id as pid, 
					r.team_id as teamid
				FROM {$wpdb->prefix}players p 
				JOIN {$wpdb->prefix}registrations r on p.player_id=r.player_id $where
				$order ");

    // create another array to count by team id
    $teams = array();
    $total = 0;
    foreach ($results as $k => $i) {
        if (isset($i->teamid)) {
            $tid = $i->teamid;
        } else {
            $tid = get_last_team($i->pid, get_previous_season($season));
        }
        if (isset($teams[$tid])) {
            $teams[$tid] ++;
        } else {
            $teams[$tid] = 1;
        }
        $total++;
    }
    ksort($teams, SORT_ASC);

    $content .= "<table id='reglist'>";
    $content .= "<thead><tr>
					<th class='hdrrow'>Previous Team</th>
					<th class='hdrrow'>Registered Players</th>";
    $content .= "</tr></thead><tbody>";
    $count = 0;
    foreach ($teams as $tid => $pcnt) {
        $count++;
        $cls = ($count % 2) ? 'oddrow' : 'evenrow';

        $team = get_team_name($tid);

        $content .= "<tr><td nowrap='nowrap' class='{$cls}'>$team</td>
					 <td class='{$cls}'>{$pcnt}</td></tr>";
    }
    $content .= "<tr><td align='right'>Total</td><td>$total</td></tr></tbody></table>";
    $season_display = "<h3>Registration for Season: " . parse_season($season) . "</h3>";

    return "<div id='teamdiv_$season' align='center'>$season_display" . $content . "</div>";
}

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

        $score = get_scores_entry($i, $team, $printable);
        $notes = get_notes_entry($i, $team, $printable);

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

?>