<?php
/**
 * Modernized Mailing Address Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Secure SQL (Prepared Statements)
 * 3. Search UI (Dropdown)
 * 4. Theme Color #588157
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
require_once($common_dir . 'generic-functions.php');
require_once($common_dir . 'db-functions.php');

// --- CSS & JS Injection ---
?>
<style>
    :root {
        --theme-color: #588157;
        --theme-hover: #3a5a3a;
        --light-bg: #f9f9f9;
        --border-color: #ddd;
    }

    /* General Container */
    .ness-container {
        padding: 20px;
        background: #fff;
        max-width: 600px;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        color: #333;
    }

    h2 { color: var(--theme-color) !important; margin-top: 0; text-align: center;}
    
    /* Buttons */
    .ness-btn {
        background-color: var(--theme-color) !important;
        color: white !important;
        border: none;
        padding: 10px 20px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        transition: background 0.3s;
        text-transform: uppercase;
        font-size: 0.9rem;
        display: inline-block;
        text-decoration: none;
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
        color: white;
    }

    /* Address Card */
    .address-card {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 30px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        text-align: center;
        margin-top: 20px;
        position: relative;
        overflow: hidden;
    }
    
    .address-card:before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 6px;
        background: var(--theme-color);
    }

    .address-name {
        font-size: 1.4rem;
        font-weight: bold;
        margin-bottom: 15px;
        color: #333;
    }

    .address-lines {
        font-size: 1.1rem;
        line-height: 1.6;
        color: #555;
    }
    
    .address-icon {
        font-size: 3rem;
        color: var(--theme-color);
        opacity: 0.2;
        margin-bottom: 10px;
    }

    /* Search Form */
    .search-box {
        background: var(--light-bg);
        padding: 20px;
        border-radius: 8px;
        display: flex;
        gap: 10px;
        align-items: center;
        border-left: 4px solid var(--theme-color);
    }
    
    select {
        flex: 1;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    /* Advisory Box */
    .advisory-box {
        padding: 15px;
        border-radius: 4px;
        margin-top: 20px;
        border-left: 5px solid;
    }
    .advisory-error { background: #f8d7da; border-color: #dc3545; color: #721c24; }
    
    @media screen and (max-width: 600px) {
        .search-box { flex-direction: column; align-items: stretch; }
        .ness-btn { width: 100%; }
    }
</style>

<?php

// --- Logic Functions ---

function getPlayerOptions($selectedName = '') {
    global $wpdb;
    // Get all players, ordered by name
    $query = "SELECT CONCAT(TRIM(name_first), ' ', TRIM(name_last)) as full_name 
              FROM ness_players 
              ORDER BY name_last, name_first";
    
    $results = $wpdb->get_results($query);
    $options = "";
    
    foreach ($results as $row) {
        $name = $row->full_name;
        $sel = ($name === $selectedName) ? 'selected' : '';
        $options .= "<option value='" . esc_attr($name) . "' $sel>$name</option>";
    }
    return $options;
}

function getMailingAddress($fullName) {
    global $wpdb;
    
    // Secure query using prepare
    $query = $wpdb->prepare("
        SELECT 
            addr1, 
            CONCAT(city, ', ', state, ' ', postal) as city_state_zip 
        FROM ness_players 
        WHERE CONCAT(TRIM(name_first), ' ', TRIM(name_last)) = %s", 
        trim($fullName)
    );
    
    $results = $wpdb->get_results($query);
    
    if (!empty($wpdb->last_error)) {
        return "<div class='advisory-box advisory-error'>Database Error: " . $wpdb->last_error . "</div>";
    }
    
    return buildMailingAddressHtml($fullName, $results);
}

function buildMailingAddressHtml($fullName, $results) {
    if (empty($results)) {
        return "<div class='advisory-box advisory-error'>Player not found.</div>";
    }

    $contents = "";    
    foreach ($results as $player) {
        $streetAddress = $player->addr1;
        $cityStateZip = $player->city_state_zip;
        
        if (empty($streetAddress)) {
            $contents .= "<div class='advisory-box advisory-error'>No address on file for <strong>$fullName</strong>.</div>";        
        } else {
            // Render the Card
            $contents .= "<div class='address-card'>";
            $contents .= "<div class='address-icon'>✉</div>";
            $contents .= "<div class='address-name'>$fullName</div>";
            $contents .= "<div class='address-lines'>";
            $contents .= esc_html($streetAddress) . "<br>";
            $contents .= esc_html($cityStateZip);
            $contents .= "</div>";
            $contents .= "</div>";
        }
    }
    return $contents;
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE);

$userAllowed = false;
if (is_user_logged_in()) {
    // Assuming Board Members or Editors need this
    $userAllowed = (function_exists('userIsBoardOrHigher') && userIsBoardOrHigher()) || 
                   (function_exists('userIsEditorOrHigher') && userIsEditorOrHigher());
}

$requestedName = filter_input(INPUT_POST, 'player_name');
if(empty($requestedName)) {
    $requestedName = filter_input(INPUT_GET, 'player_name');
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Player Address</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Player Mailing Address</h2>

    <?php if (!$userAllowed) { ?>
        <div class="advisory-box advisory-error">
            <h3>Access Denied</h3>
            <p>You do not have privileges to view player addresses.</p>
            <p>You must <a href="<?php echo wp_login_url(get_permalink()); ?>">log in</a> with appropriate permissions.</p>
        </div>
    <?php 
    get_footer();
    exit;
    } ?>

    <!-- Search Form -->
    <form method="post" class="search-box">
        <select name="player_name">
            <option value="">-- Select Player --</option>
            <?php echo getPlayerOptions($requestedName); ?>
        </select>
        <button type="submit" class="ness-btn">Get Address</button>
    </form>

    <!-- Results -->
    <?php 
    if (!empty($requestedName)) {
        echo getMailingAddress($requestedName);
    }
    ?>

</div>

<?php get_footer(); ?>
</body>
</html>