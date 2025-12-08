<?php
/**
 * Modernized FMSL Shortcodes
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Uses centralized assets (CSS/JS)
 * 3. Responsive DataTables
 * 4. Theme Color #588157
 */

// --- 1. Robust WordPress Bootstrap ---
if (!defined('ABSPATH')) {
    $path_to_wp = $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php';
    if ( file_exists( $path_to_wp ) ) {
        require_once( $path_to_wp );
    } else {
        require_once( dirname( __FILE__ ) . '/../../../wp-load.php' );
    }
}

// --- 2. Dependencies ---
$theme_dir = dirname(__FILE__);
$common_dir = $theme_dir . "/common/";

// Load Generic Functions
if(file_exists($common_dir . "generic-functions.php")) require_once($common_dir . "generic-functions.php");
if(file_exists($common_dir . "assets.php")) require_once($common_dir . "assets.php");

// Load FMSL specific functions (assumed to be in theme root based on context)
if(file_exists($theme_dir . "/fmslFunctions.php")) require_once($theme_dir . "/fmslFunctions.php");


// --- 3. Shortcode Implementations ---

// Shortcode: [teamtablefmsl]
add_shortcode('teamtablefmsl', 'teamtable_cb_fmsl');

function teamtable_cb_fmsl($atts, $content = null) {
    global $wpdb;
    
    // Capture Assets
    ob_start();
    if(function_exists('load_ness_assets')) load_ness_assets();
    $out = ob_get_clean();

    extract(shortcode_atts(array('season' => '', 'style' => 'block', 'printable' => false), $atts));
    
    global $wp_query;
    if (isset($wp_query->query_vars['season']) && $season == '') {
        $season = $wp_query->query_vars['season'];
    } elseif ($season == '') {
        // Fallback if get_latest_season() not defined in scope
        $season = (function_exists('get_latest_season')) ? get_latest_season() : '2025S';
    }

    // Fetch Teams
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

    $team_info = array();
    $divisions = array();
    $divisions_set = false;
    $games_started = false;

    foreach ($results as $k => $i) {
        $winage = number_format(get_win_percent_fmsl($i->team_id), 3);
        $wl = get_won_loss_fmsl($i->team_id);
        $divwl = get_won_loss_fmsl($i->team_id, true);
        $rundif = $wl['rs'] - $wl['ra'];

        if ($winage < 1.0) $winage = substr($winage, strpos($winage, "."));
        
        $team_info[$k] = array($winage, $wl['won'], $divwl['won'], $rundif, $i);
        
        if (!$games_started) $games_started = $winage > 0.0;
        if (!$divisions_set) $divisions_set = $i->division != '';
    }

    if ($games_started) {
        array_multisort($team_info, SORT_DESC);
    }
    
    if ($divisions_set) {
        $divisions = get_divisions($season);
    } else {
        // Mock division for loop
        $divisions = ['All']; 
    }

    $out .= "<div class='ness-container'>";

    // Loop through divisions
    foreach($divisions as $divName) {
        
        // Skip if empty division logic
        if($divisions_set && empty($divName)) continue;

        $headerTitle = ($divisions_set) ? "$divName Division" : "League Standings";
        
        $out .= "<div class='ness-division-header'><h4>$headerTitle</h4></div>";
        $out .= "<table class='ness-standings-table display responsive nowrap' style='width:100%'>";
        $out .= "<thead><tr>";
        $out .= "<th>Team</th>";
        $out .= "<th>Manager</th>";
        $out .= "<th>W-L</th>";
        $out .= "<th>GB</th>";
        $out .= "<th>RS</th>";
        $out .= "<th>RA</th>";
        $out .= "<th>Diff</th>";
        if ($divisions_set) $out .= "<th>Div WL</th>";
        $out .= "</tr></thead><tbody>";

        $leader = false;
        
        foreach ($team_info as $k) {
            $winage = $k[0];
            $i = $k[4];

            // Filter by division
            if ($divisions_set && ($i->division != $divName)) continue;

            $leader = $leader ? $leader : $i->team_id;
            
            $wlt = get_won_loss_fmsl($i->team_id);
            $gb = get_games_back_fmsl($leader, $i->team_id);
            $wl_display = ($wlt['tie'] > 0) ? $wlt['won'] . '-' . $wlt['loss'] . '-' . $wlt['tie'] : $wlt['won'] . '-' . $wlt['loss'];
            $rdiff = $wlt['rs'] - $wlt['ra'];
            
            $div_wl_display = "";
            if ($divisions_set) {
                $div_wlt = get_won_loss_fmsl($i->team_id, true);
                $div_wl_display = ($div_wlt['tie'] > 0) ? $div_wlt['won'] . '-' . $div_wlt['loss'] . '-' . $div_wlt['tie'] : $div_wlt['won'] . '-' . $div_wlt['loss'];
                $div_winage = number_format(get_win_percent_fmsl($i->team_id, true), 3);
                if ($div_winage < 1.0) $div_winage = substr($div_winage, strpos($div_winage, "."));
                $div_wl_display .= " ($div_winage)";
            }

            // Team Link
            $teamLink = "<a title='Games' href='fmsl-games?teamid={$i->team_id}'>{$i->name}</a>";
            
            // Manager Link
            // Updated to use new popup function
            $mgrLink = "<a href='javascript:popup(\"{$i->manager_id}\", \"..\");'>{$i->name_first} {$i->name_last}</a>";

            $out .= "<tr>";
            $out .= "<td data-label='Team'>$teamLink</td>";
            $out .= "<td data-label='Manager'>$mgrLink</td>";
            $out .= "<td data-label='W-L'>$wl_display ($winage)</td>";
            $out .= "<td data-label='GB'>$gb</td>";
            $out .= "<td data-label='RS'>{$wlt['rs']}</td>";
            $out .= "<td data-label='RA'>{$wlt['ra']}</td>";
            $out .= "<td data-label='Diff'>$rdiff</td>";
            if ($divisions_set) {
                $out .= "<td data-label='Div WL'>$div_wl_display</td>";
            }
            $out .= "</tr>";
        }
        $out .= "</tbody></table><br>";
    }

    $out .= "</div>";
    
    // Init DataTables
    $out .= "<script>
    $(document).ready(function() {
        $('.ness-standings-table').DataTable({
            responsive: true,
            paging: false,
            searching: false,
            info: false,
            ordering: false 
        });
    });
    </script>";

    return $out;
}

// Shortcode: [playertableFmsl]
add_shortcode('playertableFmsl', 'playertable_cb_fmsl');

function playertable_cb_fmsl($atts, $content = null) {
    global $wpdb;
    
    ob_start();
    if(function_exists('load_ness_assets')) load_ness_assets();
    $out = ob_get_clean();

    extract(shortcode_atts(array('season' => '', 'style' => 'none', 'printable' => false), $atts));
    
    global $wp_query;
    if (isset($wp_query->query_vars['season']) && $season == '') {
        $season = $wp_query->query_vars['season'];
    }
    
    $where = " AND r.season='{$season}' ";
    $teamid = NULL;
    if (isset($wp_query->query_vars['teamid'])) {
        $teamid = $wp_query->query_vars['teamid'];
    }

    $query = "SELECT 
                p.player_id as pid, 
                p.name_last as last,
                p.name_first as first,
                p.date_birth as dob,
                p.phone_eve as eve,
                p.phone_day as day,
                p.email as email,
                p.position as pos,
                p.city as city,
                p.state as st,
                r.team_id as teamid,
                r.is_new as newbie,
                t.manager_id as mgrid,
                t.name as teamname
            FROM {$wpdb->prefix}fmsl_players p 
            JOIN ness_fmsl_registrations r on p.player_id=r.player_id $where
            LEFT JOIN ness_fmsl_teams t on r.team_id=t.team_id 
            ORDER BY p.name_last, p.name_first";

    $players = $wpdb->get_results($query);
    
    // Season Filter Dropdown (Admin Only)
    if(current_user_can('edit_posts')){
        $out .= "<div class='ness-container'><div class='filter-form'>";
        $out .= "<div class='form-group'><label>Filter Season:</label>";
        $out .= "<select onchange='window.location=\"fmsl-players?season=\"+this.value'>";
        $out .= "<option value=''>-- Select Season --</option>";
        $seasons = $wpdb->get_results("SELECT distinct(season) as season FROM {$wpdb->prefix}fmsl_teams order by season desc");
        foreach ($seasons as $s) {
            $sel = ($season == $s->season) ? 'selected' : '';
            $out .= "<option value='" . $s->season . "' $sel>" . $s->season . "</option>";
        }
        $out .= "</select></div></div></div>";
    }

    $out .= "<div class='ness-container'>";
    $out .= "<h4>FMSL Players: " . count($players) . "</h4>";
    
    $out .= "<table id='fmslPlayerTable' class='display responsive nowrap' style='width:100%'>";
    $out .= "<thead><tr>";
    $out .= "<th>Last Name</th>";
    $out .= "<th>First Name</th>";
    $out .= "<th>Position</th>";
    $out .= "<th>Team</th>";
    if (is_user_logged_in()) {
        $out .= "<th>City</th>";
        $out .= "<th>Phone</th>";
        $out .= "<th>Email</th>";
    }
    $out .= "</tr></thead><tbody>";

    foreach ($players as $player) {
        if (isset($teamid) && $teamid != $player->teamid) continue;
        
        $teamName = $player->teamname ?: "[Draft]";
        $teamLink = ($player->teamid > 0) ? "<a href='fmsl-games?teamid={$player->teamid}'>$teamName</a>" : $teamName;
        $nameLink = "<a href='javascript:popup(\"{$player->pid}\", \"..\");'>{$player->last}</a>";

        $out .= "<tr>";
        $out .= "<td data-label='Last' style='font-weight:bold; color:var(--theme-color);'>$nameLink</td>";
        $out .= "<td data-label='First'>{$player->first}</td>";
        $out .= "<td data-label='Pos'>" . strtoupper($player->pos) . "</td>";
        $out .= "<td data-label='Team'>$teamLink</td>";
        
        if (is_user_logged_in()) {
            $out .= "<td data-label='City'>{$player->city}</td>";
            $out .= "<td data-label='Phone'>" . ($player->eve ?: $player->day) . "</td>";
            $out .= "<td data-label='Email'>" . $player->email . "</td>";
        }
        $out .= "</tr>";
    }

    $out .= "</tbody></table></div>";
    
    $out .= "<script>
    $(document).ready(function() {
        $('#fmslPlayerTable').DataTable({
            responsive: true,
            pageLength: 25,
            language: { search: '', searchPlaceholder: 'Search Players...' }
        });
    });
    </script>";

    return $out;
}

// Shortcode: [gametablefmsl]
add_shortcode('gametablefmsl', 'gametable_cb_fmsl');

function gametable_cb_fmsl($atts, $content = null) {
    global $wpdb;
    
    ob_start();
    if(function_exists('load_ness_assets')) load_ness_assets();
    $out = ob_get_clean();

    extract(shortcode_atts(array('season' => '', 'team' => '', 'printable' => false), $atts));
    
    global $wp_query;
    if (isset($wp_query->query_vars['teamid'])) $team = $wp_query->query_vars['teamid'];
    if (isset($wp_query->query_vars['season'])) $season = $wp_query->query_vars['season'];
    elseif ($season == "") $season = (function_exists('get_latest_season')) ? get_latest_season() : '2025S';

    // Handle Updates (via FMSL Functions)
    if (isset($_GET['updategame'])) {
        $hr = $_GET['updatehruns'];
        $vr = $_GET['updatevruns'];
        $note = isset($_GET['updatenote']) ? $_GET['updatenote'] : '';
        $start = isset($_GET['updatestart']) ? $_GET['updatestart'] : '';
        $inn = isset($_GET['updateinn']) ? $_GET['updateinn'] : '';
        $gameid = $_GET['updategame'];
        if(function_exists('do_game_update_fmsl')) do_game_update_fmsl($gameid, $hr, $vr, $note, $start, $inn);
    }

    // Handle Entry Form View
    if (isset($wp_query->query_vars['entrygame'])) {
        $gameid = $wp_query->query_vars['entrygame'];
        if ($gameid > 0 && current_user_can('edit_posts')) {
            $out .= "<div class='ness-container'>";
            $out .= get_result_entry_form_fmsl($gameid, $team); // This returns modernized HTML now
            $out .= "</div>";
            return $out;
        }
    }

    $season_display = parse_season($season);

    // Team Select View
    if ($team == '') {
        $out .= "<div class='ness-container'>";
        $out .= "<div class='filter-form' style='justify-content:center; align-items:center; flex-direction:column;'>";
        $out .= "<h3>{$season_display} Schedule</h3>";
        
        // Get Dropdown from legacy function but wrap it
        $args = array('season' => $season, 'name' => 'teamselect');
        $out .= get_dropdown_teams_fmsl($args); // Note: Ensure get_dropdown_teams_fmsl returns clean select
        
        $href = "fmsl-games?teamid=";
        $out .= "<br><button class='ness-btn' onclick='var val=document.getElementById(\"teamselect\").value; window.location=\"$href\"+val;'>View Schedule</button>";
        $out .= "</div></div>";
        return $out;
    }

    // Query Games
    $where = ($team == 'all') ? " WHERE g.season='$season' " : " WHERE (ht.team_id='$team' OR vt.team_id='$team') ";
    
    $query = "SELECT g.game_id as gameid,
                ht.name as home,
                vt.name as visitor,
                g.date_time as sched,
                g.field_num as fld,
                g.home_id as homeid,
                g.visitor_id as visid,
                g.home_score as hruns,
                g.visitor_score as vruns,
                g.is_cancelled as cancelled
            FROM {$wpdb->prefix}fmsl_games g 
            LEFT JOIN {$wpdb->prefix}fmsl_teams ht ON ht.team_id=g.home_id 
            LEFT JOIN {$wpdb->prefix}fmsl_teams vt ON vt.team_id=g.visitor_id
            $where ORDER BY g.date_time";

    $results = $wpdb->get_results($query);
    
    // Header
    if ($team != 'all') {
        $teamname = get_team_name_fmsl($team);
        $season_display .= " - " . $teamname;
    }
    
    $out .= "<div class='ness-container'>";
    $out .= "<div id='seasontitle'><h3 style='color:var(--theme-color);'>{$season_display}</h3></div>";
    
    $out .= "<table id='fmslGamesTable' class='display responsive nowrap' style='width:100%'>";
    $out .= "<thead><tr>";
    $out .= "<th>Date</th>";
    $out .= "<th>Time</th>";
    $out .= "<th>Visitor</th>";
    $out .= "<th>Home</th>";
    $out .= "<th>Field</th>";
    $out .= "<th>Score</th>";
    $out .= "</tr></thead><tbody>";

    foreach ($results as $k => $i) {
        $dateStr = mysql2date('M d', $i->sched, false);
        $timeStr = mysql2date('g:i a', $i->sched, false);
        $score = get_scores_entry_fmsl($i, $team, $printable);
        
        // Highlight user team
        $visStyle = ($i->visid == $team) ? "font-weight:bold; color:var(--theme-color);" : "";
        $homeStyle = ($i->homeid == $team) ? "font-weight:bold; color:var(--theme-color);" : "";

        $out .= "<tr>";
        $out .= "<td data-label='Date'>$dateStr</td>";
        $out .= "<td data-label='Time'>$timeStr</td>";
        $out .= "<td data-label='Visitor' style='$visStyle'>{$i->visitor}</td>";
        $out .= "<td data-label='Home' style='$homeStyle'>{$i->home}</td>";
        $out .= "<td data-label='Field'>{$i->fld}</td>";
        $out .= "<td data-label='Score'>$score</td>";
        $out .= "</tr>";
    }

    $out .= "</tbody></table></div>";
    
    $out .= "<script>
    $(document).ready(function() {
        $('#fmslGamesTable').DataTable({
            responsive: true,
            paging: false,
            info: false,
            ordering: false, 
            searching: false 
        });
    });
    </script>";

    return $out;
}
?>