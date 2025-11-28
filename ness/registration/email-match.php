<?php
/**
 * Modernized Email Match Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Styled Search & Result Cards
 * 3. Responsive UI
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
// Adjust paths based on location
if (file_exists(dirname(__FILE__) . "/../common/generic-functions.php")) {
    require_once(dirname(__FILE__) . "/../common/generic-functions.php");
}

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
        max-width: 600px;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        color: #333;
    }

    h2 { color: var(--theme-color) !important; margin-top: 0; text-align: center; margin-bottom: 30px; }

    /* Cards */
    .search-card, .result-card {
        background: var(--light-bg);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 30px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    
    .result-card { text-align: center; background: #fff; border-top: 5px solid #ccc; }
    .result-found { border-top-color: var(--theme-color); }
    .result-missing { border-top-color: #dc3545; }

    /* Form Elements */
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
        color: #555;
    }
    
    input[type="email"] {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 1rem;
        box-sizing: border-box;
    }
    input[type="email"]:focus {
        border-color: var(--theme-color);
        outline: none;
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
        width: 100%;
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
    }
    
    .ness-btn-secondary {
        background-color: transparent !important;
        border: 1px solid #ccc !important;
        color: #666 !important;
        margin-top: 15px;
    }
    .ness-btn-secondary:hover {
        background-color: #eee !important;
    }

    /* Icons */
    .result-icon {
        font-size: 3rem;
        margin-bottom: 15px;
        display: block;
    }
    .icon-found { color: var(--theme-color); }
    .icon-missing { color: #dc3545; }

    /* Advisory Box */
    .advisory-box {
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border-left: 5px solid;
    }
    .advisory-error { background: #f8d7da; border-color: #dc3545; color: #721c24; }
</style>

<?php

// --- Page Logic ---

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE);

$userAllowed = false;
if (is_user_logged_in()) {
    $userAllowed = userIsBoardOrHigher();
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Email Match</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Player Email Lookup</h2>

    <?php if (!$userAllowed) { ?>
        <div class="advisory-box advisory-error">
            <h3>Access Denied</h3>
            <p>You must be a board member or higher to use this tool.</p>
            <p>You must <a href="<?php echo wp_login_url(get_permalink()); ?>">log in</a> with appropriate permissions.</p>
        </div>
    <?php 
    get_footer();
    exit;
    } ?>

    <?php
    $emailAddress = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    
    if (!empty($emailAddress)) {
        
        // --- VIEW: Result ---
        
        // Assuming findPlayerByEmail is in generic-functions.php
        $player = (function_exists('findPlayerByEmail')) ? findPlayerByEmail($emailAddress) : null;
        
        if (empty($player)) {
            ?>
            <div class="result-card result-missing">
                <span class="result-icon icon-missing">✕</span>
                <h3>No Match Found</h3>
                <p>We could not find any player associated with:</p>
                <p style="font-weight:bold; font-size:1.1rem;"><?php echo esc_html($emailAddress); ?></p>
                
                <form method="post" action="">
                    <button type="submit" class="ness-btn ness-btn-secondary">Search Again</button>
                </form>
            </div>
            <?php
        } else {
            $playerName = $player['name'];
            ?>
            <div class="result-card result-found">
                <span class="result-icon icon-found">✓</span>
                <h3>Match Found!</h3>
                <p>The email <strong><?php echo esc_html($emailAddress); ?></strong> belongs to:</p>
                <h2 style="color:#333 !important; border:none; margin:10px 0;"><?php echo esc_html($playerName); ?></h2>
                
                <form method="post" action="">
                    <button type="submit" class="ness-btn ness-btn-secondary">Search Another</button>
                </form>
            </div>
            <?php
        }
        
    } else {
        
        // --- VIEW: Search Form ---
        ?>
        <div class="search-card">
            <form method="POST">
                <div class="form-group">
                    <label for="email">Enter Email Address</label>
                    <input type="email" id="email" name="email" placeholder="e.g. player@example.com" required>
                </div>
                <button type="submit" class="ness-btn">Find Player</button>
            </form>
        </div>
        <?php 
    } 
    ?>

</div>

<?php get_footer(); ?>
</body>
</html>