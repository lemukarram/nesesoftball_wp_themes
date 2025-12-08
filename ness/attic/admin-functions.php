<?php
/**
 * Modernized Player Admin Shortcode
 * Usage: [playeradmin season="2025S"]
 * Features:
 * 1. Robust WP Bootstrap
 * 2. DataTables with Search/Sort
 * 3. Links to Edit Player Form instead of inline JS
 * 4. Theme Color #588157
 */

// --- 1. Robust WordPress Bootstrap ---
if (!defined('ABSPATH')) {
    $path_to_wp = $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php';
    if ( file_exists( $path_to_wp ) ) {
        require_once( $path_to_wp );
    } else {
        require_once( dirname( __FILE__ ) . '/../../../../wp-load.php' );
    }
}

// --- 2. Dependencies ---
$common_dir = dirname(__FILE__) . "/../common/";
if(file_exists($common_dir . "generic-functions.php")) require_once($common_dir . "generic-functions.php");
if(file_exists($common_dir . "assets.php")) require_once($common_dir . "assets.php");

// --- Logic Functions ---

add_shortcode( 'playeradmin' , 'playeradmin_cb' );

function playeradmin_cb($atts, $content = null) {
    
    // Permission Check
    $user = wp_get_current_user();
    if (!isset($user) || $user->ID == 0 || !current_user_can('edit_pages')) {
        return '<div class="ness-container"><div class="advisory-box advisory-error">Access Denied. You must be an editor or administrator.</div></div>';
    }

    global $wpdb;
    extract( shortcode_atts( array('season' => '', 'style' => 'none', 'printable' => false), $atts ) );
    
    // Handle Season Filter
    $seasonFilter = isset($_GET['season']) ? $_GET['season'] : $season;
    
    // Capture Output for Assets
    ob_start();
    if(function_exists('load_ness_assets')) {
        load_ness_assets();
    }
    $assets = ob_get_clean();

    $content .= $assets;
    $content .= "<div class='ness-container'>";

    // Filter UI
    if(current_user_can('edit_posts')){
        $content .= "<div class='filter-form' style='margin-bottom:20px;'>";
        $content .= "<form method='get' style='display:flex; align-items:center; gap:10px;'>";
        $content .= "<label style='font-weight:bold;'>Filter by Season:</label>";
        $content .= "<select name='season' onchange='this.form.submit()'>";
        $content .= "<option value=''>-- All Time --</option>";
        
        // Get Seasons List
        $seasons_query = "SELECT distinct(season) as season FROM {$wpdb->prefix}teams order by season desc";
        $seasons = $wpdb->get_results($seasons_query);
        
        foreach ($seasons as $s) {
            $sel = ($seasonFilter == $s->season) ? 'selected' : '';
            $content .= "<option value='" . $s->season . "' $sel>" . $s->season . "</option>";
        }
        
        $content .= "</select>";
        $content .= "</form>";
        
        // New Player Button (Links to Manage Player Dashboard)
        $content .= "<div style='margin-left:auto;'>";
        $content .= "<a href='/ness/wp-content/themes/ness/player/manage-player.php' class='ness-btn'>Manage / New Player</a>";
        $content .= "</div>";
        $content .= "</div>";
    }

    // Table Construction
    $content .= "<table id='playerAdminTable' class='display responsive nowrap' style='width:100%'>";
    $content .= "<thead><tr>";
    $content .= "<th>ID</th>";
    $content .= "<th>Last Reg</th>";
    $content .= "<th>Last Name</th>";
    $content .= "<th>First Name</th>";
    $content .= "<th>Pos</th>";
    $content .= "<th>DOB</th>";
    $content .= "<th>Size</th>";
    $content .= "<th>City</th>";
    $content .= "<th>State</th>";
    $content .= "<th>Phone (D)</th>";
    $content .= "<th>Phone (E)</th>";
    $content .= "<th>Email</th>";
    $content .= "<th>Action</th>"; // New Action Column
    $content .= "</tr></thead><tbody>";

    // Fetch Players
    // Note: {prefix}players implies ness_players based on previous files. 
    // If ness_players is standard, use that. Using wpdb prefix logic to be safe matching legacy.
    $table_name = (strpos($wpdb->prefix, 'ness_') === false) ? 'ness_players' : $wpdb->prefix . 'players';
    
    // Fallback if prefix logic fails in specific WP setup
    if($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        $table_name = 'ness_players';
    }

    $query = "SELECT * FROM $table_name p ORDER BY p.name_last, p.name_first";
    $players = $wpdb->get_results($query);

    foreach($players as $player){
        $id = $player->player_id;
        
        // Filter Logic
        $last_reg = (function_exists('get_last_registration_season')) ? get_last_registration_season($id) : '-';
        if($seasonFilter != "" && $seasonFilter != $last_reg) continue;

        // Formatting
        $upperPos = strtoupper($player->position);
        $upperSize = strtoupper($player->size);
        
        // Privacy Checks (Legacy Logic preserved)
        $is_contrib = function_exists('isContributor') ? isContributor() : current_user_can('edit_posts');
        
        $phone_day = ($player->phone_day) ? formatPhone($player->phone_day) : '-';
        if (!$player->ok2pub_ph && !$is_contrib) $phone_day = '<i style="color:#999;">Withheld</i>';
        
        $phone_eve = ($player->phone_eve) ? formatPhone($player->phone_eve) : '-';
        if (!$player->ok2pub_ph && !$is_contrib) $phone_eve = '<i style="color:#999;">Withheld</i>';
        
        $email = ($player->email) ? $player->email : '-';
        if (!$player->ok2pub_email && !$is_contrib) $email = '<i style="color:#999;">Withheld</i>';

        // Row Generation
        $content .= "<tr>";
        $content .= "<td>$id</td>";
        $content .= "<td>$last_reg</td>";
        $content .= "<td style='font-weight:bold; color:var(--theme-color);'>{$player->name_last}</td>";
        $content .= "<td>{$player->name_first}</td>";
        $content .= "<td>$upperPos</td>";
        $content .= "<td>{$player->date_birth}</td>";
        $content .= "<td>$upperSize</td>";
        $content .= "<td>{$player->city}</td>";
        $content .= "<td>{$player->state}</td>";
        $content .= "<td>$phone_day</td>";
        $content .= "<td>$phone_eve</td>";
        $content .= "<td>$email</td>";
        
        // Action Column: Edit Button (Links to the modernized Edit Player form)
        // We pass 'action=edit_player' and 'player_id' via POST using a small form or GET link
        // Using GET for simplicity in tables is cleaner: edit-player.php?player_id=123&action=edit_player
        // However, our edit-player.php expects POST. 
        // We will use a small inline form button.
        $editUrl = "/ness/wp-content/themes/ness/player/edit-player.php";
        $content .= "<td>
            <form action='$editUrl' method='POST' style='margin:0;'>
                <input type='hidden' name='action' value='edit_player'>
                <input type='hidden' name='player_id' value='$id'>
                <button type='submit' class='ness-btn' style='padding:4px 10px; font-size:0.8rem;'>Edit</button>
            </form>
        </td>";
        
        $content .= "</tr>";
    }

    $content .= "</tbody></table>";
    $content .= "</div>"; // Close Container

    // JS Init
    $content .= "
    <script>
    $(document).ready(function() {
        if (!$.fn.DataTable.isDataTable('#playerAdminTable')) {
            $('#playerAdminTable').DataTable({
                responsive: true,
                pageLength: 25,
                language: { search: '', searchPlaceholder: 'Search Players...' }
            });
        }
    });
    </script>";

    return $content;
}
?>