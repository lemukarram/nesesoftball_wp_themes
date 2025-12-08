<?php 
/**
 * Modernized Umpire Popup
 * Features:
 * 1. Robust WP Bootstrap
 * 2. Centralized Assets
 * 3. Responsive Form Layout
 * 4. Theme Color #588157
 */

define('WP_USE_THEMES', true);

// --- 1. Robust WordPress Bootstrap ---
// Check typical locations
$possible_paths = array(
    $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php',
    dirname(__FILE__) . '/../../../wp-load.php',
    dirname(__FILE__) . '/../../../../wp-load.php'
);

$loaded = false;
foreach ($possible_paths as $path) {
    if (file_exists($path)) {
        require_once($path);
        $loaded = true;
        break;
    }
}

if (!$loaded) {
    die("Error: Could not find wp-load.php");
}

// --- 2. Dependencies ---
$common_dir = dirname(__FILE__) . "/"; // Current dir is common
require_once($common_dir . 'generic-functions.php');
if(file_exists($common_dir . 'assets.php')) require_once($common_dir . 'assets.php');

// --- Logic ---
$season = isset($_GET['season']) ? $_GET['season'] : get_latest_season();

// Fetch Umpire List for auto-fill
// Assuming get_ump_info_list exists in generic-functions or included files
$umparray = (function_exists('get_ump_info_list')) ? get_ump_info_list($season) : array();

?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo get_bloginfo('name'); ?> - Umpire Info</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Load Shared Assets -->
    <?php if(function_exists('load_ness_assets')) load_ness_assets(); ?>

    <style>
        /* Local Overrides for Popup Context */
        body { background-color: #f5f5f5; padding: 20px; }
        .ness-container { max-width: 600px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); border-radius: 8px; }
        
        .hidden-data { display: none; }
        
        .form-section-title {
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
            font-weight: bold;
            color: var(--theme-color);
        }
        
        .instruct { font-size: 0.8rem; color: #888; font-weight: normal; margin-left: 5px; }
        
        /* Grid tweaks */
        .form-row { display: flex; gap: 15px; margin-bottom: 15px; }
        .form-group { flex: 1; display: flex; flex-direction: column; }
        .form-group label { font-weight: 600; margin-bottom: 5px; font-size: 0.9rem; }
        .form-group.small { flex: 0 0 80px; }
        
        input[type="text"] { width: 100%; }
        
        /* Experience Checkboxes style */
        .exp-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            background: #fafafa;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #eee;
        }
        .exp-item { display: flex; align-items: center; gap: 5px; }
        .exp-item input { width: 50px; text-align: center; }
        .exp-item label { margin: 0; font-weight: normal; }

        @media (max-width: 600px) {
            .form-row { flex-direction: column; gap: 10px; }
            body { padding: 10px; }
        }
    </style>
</head>
<body>

<div class="ness-container">
    <h3 style="text-align:center; color:var(--theme-color); margin-top:0;">Umpire Information</h3>

    <form method="post" id="umpform" action="javascript:onsubmit()">
        
        <!-- Hidden Data Store for Auto-fill -->
        <div class="hidden-data">
            <?php foreach ($umparray as $k) { 
                $unum = $k['number_pref']; 
            ?>
            <input type="hidden" id="uinfo_f<?php echo $unum?>" value="<?php echo $k['name_first']?>" />
            <input type="hidden" id="uinfo_l<?php echo $unum?>" value="<?php echo $k['name_last']?>" />
            <input type="hidden" id="uinfo_db<?php echo $unum?>" value="<?php echo $k['dob']?>" />
            <input type="hidden" id="uinfo_ct<?php echo $unum?>" value="<?php echo $k['city']?>" />
            <input type="hidden" id="uinfo_st<?php echo $unum?>" value="<?php echo $k['state']?>" />
            <input type="hidden" id="uinfo_ph<?php echo $unum?>" value="<?php echo $k['phone_eve']?>" />
            <input type="hidden" id="uinfo_as<?php echo $unum?>" value="<?php echo $k['exp_asa']?>" />
            <input type="hidden" id="uinfo_ns<?php echo $unum?>" value="<?php echo $k['exp_nss']?>" />
            <input type="hidden" id="uinfo_nh<?php echo $unum?>" value="<?php echo $k['exp_nhcs']?>" />
            <input type="hidden" id="uinfo_us<?php echo $unum?>" value="<?php echo $k['exp_usssa']?>" />
            <?php } ?>
        </div>

        <!-- Form Fields -->
        <div class="form-row">
            <div class="form-group small">
                <label for="umpseason">Season</label>
                <input name="umpseason" id="umpseason" type="text" value="<?php echo $season ?>" onchange="clearNames()"/>
            </div>
            <div class="form-group small">
                <label for="umpid">Umpire #</label>
                <input name="umpid" id="umpid" type="text" onchange="setinfo(this.value)" placeholder="ID" />
            </div>
            <div class="form-group">
                <label for="umpphone">Phone <span class="instruct">(xxxxxxxxxx)</span></label>
                <input name="umpphone" id="umpphone" type="text" />
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="umpfname">First Name</label>
                <input name="umpfname" id="umpfname" type="text" />
            </div>
            <div class="form-group">
                <label for="umplname">Last Name</label>
                <input name="umplname" id="umplname" type="text" />
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="umpcity">Home Town</label>
                <input name="umpcity" id="umpcity" type="text" />
            </div>
            <div class="form-group small">
                <label for="umpstate">State</label>
                <input name="umpstate" id="umpstate" type="text" maxlength="2" />
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="umpdob">Date of Birth <span class="instruct">(YYYY-MM-DD)</span></label>
                <input name="umpdob" id="umpdob" type="text" />
            </div>
        </div>

        <div class="form-section-title">Experience Years</div>
        <div class="exp-group">
            <div class="exp-item">
                <label for="umpasa">ASA:</label>
                <input name="umpasa" id="umpasa" type="text" />
            </div>
            <div class="exp-item">
                <label for="umpnss">NSS:</label>
                <input name="umpnss" id="umpnss" type="text" />
            </div>
            <div class="exp-item">
                <label for="umpnhcs">NHCS:</label>
                <input name="umpnhcs" id="umpnhcs" type="text" />
            </div>
            <div class="exp-item">
                <label for="umpusssa">USSSA:</label>
                <input name="umpusssa" id="umpusssa" type="text" />
            </div>
        </div>

        <div style="margin-top:25px; display:flex; gap:10px; justify-content:center;">
            <input type="submit" class="ness-btn" value="Enter / Save"/>
            <input type="button" class="ness-btn ness-btn-secondary" onclick="closeWindow()" value="Cancel"/>
        </div>

    </form>
</div>

<script type="text/javascript">
    
    function closeWindow() {
        // Handle both popup and iframe scenarios
        if (window.parent && window.parent.closeNessPopup) {
            window.parent.closeNessPopup();
        } else {
            window.close();
        }
    }

    function onsubmit(){
        var formobj = document.getElementById("umpform");
        
        // Build JSON object safely
        var data = {
            id: formobj.elements["umpid"].value,
            season: formobj.elements["umpseason"].value,
            phone: formobj.elements["umpphone"].value,
            fname: formobj.elements["umpfname"].value,
            lname: formobj.elements["umplname"].value,
            city: formobj.elements["umpcity"].value,
            st: formobj.elements["umpstate"].value,
            asa: formobj.elements["umpasa"].value,
            nss: formobj.elements["umpnss"].value,
            nhcs: formobj.elements["umpnhcs"].value,
            usssa: formobj.elements["umpusssa"].value,
            dob: formobj.elements["umpdob"].value
        };
        
        var inputsjson = JSON.stringify(data);
        
        // Determine target window (Opener for popups, Parent for iframes)
        var targetWindow = window.opener || window.parent;
        
        if(targetWindow) {
            var href = targetWindow.location.href;
            var parts = href.split("?");
            var newHref = parts[0] + "?umpinputs=" + encodeURIComponent(inputsjson);
            targetWindow.location.href = newHref;
            closeWindow();
        } else {
            alert("Error: Cannot find parent window to update.");
        }
    }
    
    function setinfo(num){ 
        // Get values from hidden inputs based on ID (num)
        var fields = ['fname', 'lname', 'dob', 'city', 'state', 'phone', 'asa', 'nss', 'nhcs', 'usssa'];
        var map = {
            'fname': 'f', 'lname': 'l', 'dob': 'db', 'city': 'ct', 'state': 'st', 
            'phone': 'ph', 'asa': 'as', 'nss': 'ns', 'nhcs': 'nh', 'usssa': 'us'
        };

        // Check if data exists for this ID
        var checkElem = document.getElementById("uinfo_f" + num);
        
        if(checkElem) {
            // Populate form
            document.getElementById("umpfname").value = document.getElementById("uinfo_f" + num).value;
            document.getElementById("umplname").value = document.getElementById("uinfo_l" + num).value;
            document.getElementById("umpdob").value = document.getElementById("uinfo_db" + num).value;
            document.getElementById("umpcity").value = document.getElementById("uinfo_ct" + num).value;
            document.getElementById("umpstate").value = document.getElementById("uinfo_st" + num).value;
            document.getElementById("umpphone").value = document.getElementById("uinfo_ph" + num).value;
            document.getElementById("umpasa").value = document.getElementById("uinfo_as" + num).value;
            document.getElementById("umpnss").value = document.getElementById("uinfo_ns" + num).value;
            document.getElementById("umpnhcs").value = document.getElementById("uinfo_nh" + num).value;
            document.getElementById("umpusssa").value = document.getElementById("uinfo_us" + num).value;
        } else {
            // Clear form if ID not found (new umpire?)
            clearNames();
        }
    }
    
    function clearNames(){
        var fields = ["umpfname", "umplname", "umpdob", "umpcity", "umpstate", "umpphone", "umpasa", "umpnss", "umpnhcs", "umpusssa"];
        fields.forEach(function(id) {
            var el = document.getElementById(id);
            if(el) el.value = "";
        });
    }
</script>

</body>
</html>