<?php

/* 
 * Common registration functions
 */

function findPlayerByEmail($emailAddress) {
    global $wpdb;
    global $debugMode;
    $where = $wpdb->prepare('WHERE LOWER(email) = %s', strtolower($emailAddress));
    $result = $wpdb->get_results("SELECT * FROM ness_players $where");
    if (sizeof($result) > 1) {
        exit("<br>[" .__FUNCTION__ . "] Fatal Error: More than 1 player associated with '$emailAddress'.");
    }
    if (sizeof($result) == 1) {
        $player = $result[0];
        $name = $player->name_first . " " . $player->name_last;
        if ($debugMode) {
            $name .= " (" . $player->player_id . ")"; 
        }
        return array("name" => $name, "id"=>$player->player_id, "email"=>$player->email);
    } else {
        $player = NULL;
    }
    return $player;
}

function sendNotification($addresses, $subject, $message) {
    $mailHeaders  = "MIME-Version: 1.0\r\n";
    $mailHeaders .= "Content-type: text/plain; charset=iso-8859-1\r\n";
    $mailHeaders .= "From: no-reply@neseniorsoftball.com\r\n";
    $mailHeaders .= "X-Mailer: PHP/".phpversion()."\r\n";        
    return mail($addresses, $subject, $message, $mailHeaders);
}
