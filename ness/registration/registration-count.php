<?php

// Since this is running as a shortcode file, going relative isn't easy

  require_once(ABSPATH . "wp-content/themes/ness/common/generic-functions.php");    

// How many players have registered
function  getRegistrationCount($season) {
    global $wpdb;
    $query = "SELECT COUNT(*) "
            . "FROM ness_registrations "
            . "WHERE season = '$season'";
    return $wpdb->get_var($query);
}

/*
 * Show how many people have registred.
 */
add_shortcode('registrationcount', 'showRegistrationCount');
function showRegistrationCount($atts, $content) {
//  ini_set('display_errors', 1);
//  error_reporting(E_ERROR | E_WARNING | E_PARSE);
    $season = computeRegistrationSeason();
    $count = getRegistrationCount($season);
    return "$count";
}

/*
 * How many recent players don't have a user account?
 */
function getNoLoginCount() {
    global $wpdb;
    $query = "SELECT COUNT(DISTINCT(p.email))
              FROM ness_players p, ness_registrations r
              WHERE p.player_id = r.player_id
              AND SUBSTR(r.season, 1, 4) > YEAR(date_sub(now(), interval 2 year))
              AND NOT EXISTS (SELECT u.user_login
                              FROM ness_users u
                              WHERE p.email = u.user_email)";
    return $wpdb->get_var($query);
}

/*
 * Show how many recent players don't have login account.
 */
add_shortcode('nologincount', 'showNoLoginCount');
function showNoLoginCount($atts, $content) {
    $count = getNoLoginCount();
    return "$count";
}
