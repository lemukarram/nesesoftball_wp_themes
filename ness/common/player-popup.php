<?php 
/**
 * Modernized Player Popup
 * Replaces legacy table layout with Responsive Flexbox/Grid
 * Theme Color: #588157
 */

// --- 1. Robust WordPress Bootstrap ---
// Fixes "require(../../../../wp-load.php)" issues
$path_to_wp = $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php';
if ( file_exists( $path_to_wp ) ) {
    require_once( $path_to_wp );
} else {
    // Fallback for weird server configs
    require_once( dirname( __FILE__ ) . '/../../../../wp-load.php' );
}

require_once("generic-functions.php");

// --- 2. Logic Functions ---

function getBirthYear($date) {
    $parts = explode('-', $date);
    return $parts[0];
}

function getPlayerPopupData($playerId) {
    global $wpdb;
    // Prepare statement to prevent SQL injection (Best Practice)
    $query = $wpdb->prepare("SELECT * FROM ness_players WHERE player_id = %d", $playerId);
    $player = $wpdb->get_row($query);
    return $player;
}

function getPlayerImage($lastName, $firstName) {
    $image = strtolower("{$lastName}_{$firstName}.jpg");
    // Define path relative to web root for checking existence
    $absPath = $_SERVER['DOCUMENT_ROOT'] . "/images/players/{$image}";
    
    if (!file_exists($absPath)) {
        $image = "cameo.jpg";
    }    
    return $image;
}

function determinePhone($phoneNumber, $okToPublish, $showContactInfo) {
    $phoneText = NULL;
    if ($phoneNumber != NULL) {
        if ($okToPublish || $showContactInfo ) {
            $phoneText = formatPhone($phoneNumber); 
        } else {
            $phoneText = '<span class="restricted">restricted</span>';     
        }
    }
    return $phoneText;
}

function determineEmail($email, $okToPublish, $showContactInfo) {
    $emailText = NULL;
    if ($email != NULL) {
        if ($okToPublish || $showContactInfo ) {
            // antispambot() encodes the email address to fool spambots
            $emailText = "<a href='mailto://" . antispambot($email) . "'>" . antispambot($email) . "</a>";
        } else {
            $emailText = '<span class="restricted">restricted</span>';
        }
    }
    return $emailText;
}

// --- 3. Initialization ---

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_NOTICE);

if (!empty($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitize input
} else {
    wp_die("Fatal error: no player-id supplied.");
}

$player = getPlayerPopupData($id);

if (!$player) {
    wp_die("Player not found.");
}

$age = date("Y") - getBirthYear($player->date_birth);
$lname = trim($player->name_last);
$fname = trim($player->name_first);
$fullName = $fname . ' ' . $lname;
$image = getPlayerImage($lname, $fname);
$positions = strtoupper($player->position);

$showContactInfo = is_user_logged_in() && userIsCoachOrHigher();

if ($showContactInfo) {
    if ($player->name_contact != NULL) {
        $emercontact = $player->name_contact;
        $emerphone = formatPhone($player->phone_contact);
    } else {
        $emerphone = '-';
        $emercontact = '-';
    }
} else {
    $emercontact = '<span class="restricted">restricted</span>';
    $emerphone = '<span class="restricted">restricted</span>';
}

$mobilePhone = determinePhone($player->phone_eve, $player->ok2pub_ph, $showContactInfo);
$homePhone = determinePhone($player->phone_day, $player->ok2pub_ph, $showContactInfo);
$email = determineEmail($player->email, $player->ok2pub_email, $showContactInfo);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $fullName; ?> - <?php bloginfo('name'); ?></title>
    
    <style>
        :root {
            --theme-color: #588157 !important;
            --theme-hover: #3a5a3a !important;
            --text-color: #333 !important;
            --bg-color: #f4f4f4 !important;
            --card-bg: #ffffff !important;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
            margin: 0;
            padding: 20px;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            box-sizing: border-box;
        }

        /* Card Container */
        .player-card {
            background: var(--card-bg);
            width: 100%;
            max-width: 800px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            margin-top:25px;
        }

        /* Header */
        .card-header {
            background-color: var(--theme-color);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .card-header h1 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .card-header span {
            font-size: 0.9rem;
            opacity: 0.9;
            display: block;
            margin-top: 5px;
        }

        /* Content Grid */
        .card-body {
            display: flex;
            flex-wrap: wrap;
            padding: 20px;
            gap: 30px;
        }

        /* Left Column: Image */
        .player-image {
            flex: 1 1 300px; /* Grow, shrink, base width */
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .player-image img {
            width: 100%;
            max-width: 300px;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            object-fit: cover;
            border: 1px solid #ddd;
        }

        /* Right Column: Stats */
        .player-stats {
            flex: 1 1 300px;
        }

        /* Modern Table for Stats */
        .stats-table {
            width: 100%;
            border-collapse: collapse;
        }

        .stats-table th, 
        .stats-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        .stats-table th {
            color: #666;
            font-weight: 600;
            width: 40%;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stats-table td {
            color: var(--text-color);
            font-weight: 500;
        }

        .stats-table tr:last-child td,
        .stats-table tr:last-child th {
            border-bottom: none;
        }

        .restricted {
            font-style: italic;
            color: #999;
            font-size: 0.9em;
        }

        a {
            color: var(--theme-color);
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }

        /* Footer / Close Button */
        .card-footer {
            padding: 20px;
            text-align: center;
            background: #fafafa;
            border-top: 1px solid #eee;
        }

        .close-btn {
            display: inline-block;
            background-color: var(--theme-color);
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.2s;
            cursor: pointer;
            border: none;
            font-size: 1rem;
        }

        .close-btn:hover {
            background-color: var(--theme-hover);
            text-decoration: none;
        }

        /* Mobile Adjustments */
        @media (max-width: 600px) {
            body {
                padding: 10px;
                align-items: flex-start; /* Allow scrolling on small screens */
            }
            
            .card-body {
                flex-direction: column;
                gap: 20px;
                padding: 15px;
            }

            .player-image {
                justify-content: center;
            }
            
            .card-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <div class="player-card">
        <div class="card-header">
            <h1><?php echo $fullName; ?></h1>
            <span>Player ID: <?php echo $id; ?></span>
        </div>

        <div class="card-body">
            <!-- Left Column: Image -->
            <div class="player-image">
                <img src="/images/players/<?php echo $image; ?>" alt="<?php echo $fullName; ?>" onerror="this.src='/images/players/cameo.jpg'">
            </div>

            <!-- Right Column: Stats -->
            <div class="player-stats">
                <table class="stats-table">
                    <tr>
                        <th>Age</th>
                        <td><?php echo $age; ?></td>
                    </tr>
                    <tr>
                        <th>Hometown</th>
                        <td><?php echo $player->city . ', ' . $player->state; ?></td>
                    </tr>
                    <tr>
                        <th>Positions</th>
                        <td><?php echo $positions; ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo $email; ?></td>
                    </tr>
                    <tr>
                        <th>Home Phone</th>
                        <td><?php echo $homePhone; ?></td>
                    </tr>
                    <tr>
                        <th>Mobile</th>
                        <td><?php echo $mobilePhone; ?></td>
                    </tr>
                    
                    <!-- Emergency Contact Section -->
                    <tr>
                        <th colspan="2" style="background: #f9f9f9; padding-top: 15px; padding-bottom:5px; border-bottom:none; color: var(--theme-color);">Emergency Contact</th>
                    </tr>
                    <tr>
                        <th>Name</th>
                        <td><?php echo $emercontact; ?></td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td><?php echo $emerphone; ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card-footer">
            <button onclick="window.close()" class="close-btn">Close Window</button>
        </div>
    </div>

</body>
</html>