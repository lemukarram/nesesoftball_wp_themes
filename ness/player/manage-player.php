<?php
/**
 * Modernized Manage Player Dashboard
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Visual Action Grid (Cards instead of Radio Buttons)
 * 3. Unified Form Routing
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

// Define Constants for Actions
define("DELETE", 'delete_registration');
define("PLAYER", 'edit_player');
define("REGISTRATION", 'edit_registration');
define("HISTORY", 'history');
define("MAILING", 'mailing_address');

// --- Logic Functions ---

function getAllPlayerNames() {
    global $wpdb;
    $query = "SELECT CONCAT(TRIM(name_first), ' ', TRIM(name_last)) as name FROM ness_players ORDER BY name_first";
    $results = $wpdb->get_results($query);
    $names = array();
    foreach ($results as $player) {        
        $names[] = $player->name;
    }
    return $names;
}

// --- CSS & JS Injection ---
?>
<!-- jQuery UI CSS -->
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<style>
    :root {
        --theme-color: #588157 !important;
        --theme-hover: #3a5a3a !important;
        --light-bg: #f9f9f9 !important;
        --card-border: #e0e0e0 !important;
        --card-hover-border: #588157 !important;
    }

    /* General Container */
    .ness-container {
        padding: 20px;
        background: #fff;
        max-width: 900px;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    h2 { color: var(--theme-color) !important; margin-top: 0; text-align: center; }
    
    /* Search Bar */
    .search-section {
        background: var(--light-bg);
        padding: 30px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .search-input-wrapper {
        position: relative;
        max-width: 500px;
        margin: 0 auto;
    }
    
    input#tags {
        width: 100%;
        padding: 15px;
        font-size: 1.1rem;
        border: 2px solid #ccc;
        border-radius: 50px;
        outline: none;
        transition: border-color 0.3s;
        text-align: center;
    }
    
    input#tags:focus {
        border-color: var(--theme-color);
        box-shadow: 0 0 0 3px rgba(88, 129, 87, 0.1);
        color: var(--light-bg) !important;
    }

    /* Autocomplete Styling Override */
    .ui-autocomplete {
        border-radius: 0 0 8px 8px;
        border: 1px solid #ccc;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        max-height: 200px;
        overflow-y: auto;
        overflow-x: hidden;
    }
    .ui-menu-item-wrapper.ui-state-active {
        background: var(--theme-color) !important;
        color: white !important;
        border: none !important;
    }

    /* Action Grid */
    .action-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    /* Hidden Radio Button Trick */
    .action-option input[type="radio"] {
        display: none;
    }

    .action-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 25px;
        border: 2px solid var(--card-border);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #fff;
        height: 100%;
        color: #555;
    }

    .action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-color: #b0c4b0;
    }

    /* Selected State */
    .action-option input[type="radio"]:checked + .action-card {
        border-color: var(--theme-color);
        background-color: #f0f8f0;
        color: var(--theme-color);
    }

    .card-icon {
        font-size: 2rem;
        margin-bottom: 10px;
        color: var(--theme-color);
    }
    
    .card-title {
        font-weight: 600;
        font-size: 1rem;
    }

    /* Buttons */
    .ness-btn {
        background-color: var(--theme-color) !important;
        color: white !important;
        border: none;
        padding: 12px 40px;
        border-radius: 50px;
        cursor: pointer;
        font-weight: bold;
        transition: background 0.3s;
        text-transform: uppercase;
        font-size: 1rem;
        display: inline-block;
        margin-top: 10px;
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
    }

    /* Advisory Box */
    .advisory-box {
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border-left: 5px solid;
    }
    .advisory-error { background: #f8d7da; border-color: #dc3545; color: #721c24; }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

<?php

// --- Page Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE);

if (!userIsCoachOrHigher()) {
    wp_die('<div class="ness-container advisory-box advisory-error"><h3>Access Denied</h3><p>You must be logged in as a manager or higher to use this page.</p></div>');
}

$playerNames = getAllPlayerNames();
$isAdmin = userIsEditorOrHigher();

?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Player</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Manage Player Dashboard</h2>

    <form name="mpform" method="post" onsubmit="return handleDispatch();">
        
        <!-- Search Section -->
        <div class="search-section">
            <label for="tags" style="display:block; margin-bottom:10px; font-weight:bold; color:#555;">Find Player</label>
            <div class="search-input-wrapper">
                <input name="player_name" id="tags" placeholder="Start typing name..." required autocomplete="off">
            </div>
        </div>

        <!-- Action Grid -->
        <div class="action-grid">
            
            <!-- 1. Player History -->
            <label class="action-option">
                <input type="radio" name="action" value="<?php echo HISTORY; ?>" checked>
                <div class="action-card">
                    <div class="card-icon">📅</div>
                    <div class="card-title">Playing History</div>
                </div>
            </label>

            <!-- 2. Mailing Address -->
            <label class="action-option">
                <input type="radio" name="action" value="<?php echo MAILING; ?>">
                <div class="action-card">
                    <div class="card-icon">✉️</div>
                    <div class="card-title">Mailing Address</div>
                </div>
            </label>

            <?php if ($isAdmin) { ?>
                <!-- 3. Edit Player Profile -->
                <label class="action-option">
                    <input type="radio" name="action" value="<?php echo PLAYER; ?>">
                    <div class="action-card">
                        <div class="card-icon">👤</div>
                        <div class="card-title">Edit Profile</div>
                    </div>
                </label>

                <!-- 4. Edit Registration -->
                <label class="action-option">
                    <input type="radio" name="action" value="<?php echo REGISTRATION; ?>">
                    <div class="action-card">
                        <div class="card-icon">📝</div>
                        <div class="card-title">Edit Registration</div>
                    </div>
                </label>

                <!-- 5. Delete Registration -->
                <label class="action-option">
                    <input type="radio" name="action" value="<?php echo DELETE; ?>">
                    <div class="action-card">
                        <div class="card-icon" style="color:#dc3545;">🗑️</div>
                        <div class="card-title">Delete Registration</div>
                    </div>
                </label>
            <?php } ?>
            
        </div>

        <div style="text-align:center;">
            <button class="ness-btn" type="submit">Proceed</button>
        </div>

    </form>

</div>

<script>
    // Initialize Autocomplete
    $( function() {
        var availableTags = <?php echo json_encode($playerNames); ?>;
        $( "#tags" ).autocomplete({
            source: availableTags,
            minLength: 2
        });
    });

    // Form Dispatcher Logic
    function handleDispatch() {
        var form = document.mpform;
        var selectedAction = document.querySelector('input[name="action"]:checked').value;
        var destination = "";

        switch(selectedAction) {
            case '<?php echo HISTORY; ?>':
                destination = "player-history.php";
                break;
            case '<?php echo MAILING; ?>':
                // We modernized mailing-address.php to be a standalone page accepting POST
                destination = "mailing-address.php"; 
                break;
            case '<?php echo PLAYER; ?>':
                // We modernized edit-player.php to expect action='edit_player'
                destination = "edit-player.php";
                break;
            case '<?php echo REGISTRATION; ?>':
                destination = "edit-registration.php";
                break;
            case '<?php echo DELETE; ?>':
                destination = "delete-registration.php";
                break;
            default:
                alert("Action not supported.");
                return false;
        }

        form.action = destination;
        return true;
    }
</script>

<?php get_footer(); ?>
</body>
</html>