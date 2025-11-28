<?php
/**
 * Modernized Registration Form
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Modern Grid Form Layout (No Tables)
 * 3. Mobile Friendly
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

// Constants
define('POSITIONS', array(
    'P',  'C',
    '1B', '2B', 'SS', '3B',
    'LF', 'LCF', 'RCF','RF',
    'OF'));

define('MAX_POSITION_PREFERENCES', 3);

// --- Logic Functions ---

function getMatchingPlayer($player_id) {
    global $wpdb;
    // Prepare statement for safety
    $query = $wpdb->prepare("SELECT * FROM ness_players WHERE player_id = %d", $player_id);
    $player = $wpdb->get_row($query);
    
    if (!empty($wpdb->last_error)) {
        // In production, log this instead of dying
        return null;
    }
    return $player;
}

function isValidPosition($position) {
    return in_array($position, POSITIONS);
}

function createPositionOption($preferredPosition = NULL) {
    $selectClause = "<option value=\"\">(none)</option>" . PHP_EOL;
    foreach (POSITIONS as $position) {
        $selectedClause = (!empty($preferredPosition) && $preferredPosition === $position) ? "selected=\"selected\"" : "";
        $selectClause .= "<option value=\"$position\" $selectedClause>$position</option>" . PHP_EOL;
    }
    return $selectClause;
}

function createPositionOptionsArray($preferredPositionsString = "") {
    $options = array();
    $preferredPositions = explode('/', trim($preferredPositionsString));
    
    // What the player already chose
    foreach ($preferredPositions as $preferredPosition) {
        if (isValidPosition($preferredPosition)) {
            $options[] = createPositionOption($preferredPosition);        
        }
    }
    
    // Fill remaining slots
    for ($index = count($options); $index < MAX_POSITION_PREFERENCES; $index++) {
        $options[] = createPositionOption();        
    }
    return $options;
}

// --- CSS & JS Injection ---
?>
<style>
    :root {
        --theme-color: #588157;
        --theme-hover: #3a5a3a;
        --light-bg: #f9f9f9;
        --border-color: #ddd;
        --required-star: #e74c3c;
    }

    /* General Container */
    .ness-container {
        padding: 20px;
        background: #fff;
        max-width: 900px;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        color: #333;
    }

    h2 { color: var(--theme-color) !important; margin-top: 0; }
    h3 { margin-top: 25px; margin-bottom: 10px; font-size: 1.2rem; border-bottom: 2px solid var(--theme-color); padding-bottom: 5px; color: var(--theme-color); }

    /* Form Layout */
    .form-card {
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 25px;
    }

    .form-section-title {
        font-size: 1.1rem;
        font-weight: bold;
        margin-bottom: 15px;
        color: #444;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .form-section-hint {
        font-size: 0.85rem;
        font-weight: normal;
        color: #777;
        background: #eee;
        padding: 2px 8px;
        border-radius: 4px;
    }

    .form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 15px;
    }

    .form-group {
        flex: 1;
        min-width: 200px;
        display: flex;
        flex-direction: column;
    }
    
    .form-group.small { flex: 0 0 100px; min-width: 100px; }
    .form-group.medium { flex: 0 0 150px; min-width: 150px; }

    .form-group label {
        font-weight: 600;
        margin-bottom: 5px;
        font-size: 0.9rem;
        color: #555;
    }
    
    .required-mark { color: var(--required-star); margin-left: 3px; }

    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group input[type="date"],
    .form-group input[type="tel"],
    .form-group select {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 1rem;
        width: 100%;
        box-sizing: border-box;
    }
    
    .form-group input:focus, .form-group select:focus {
        border-color: var(--theme-color);
        outline: none;
    }
    
    /* Checkbox Group */
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }
    .checkbox-group input[type="checkbox"] {
        transform: scale(1.2);
        cursor: pointer;
    }
    .checkbox-group label {
        margin-bottom: 0;
        cursor: pointer;
        font-weight: normal;
    }

    /* Buttons */
    .ness-btn {
        background-color: var(--theme-color) !important;
        color: white !important;
        border: none;
        padding: 12px 30px;
        border-radius: 4px;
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

    /* Liability Text */
    .liability-box {
        background: #fdfdfd;
        border: 1px solid #eee;
        padding: 15px;
        max-height: 200px;
        overflow-y: auto;
        font-size: 0.9rem;
        margin-bottom: 15px;
        border-radius: 4px;
    }
    .liability-box ol { padding-left: 20px; }
    
    /* Alert Box */
    .alert-box {
        padding: 15px;
        background: #fff3cd;
        border: 1px solid #ffeeba;
        color: #856404;
        border-radius: 4px;
        margin-bottom: 20px;
    }

    /* Mobile Responsive */
    @media screen and (max-width: 768px) {
        .form-row { flex-direction: column; gap: 15px; }
        .form-group { width: 100%; }
        .form-group.small, .form-group.medium { flex: 1; }
    }
</style>

<script>
function isFormValid() {
    var f = document.RegistrationForm;
    
    // Mandatory Fields
    if (f.name_first.value === '' || f.name_last.value === '' || f.date_birth.value === '' || 
        f.email.value === '' || f.name_contact.value === '' || f.rel_contact.value === '' || 
        f.phone_contact.value === '') {
        alert('Please supply all mandatory fields (marked with *).');
        return false;              
    } 
    
    // Phone Check
    if (f.phone_day.value === '' && f.phone_eve.value === '') {
        alert('Please supply at least one phone number.');
        return false;
    }
    
    // Position Check
    if (f.position_1.value === '' && f.position_2.value === '' && f.position_3.value === '') {
        alert('Please supply at least one preferred position.');
        return false;
    }
    
    // Availability Check
    if (f.r_mon_games.value === '0' && f.r_wed_games.value === '0') {
        alert('Please select something other than zero/zero for "Availability".');
        return false;              
    } 
    
    // Liability Check
    if (!f.reg_accept.checked) {
        alert('Please acknowledge the "Player Liability Release" statement.');
        return false;
    }
    
    // Signature Check
    var signature = f.reg_sign.value.toLowerCase();
    var first = f.name_first.value.toLowerCase();
    var last = f.name_last.value.toLowerCase();
    
    if (signature.length === 0 || !signature.includes(first) || !signature.includes(last)) {
        alert('Please sign the form with your first and last name.');
        return false;
    }
    
    return true;
}
</script>

<?php

// --- Page Logic ---

ini_set('display_errors', 1);
error_reporting(E_ALL);

$season = isset($_REQUEST['season']) ? $_REQUEST['season'] : '';
if (empty($season)) {
    wp_die('<div class="ness-container" style="color:red;"><h2>FATAL ERROR</h2><p>Expected field "season" not provided.</p></div>');
}

$completeRedraft = (!empty($_REQUEST['complete_redraft']) && $_REQUEST['complete_redraft'] == "true");
$poolPlayer = (!empty($_REQUEST['pool_player']) && $_REQUEST['pool_player'] == "true");

// Game Commitment
$numberOfGames = computeGamesPerSeason($season);
$numberOfGamesOptions = numberOfGamesOptions($season);

// Returning Player?
$player = NULL;
$playerId = isset($_REQUEST['playerid']) ? $_REQUEST['playerid'] : null;
if (isset($playerId)) {
  $player = getMatchingPlayer($playerId);    
}

// Positions
$positionOptions = empty($player) ? createPositionOptionsArray() : createPositionOptionsArray($player->position);

?>
<!DOCTYPE html>
<html>
<head>
<title>Registration Form</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <h2>Registration Form</h2>
    
    <div class="alert-box">
        <strong>Notes:</strong> Fields marked with <span class="required-mark">*</span> are required.
    </div>

    <form name="RegistrationForm" onsubmit="return isFormValid()" action="registration-handler-v2.php" method="post">
        
        <!-- Pass Hidden Fields -->
        <?php if(function_exists('passHiddenFields')) passHiddenFields(); ?>
        
        <!-- 1. Personal Information -->
        <div class="form-card">
            <div class="form-section-title">Personal Information</div>
            
            <div class="form-row">
                <div class="form-group small">
                    <label>Player ID</label>
                    <input type="text" name="player_id" value="<?php echo isset($player) ? $player->player_id : ''; ?>" readonly style="background:#eee;">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>First Name <span class="required-mark">*</span></label>
                    <input type="text" name="name_first" value="<?php echo isset($player) ? $player->name_first : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Last Name <span class="required-mark">*</span></label>
                    <input type="text" name="name_last" value="<?php echo isset($player) ? $player->name_last : ''; ?>">
                </div>
                <div class="form-group small">
                    <label>Suffix</label>
                    <input type="text" name="name_suf" placeholder="Jr" value="<?php echo isset($player) ? $player->name_suf : ''; ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Birth Date <span class="required-mark">*</span></label>
                    <input type="date" name="date_birth" value="<?php echo isset($player) ? $player->date_birth : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Email <span class="required-mark">*</span></label>
                    <input type="email" name="email" value="<?php echo isset($player) ? $player->email : ''; ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Mobile Phone</label>
                    <input type="tel" name="phone_eve" placeholder="(123) 456-7890" value="<?php echo isset($player) ? formatPhone($player->phone_eve) : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Home Phone</label>
                    <input type="tel" name="phone_day" placeholder="(123) 456-7890" value="<?php echo isset($player) ? formatPhone($player->phone_day) : ''; ?>">
                </div>
            </div>
            <p style="font-size:0.8rem; margin-top:-10px; color:#666;">* At least one phone number is required.</p>

            <div class="form-row">
                <div class="form-group">
                    <label>Address Line 1</label>
                    <input type="text" name="addr1" value="<?php echo isset($player) ? $player->addr1 : ''; ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Address Line 2</label>
                    <input type="text" name="addr2" value="<?php echo isset($player) ? $player->addr2 : ''; ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" value="<?php echo isset($player) ? $player->city : ''; ?>">
                </div>
                <div class="form-group small">
                    <label>State</label>
                    <input type="text" name="state" maxlength="2" value="<?php echo isset($player) ? $player->state : ''; ?>">
                </div>
                <div class="form-group medium">
                    <label>Zip</label>
                    <input type="text" name="postal" value="<?php echo isset($player) ? $player->postal : ''; ?>">
                </div>
            </div>
        </div>

        <!-- 2. Emergency Contact -->
        <div class="form-card">
            <div class="form-section-title">
                Emergency Contact
                <span class="form-section-hint">Private Info</span>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Contact Name <span class="required-mark">*</span></label>
                    <input type="text" name="name_contact" value="<?php echo isset($player) ? $player->name_contact : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Relationship <span class="required-mark">*</span></label>
                    <input type="text" name="rel_contact" value="<?php echo isset($player) ? $player->rel_contact : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Contact Phone <span class="required-mark">*</span></label>
                    <input type="tel" name="phone_contact" value="<?php echo isset($player) ? formatPhone($player->phone_contact) : ''; ?>">
                </div>
            </div>
        </div>

        <!-- 3. Privacy Settings -->
        <div class="form-card">
            <div class="form-section-title">Website Privacy Settings</div>
            <div class="checkbox-group">
                <input type="checkbox" id="ok2pub_ph" name="ok2pub_ph" <?php if (isset($player) && $player->ok2pub_ph) echo 'checked'; elseif (!isset($player)) echo 'checked'; ?>>
                <label for="ok2pub_ph">OK to show your phone numbers?</label>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="ok2pub_email" name="ok2pub_email" <?php if (isset($player) && $player->ok2pub_email) echo 'checked'; elseif (!isset($player)) echo 'checked'; ?>>
                <label for="ok2pub_email">OK to show your email address?</label>
            </div>
        </div>

        <!-- 4. Jersey Preferences -->
        <div class="form-card">
            <div class="form-section-title">Jersey Preferences</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Jersey Size</label>
                    <input type="text" name="size" value="<?php echo isset($player) ? $player->size : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Preferred Number (e.g. 7/24/17 or Any)</label>
                    <input type="text" name="r_number_pref" value="<?php echo isset($player) ? $player->number_pref : ''; ?>">
                </div>
            </div>
        </div>

        <!-- 5. Playing Positions -->
        <div class="form-card">
            <div class="form-section-title">Playing Position Preference</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Gold (1st Choice)</label>
                    <select name="position_1"><?php echo $positionOptions[0];?></select>
                </div>
                <div class="form-group">
                    <label>Silver (2nd Choice)</label>
                    <select name="position_2"><?php echo $positionOptions[1];?></select>
                </div>
                <div class="form-group">
                    <label>Bronze (3rd Choice)</label>
                    <select name="position_3"><?php echo $positionOptions[2];?></select>
                </div>
            </div>
        </div>

        <!-- 6. Availability -->
        <div class="form-card">
            <div class="form-section-title">
                Availability
                <span class="form-section-hint">Total Games: <?php echo $numberOfGames; ?></span>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Monday Games</label>
                    <select name="r_mon_games"><?php echo $numberOfGamesOptions;?></select>
                </div>
                <div class="form-group">
                    <label>Wednesday Games</label>
                    <select name="r_wed_games"><?php echo $numberOfGamesOptions;?></select>
                </div>
            </div>
            <p style="font-size:0.85rem; color:#666; margin-top:-10px;">Select how many games you can realistically attend.</p>
        </div>

        <!-- 7. Draft Options -->
        <?php if (!$poolPlayer) { ?>
        <div class="form-card">
            <div class="form-section-title">League Options</div>
            <?php if ($completeRedraft) { ?>
                <input type="hidden" name="enter_draft" value="true">
                <p><strong>Note:</strong> This season is a complete re-draft.</p>
            <?php } else { 
                if (isset($player)) { ?>
                <div class="checkbox-group">
                    <input type="checkbox" id="enter_draft" name="enter_draft">
                    <label for="enter_draft">I would like to enter the draft (leave team).</label>
                </div>
            <?php } } ?>
            
            <div class="checkbox-group">
                <input type="checkbox" id="willing_to_manage" name="willing_to_manage">
                <label for="willing_to_manage">I am interested in managing a team.</label>
            </div>
        </div>
        <?php } ?>

        <!-- 8. Liability Release -->
        <div class="form-card">
            <h3>PLAYER LIABILITY RELEASE STATEMENT</h3>
            <div class="liability-box">
                <p>I voluntarily, of my own free will, elect to participate in the Nebraska Senior Softball League (to include any training sessions). I understand and accept there are risks and hazards associated with softball that may result in injury or death, due to weather, playing conditions, equipment, and/or other participants.</p>
                <p>My conduct, both on and off the field, will be positive and professional. I agree to:</p>
                <ol>
                  <li>abide by the Policies, Guidelines, and rules of the NSS league</li>
                  <li>assist, when needed, in performing assigned duties in connection with league operations</li>
                  <li>accept the decisions of the team manager, umpires and NSS board of directors in good sportsmanship</li>
                  <li>neither taunt nor degrade an opponent, teammate, or umpire</li>
                  <li>avoid body contact that may result in injury to others</li>
                  <li>never direct abusive or profane language at officials or opponents</li>
                  <li>exercise control over family members and friends as they relate to points 3, 4 and 6 above</li>
                  <li>not commit an act that would be considered unsportsmanlike conduct</li>
                </ol>
                <p>This statement releases, discharges, and forever holds harmless, Nebraska Senior Softball and its members from any liability resulting in injury, death, property damage, personal property loss, disability, loss of income or earning potential, and includes but not limited to the administration of First Aid, CPR, and/or Defibrillator use.</p>
            </div>

            <div class="checkbox-group" style="align-items:flex-start;">
                <input type="checkbox" id="reg_accept" name="reg_accept" style="margin-top:5px;">
                <label for="reg_accept">I agree, accept, and acknowledge the details within the Player Liability Release Statement which includes the risk associated with the sport; rules regarding conduct and behavior; and review of the formal <a href="http://www.neseniorsoftball.com/information/league-rules" target="_blank">NSS Rules and Guidelines</a>.</label>
            </div>

            <div class="form-group" style="margin-top:20px;">
                <label>Electronic Signature (Enter your First and Last Name)</label>
                <input type="text" name="reg_sign" placeholder="Type name to sign">
            </div>
        </div>

        <input class="ness-btn" type="submit" value="Submit Registration">

    </form>
</div>

<?php get_footer(); ?>
</body>
</html>