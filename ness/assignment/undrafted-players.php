<?php
/**
 * Modernized Undrafted Players Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Uses centralized assets (CSS/JS)
 * 3. Segmented Filter UI
 * 4. Searchable Player Pool
 */

// --- 1. Robust WordPress Bootstrap ---
$path_to_wp = $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php';
if ( file_exists( $path_to_wp ) ) {
    require_once( $path_to_wp );
} else {
    // Fallback for different directory structures
    require_once( dirname( __FILE__ ) . '/../../../../wp-load.php' );
}

// --- 2. Dependencies ---
$common_dir = dirname(__FILE__) . "/../common/";
require_once($common_dir . "generic-functions.php");
require_once($common_dir . "shortcode-functions.php");

// Load Asset Helper
$assets_func = $common_dir . 'assets.php';
if(file_exists($assets_func)) require_once($assets_func);

// Constants
define("ALL", "all");
define("ONLY_NEW", "new");
define("ONLY_RETURNING", "returning");

// --- Logic Functions ---

function getUndraftedPlayers($season, $filter) {
    global $wpdb;
    
    $select = "SELECT 
            p.player_id as pid, 
            p.name_last as last,
            p.name_first as first,
            YEAR(p.date_birth) as yob,
            p.position as pos,
            p.city as city,
            p.state as st,
            r.mon_games as mon,
            r.wed_games as wed,
            r.is_new as newbie,
            r.draft_round, 
            r.overall_pick
        FROM ness_players p JOIN ness_registrations r 
        ON p.player_id = r.player_id ";

    $where = "WHERE r.season = '$season' AND (r.team_id = 0 OR r.team_id is NULL) ";
    
    if (!empty($filter) && $filter != ALL) {
        if ($filter == ONLY_RETURNING) {
            $where .= "AND is_new = 0 ";
        } else {
            $where .= "AND is_new = 1 ";            
        }
    }

    $query = $select . $where;
    $results = $wpdb->get_results($query);
    return $results;
}

function buildPlayersArray($undraftedPlayers) {
    $players = [];
    foreach($undraftedPlayers as $player) {
        $playerId = $player->pid;
        $playerName = $player->first . ' ' . $player->last;
        $draftAge = date("Y") - $player->yob;
        $players[] = array(
            "id"=>$playerId,
            "name"=>$playerName,
            "age"=>$draftAge,
            "new"=>$player->newbie,
            "position"=>$player->pos,
            "monday"=>$player->mon,
            "wednesday"=>$player->wed,
            "round"=>$player->draft_round,
            "pick"=>$player->overall_pick 
            );  
    }
    return $players;
}

// Custom sort: Round, then Pick. Missing picks go to bottom.
function compareDraftResults($a, $b) {
    if ($a['round'] == $b['round']) {
        if ($a['pick'] < 1) return 1;
        if ($b['pick'] < 1) return -1;
        return $a['pick'] < $b['pick'] ? -1 : 1;
    } else {
        return $a['round'] < $b['round'] ? -1 : 1;
    }
}

function getLatestRegistrationSeason() {
    global $wpdb;
    $query = "select distinct(season) from ness_registrations where season like CONCAT(YEAR(CURDATE()), '%') order by 1;";
    $results = $wpdb->get_results($query);
    if($results) {
        return $results[0]->season;
    }
    return "2025S"; // Default fallback
}

function getCounts($season) {
    global $wpdb;
    $baseQuery = "SELECT COUNT(*) FROM ness_registrations WHERE season = '$season' AND (team_id = 0 OR team_id is NULL) ";
    $all = $wpdb->get_var($baseQuery);
    $new = $wpdb->get_var($baseQuery . "AND is_new = 1");    
    $returning = $all - $new;
    return array(ALL=>$all, ONLY_NEW=>$new, ONLY_RETURNING=>$returning);
}

// --- Shortcode Main Function ---

add_shortcode('undrafted', 'showUndraftedPlayers');

function showUndraftedPlayers($atts, $content = null) {

    // Capture Output Buffer to Inject Assets safely
    ob_start();
    if(function_exists('load_ness_assets')) {
        load_ness_assets(); 
    }
    $out = ob_get_clean();

    // Permission Check
    if (is_user_logged_in()) {
        if (!userIsCoachOrHigher()) {
            return "<div class='ness-container'><div class='advisory-box advisory-error'>You do not have privileges to view draft information.</div></div>";
        }
    } else {
        return "<div class='ness-container'><div class='advisory-box advisory-info'>You must be logged in to view draft information.</div></div>";
    }
        
    // Attributes
    $showPics = FALSE;
    if (!empty($atts['pics_visible']) && strtoupper($atts['pics_visible']) == "TRUE") {
        $showPics = TRUE;
    }

    $season = getLatestRegistrationSeason();
    $counts = getCounts($season);
    
    // Filter Logic
    $filter = isset($_REQUEST['filter']) ? $_REQUEST['filter'] : ALL;
    
    // Page Specific CSS (Segmented Control - unique to this view)
    $out .= "<style>
        .filter-group {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
            background: #eee;
            padding: 5px;
            border-radius: 50px;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }
        .filter-option label {
            display: inline-block;
            padding: 10px 25px;
            cursor: pointer;
            border-radius: 50px;
            font-weight: 600;
            color: #666;
            transition: all 0.3s ease;
            margin: 0;
        }
        .filter-option input[type='radio'] { display: none; }
        .filter-option input[type='radio']:checked + label {
            background-color: var(--theme-color);
            color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .player-thumb {
            width: 40px; height: 40px; object-fit: cover; border-radius: 50%;
            border: 2px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .player-thumb:hover { transform: scale(2.5); z-index: 99; position: relative; border-radius: 4px; }
        
        @media screen and (max-width: 768px) {
            .filter-group { flex-direction: column; width: 100%; border-radius: 8px; }
            .filter-option label { width: 100%; text-align: center; border-radius: 4px; }
            .player-thumb { width: 80px; height: 80px; }
        }
    </style>";

    $out .= "<div class='ness-container'>";
    $out .= "<h3 style='text-align:center; color:var(--theme-color);'>Undrafted Players ($season)</h3>";

    // Filter UI
    $out .= "<form method='get'>";
    $out .= "<div class='filter-group'>";
    
    $options = [
        ALL => "All (" . $counts[ALL] . ")",
        ONLY_RETURNING => "Returning (" . $counts[ONLY_RETURNING] . ")",
        ONLY_NEW => "New (" . $counts[ONLY_NEW] . ")"
    ];
    
    foreach($options as $val => $label) {
        $checked = ($filter == $val) ? "checked" : "";
        $out .= "<div class='filter-option'>";
        $out .= "<input type='radio' id='opt_$val' name='filter' value='$val' $checked onchange='this.form.submit()'>";
        $out .= "<label for='opt_$val'>$label</label>";
        $out .= "</div>";
    }
    
    $out .= "</div></form>";

    // Table
    $out .= "<table id='undraftedTable' class='display responsive nowrap' style='width:100%'>";
    $out .= "<thead><tr>";
    if ($showPics) $out .= "<th>Photo</th>";
    $out .= "<th>Name</th><th>Age</th><th>New?</th><th>Position</th><th>Mon</th><th>Wed</th>";
    $out .= "<th>Last Round</th><th>Last Pick</th>";
    $out .= "</tr></thead>";
    
    $out .= "<tbody>";
    
    $undraftedPlayers = getUndraftedPlayers($season, $filter);
    $players = buildPlayersArray($undraftedPlayers);
    usort($players, 'compareDraftResults');
    
    foreach ($players as $player) {
        $isNewPlayer = (!empty($player['new'])) ? "Yes" : "-";
        $draftRound = (!empty($player['round'])) ? $player['round'] : "-";
        $overAllPick = (!empty($player['pick'])) ? $player['pick'] : "-";
        $imgSrc = imageName($player['name']); // Legacy function
        
        $out .= "<tr>";
        
        if ($showPics) {
            $out .= "<td data-label='Photo'><img src='$imgSrc' alt='{$player['name']}' class='player-thumb'></td>";
        }
        
        // Use new popup function (uses popup.js via assets.php)
        $popupLink = "javascript:popup({$player['id']}, '..');";
        
        $out .= "<td data-label='Name'><a href=\"$popupLink\" style='color:var(--theme-color); text-decoration:none; font-weight:600;'>{$player['name']}</a></td>";
        $out .= "<td data-label='Age'>{$player['age']}</td>";
        $out .= "<td data-label='New?'>$isNewPlayer</td>";
        $out .= "<td data-label='Position'>{$player['position']}</td>";
        $out .= "<td data-label='Mon'>{$player['monday']}</td>";
        $out .= "<td data-label='Wed'>{$player['wednesday']}</td>";
        $out .= "<td data-label='Last Round'>$draftRound</td>";
        $out .= "<td data-label='Last Pick'>$overAllPick</td>";
        
        $out .= "</tr>";
    }
    
    $out .= "</tbody></table>";
    
    // Init Script for this specific table
    $out .= "<script>
    $(document).ready(function() {
        if (!$.fn.DataTable.isDataTable('#undraftedTable')) {
            $('#undraftedTable').DataTable({
                responsive: true,
                paging: false,
                searching: true,
                info: true,
                ordering: false,
                language: { search: '', searchPlaceholder: 'Search Players...' }
            });
        }
    });
    </script>";
    
    $out .= "</div>"; // Close container
    
    return $out;
}
?>