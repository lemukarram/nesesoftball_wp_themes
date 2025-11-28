<?php
/**
 * Modernized Registration Exception Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. User-Friendly "Report Submitted" UI
 * 3. Secure Input Handling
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
        --warning-color: #f39c12;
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

    h2 { color: var(--theme-color) !important; margin-top: 0; text-align: center; }

    /* Exception Card */
    .exception-card {
        background: #fff;
        border: 1px solid #e0e0e0;
        border-top: 5px solid var(--warning-color);
        border-radius: 8px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-top: 20px;
    }
    
    .icon-area {
        font-size: 3rem;
        margin-bottom: 15px;
        color: var(--warning-color);
    }

    .problem-box {
        background: var(--light-bg);
        padding: 15px;
        border-radius: 4px;
        text-align: left;
        margin: 20px 0;
        font-size: 0.95rem;
        border-left: 3px solid #ccc;
    }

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
        margin-top: 15px;
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
        color: white;
    }
</style>

<?php

// --- Logic Functions ---

function logNotification($subject, $message) {    
    $dir = WP_CONTENT_DIR . "/logs/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $logFile = $dir . computeRegistrationSeason() . "_registration_exceptions.txt";
    
    $log = "----------------------------------------------------" . PHP_EOL;
    $log .= date('Y-m-d H:i:s') . " [registration-exception]" . PHP_EOL;
    $log .= "$subject" . PHP_EOL;
    $log .= "$message" . PHP_EOL;
    file_put_contents($logFile, $log, FILE_APPEND);
}

function buildNotification($userLogin, $userEmail, $playerEmail, $problem) {
    $subject = "Registration Exception: User $userLogin";
    $message = "Notification Details:" . PHP_EOL;
    $message .= "User Login: $userLogin" . PHP_EOL;
    $message .= "User Email: $userEmail" . PHP_EOL;
    $message .= "Player Email (from DB): $playerEmail" . PHP_EOL;
    $message .= "Problem Description: $problem" . PHP_EOL;
    return array("subject" => $subject, "message" => $message);
}

// --- Page Logic ---

// Sanitize Inputs
$userLogin = filter_input(INPUT_POST, "user_login", FILTER_SANITIZE_STRING);
$userEmail = filter_input(INPUT_POST, "user_email", FILTER_SANITIZE_EMAIL);
$playerEmail = filter_input(INPUT_POST, "player_email", FILTER_SANITIZE_EMAIL);
// Strip slashes usually handled by WP, but safe to do for raw POST
$problemRaw = filter_input(INPUT_POST, "problem");
$problem = stripslashes($problemRaw); 

// Notification List
$registrationTeam = "web-administrator@neseniorsoftball.com, "; 
$registrationTeam .= "director_players@neseniorsoftball.com, "; 
$registrationTeam .= "director_communications@neseniorsoftball.com, "; 
$registrationTeam .= "director_finance@neseniorsoftball.com"; 

// Process Notification
if ($userLogin && $problem) {
    $notification = buildNotification($userLogin, $userEmail, $playerEmail, $problem);
    logNotification($notification['subject'], $notification['message']);
    
    // Assuming sendNotification is in common/generic-functions.php or common.php
    if(function_exists('sendNotification')) {
        sendNotification($registrationTeam, $notification['subject'], $notification['message']);
    } else {
        // Fallback
        mail($registrationTeam, $notification['subject'], $notification['message']);
    }
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Registration Exception</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Registration Status</h2>

    <div class="exception-card">
        <div class="icon-area">⚠️</div>
        <h3>Report Submitted</h3>
        
        <p>We encountered a discrepancy with your registration details. Don't worry—this has been logged and sent to the NSS Board for review.</p>
        
        <?php if (!empty($problem)) { ?>
        <div class="problem-box">
            <strong>Issue Reported:</strong><br>
            <?php echo esc_html($problem); ?>
        </div>
        <?php } ?>
        
        <p><strong>What happens next?</strong><br>
        The Board will investigate your account status. You can expect to be contacted within two business days.</p>
        
        <a href="/" class="ness-btn">Return to Home</a>
    </div>

</div>

<?php get_footer(); ?>
</body>
</html>