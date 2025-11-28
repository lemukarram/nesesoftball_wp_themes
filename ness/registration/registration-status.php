<?php
/**
 * Modernized Registration Status Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. User-Friendly Status Cards
 * 3. Responsive Action Buttons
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
require_once(dirname(__FILE__) . '/common.php');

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
        padding: 40px 20px;
        background: #fff;
        max-width: 700px;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        color: #333;
    }

    h2 { color: var(--theme-color) !important; margin-top: 0; text-align: center; margin-bottom: 30px;}
    h3 { margin-top: 0; color: #555; }

    /* Status Card */
    .status-card {
        background: var(--light-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 25px;
    }
    
    .status-icon {
        font-size: 3rem;
        margin-bottom: 15px;
        display: block;
    }
    
    .found-icon { color: var(--theme-color); }
    .question-icon { color: #f39c12; }

    /* Player Details */
    .player-details {
        background: #fff;
        border: 1px solid #eee;
        padding: 15px;
        border-radius: 8px;
        text-align: left;
        margin: 20px auto;
        max-width: 400px;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #f5f5f5;
    }
    .detail-row:last-child { border-bottom: none; }
    .detail-label { font-weight: bold; color: #777; }
    .detail-value { font-weight: 600; color: #333; }

    /* Buttons */
    .ness-btn {
        background-color: var(--theme-color) !important;
        color: white !important;
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        cursor: pointer;
        font-weight: bold;
        transition: background 0.3s;
        text-transform: uppercase;
        font-size: 1rem;
        text-decoration: none;
        display: inline-block;
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
        color: white;
    }

    .ness-btn-outline {
        background-color: transparent !important;
        border: 2px solid var(--theme-color) !important;
        color: var(--theme-color) !important;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: bold;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
    }
    .ness-btn-outline:hover {
        background-color: var(--theme-color) !important;
        color: white !important;
    }

    .action-group {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 25px;
    }
    
    .login-link {
        display: block;
        margin-top: 20px;
        color: var(--theme-color);
        text-decoration: underline;
    }

    /* Mobile Responsive */
    @media screen and (max-width: 600px) {
        .action-group { flex-direction: column; }
        .ness-btn, .ness-btn-outline { width: 100%; box-sizing: border-box; text-align: center; }
    }
</style>

<?php

// --- Logic Functions ---

function getLastYearPlayed($playerId) {
    global $wpdb;
    // Prepare for safety
    $query = $wpdb->prepare("SELECT SUBSTR(season,1,4) as year 
                             FROM ness_registrations 
                             WHERE player_id = %d 
                             ORDER BY season DESC LIMIT 1", $playerId);
    $year = $wpdb->get_var($query);
    return $year;
}

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE);

?>
<!DOCTYPE html>
<html>
<head>
<title>Registration Status</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <?php
    $user = wp_get_current_user();

    // CASE 1: Not Logged In
    if ($user->ID == 0) {
        $loginUrl = wp_login_url(get_permalink());
    ?>
        <div class="status-card">
            <span class="status-icon question-icon">🔒</span>
            <h3>Authentication Required</h3>
            <p>You must be logged in to register for the season.</p>
            
            <div class="action-group">
                <a href="<?php echo $loginUrl ?>" class="ness-btn">Login Now</a>
                <a href="http://www.neseniorsoftball.com/creating-an-account/" class="ness-btn-outline">Create Account</a>
            </div>
        </div>
    <?php
    } 
    // CASE 2: Logged In
    else {
        $userLogin = $user->user_login;
        $userEmail = $user->user_email;
        
        // Check player database
        // Assuming findPlayerByEmail is in generic-functions.php or common.php
        $player = (function_exists('findPlayerByEmail')) ? findPlayerByEmail($userEmail) : null;
        
        ?>
        <h2>Verify Registration Status</h2>
        
        <?php
        // SUB-CASE 2A: Player Found
        if (!empty($player)) {
            $playerName = $player['name'];
            $playerId = $player['id'];
            $playerEmail = $player['email'];
            $lastYearPlayed = getLastYearPlayed($playerId);
            ?>
            
            <div class="status-card">
                <span class="status-icon found-icon">✓</span>
                <h3>We Found Your Record!</h3>
                <p>The email <strong><?php echo $userEmail; ?></strong> matches a player in our history.</p>
                
                <div class="player-details">
                    <div class="detail-row">
                        <span class="detail-label">Name:</span>
                        <span class="detail-value"><?php echo $playerName; ?></span>
                    </div>
                    <?php if (!empty($lastYearPlayed)) { ?>
                    <div class="detail-row">
                        <span class="detail-label">Last Played:</span>
                        <span class="detail-value"><?php echo $lastYearPlayed; ?></span>
                    </div>
                    <?php } else { ?>
                    <div class="detail-row">
                        <span class="detail-label">History:</span>
                        <span class="detail-value">No previous seasons registered.</span>
                    </div>
                    <?php } ?>
                </div>
                
                <p>Is this you?</p>
                
                <div class="action-group">
                    <!-- YES: Prefilled Registration -->
                    <form action="registration-form.php" method="POST">
                        <?php if(function_exists('passHiddenFields')) passHiddenFields(); ?>
                        <input type="hidden" name="playerid" value="<?php echo $playerId ?>">
                        <button type="submit" class="ness-btn">Yes, Register Me</button>
                    </form>
                    
                    <!-- NO: Exception Handling -->
                    <form action="registration-exception.php" method="POST">
                        <?php 
                        $problem = "User ($userLogin) says they are NOT $playerName (ID: $playerId), despite matching email $userEmail.";
                        if(!empty($lastYearPlayed)) $problem .= " Last played $lastYearPlayed.";
                        ?>
                        <input type='hidden' name='problem' value="<?php echo $problem; ?>"/>
                        <input type='hidden' name='user_login' value="<?php echo $userLogin; ?>"/>
                        <input type='hidden' name='user_email' value="<?php echo $userEmail; ?>"/>
                        <input type='hidden' name='player_email' value="<?php echo $playerEmail; ?>"/>
                        <button type="submit" class="ness-btn-outline">No, That's Not Me</button>
                    </form>
                </div>
            </div>
            
        <?php 
        } 
        // SUB-CASE 2B: Player Not Found
        else { 
        ?>
            <div class="status-card">
                <span class="status-icon question-icon">?</span>
                <h3>New Player?</h3>
                <p>We didn't find a playing history for <strong><?php echo $userEmail; ?></strong>.</p>
                <p>Are you new to the league?</p>
                
                <div class="action-group">
                    <!-- YES: New Blank Registration -->
                    <form action="registration-form.php" method="POST">
                        <?php if(function_exists('passHiddenFields')) passHiddenFields(); ?>
                        <button type="submit" class="ness-btn">Yes, I'm New</button>
                    </form>
                    
                    <!-- NO: Exception (I played before but you can't find me) -->
                    <form action="registration-exception.php" method="POST">
                        <?php 
                        $problem = "No email match for $userEmail in player DB, but user says they have played before. Likely different email usage.";
                        ?>
                        <input type='hidden' name='problem' value="<?php echo $problem; ?>"/>
                        <input type='hidden' name='user_login' value="<?php echo $userLogin; ?>"/>
                        <input type='hidden' name='user_email' value="<?php echo $userEmail; ?>"/>
                        <button type="submit" class="ness-btn-outline">No, I've Played Before</button>
                    </form>
                </div>
            </div>
        <?php 
        } 
    }
    ?>

</div>

<?php get_footer(); ?>
</body>
</html>