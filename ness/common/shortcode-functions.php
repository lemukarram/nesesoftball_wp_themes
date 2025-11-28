<?php

/*
 * These aren't the shortcode functions themselves.  These are
 * functions that are reusable by shortcode functions.  
 * 
 * The shortcode functions themselves are in:
 *     season/games.php
 *     season/standings.php (really shouldn't be a shortcode function)
 *     assignment/undrafted-players.php
 */

function generatePopupScript() {
    $content = '<script src="' . get_site_url(); 
    
    $content .= "/wp-content";
    $content .= '/themes/ness/common/popup.js"></script>';
    return $content;
}

function buildPopupPath() {
    
    $path = "/wp-content/themes/ness";
    
    return $path;
}

