<?php

function getPlayerId($name) {
    global $wpdb;
    $where = $wpdb->prepare("WHERE CONCAT(TRIM(name_first), ' ', TRIM(name_last)) = TRIM(%s)", $name);
    $id = $wpdb->get_var( "SELECT player_id FROM ness_players $where" );
    return $id;
}
