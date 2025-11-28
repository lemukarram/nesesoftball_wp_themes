<?php
/**
 * Modernized Contact Subs Page
 * Features:
 * 1. Robust WP Bootstrap
 * 2. One-click Copy for Emails
 * 3. Responsive Phone Table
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
// Use robust paths based on the current file location
require_once(dirname(__FILE__) . '/common.php');

// Security Check
if ('POST' != $_SERVER['REQUEST_METHOD']) {
    wp_die('Error: Direct access prohibited. Please use the Find Subs form.');
}

// --- CSS & JS Injection ---
?>
<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css">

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
        max-width: 100%;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    h3 { color: var(--theme-color) !important; margin-top: 25px; margin-bottom: 10px; }
    
    /* Buttons */
    .ness-btn {
        background-color: var(--theme-color) !important;
        color: white !important;
        border: none;
        padding: 8px 16px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        transition: background 0.3s;
        text-transform: uppercase;
        font-size: 0.85rem;
        display: inline-block;
        text-decoration: none;
    }
    .ness-btn:hover {
        background-color: var(--theme-hover) !important;
    }
    
    .ness-btn-outline {
        background-color: transparent !important;
        border: 1px solid var(--theme-color) !important;
        color: var(--theme-color) !important;
    }
    .ness-btn-outline:hover {
        background-color: #f0f8f0 !important;
    }

    /* Text Area Section */
    .email-box-container {
        position: relative;
        margin-bottom: 30px;
    }
    
    textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        background-color: #f8f9fa;
        font-family: monospace;
        font-size: 0.95rem;
        resize: vertical;
    }
    
    .copy-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 5px;
    }

    /* DataTables Customization */
    table.dataTable thead th {
        background-color: var(--theme-color) !important;
        color: white !important;
        padding: 12px;
    }

    /* Mobile Card View */
    @media screen and (max-width: 768px) {
        table.dataTable thead { display: none; }
        
        table.dataTable tbody tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-top: 4px solid var(--theme-color) !important;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            background: #fff;
            padding: 15px;
        }
        
        table.dataTable tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding: 10px 0;
            text-align: right;
        }
        
        table.dataTable tbody td:last-child { border-bottom: none; }

        /* Label injection */
        table.dataTable tbody td:before {
            content: attr(data-label);
            font-weight: bold;
            color: #555;
            text-align: left;
            margin-right: 15px;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        
        /* Make Name stand out */
        table.dataTable tbody td[data-label="Name"] {
            font-size: 1.1em;
            color: var(--theme-color);
            justify-content: center;
            border-bottom: 2px solid #eee;
            margin-bottom: 5px;
            font-weight: bold;
        }
        table.dataTable tbody td[data-label="Name"]:before { display: none; }
        
        /* Phone Links */
        .phone-link {
            color: #333;
            text-decoration: none;
            padding: 5px 10px;
            background: #f0f0f0;
            border-radius: 15px;
        }
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    $('#contactTable').DataTable({
        responsive: true,
        paging: false,
        searching: false,
        info: false,
        ordering: true
    });
});

function copyEmails() {
    var copyText = document.getElementById("emailList");
    copyText.select();
    copyText.setSelectionRange(0, 99999); /* For mobile devices */
    document.execCommand("copy");
    
    var btn = document.getElementById("copyBtn");
    var originalText = btn.innerText;
    btn.innerText = "Copied!";
    btn.style.backgroundColor = "#3a5a3a"; // Darker green feedback
    
    setTimeout(function(){
        btn.innerText = originalText;
        btn.style.backgroundColor = ""; // Reset
    }, 2000);
}
</script>

<?php

// --- Logic Functions ---

function getContactInfo($pids) {
    global $wpdb;
    
    // Safety check for array
    if(!is_array($pids)) {
        return array();
    }

    $select = "
        SELECT CONCAT(name_first, ' ', name_last) full_name,
               email,
               phone_day,
               phone_eve
        FROM ness_players ";

    // Use WP's built-in placeholders generation for safety
    $placeholders = implode(',', array_fill(0, count($pids), '%d'));
    $query = "$select WHERE player_id IN ($placeholders)";
    
    $fleshedOutQuery = $wpdb->prepare($query, $pids);
    
    $results = $wpdb->get_results($fleshedOutQuery);
    $contactInfo = array();
    
    foreach($results as $result) {
        $contactInfo[] = array("name"=>$result->full_name,
                               "email"=>$result->email, 
                               "home"=>$result->phone_day,
                               "mobile"=>$result->phone_eve);
    }
    return $contactInfo;
}

function generateEmailContacts($contactInfo) {
    $emailAddresses = array();
    foreach($contactInfo as $contact) {
        if (!empty($contact['email'])) {
            $emailAddresses[] = $contact['name'] . " <" . $contact['email'] . ">";
        }
    }
    return implode(", ", $emailAddresses);
}

// --- Page Logic ---

$pids = isset($_REQUEST['pid']) ? $_REQUEST['pid'] : array();
$contactInfo = getContactInfo($pids);
$emailAddressString = generateEmailContacts($contactInfo);

?>
<!DOCTYPE html>
<html>
<head>
<title>Contact Subs</title> 
</head>
<body>

<!-- Get default WordPress HTML header -->
<?php get_header(); ?>

<div class="ness-container">

    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2 style="color:var(--theme-color) !important; margin:0;">Contact Details</h2>
        <a href="javascript:history.back()" class="ness-btn ness-btn-outline">Back to Search</a>
    </div>

    <!-- Email Section -->
    <h3>Email Addresses</h3>
    <div class="email-box-container">
        <textarea id="emailList" rows="4" readonly><?php echo esc_textarea($emailAddressString); ?></textarea>
        <div class="copy-actions">
            <button id="copyBtn" class="ness-btn" onclick="copyEmails()">Copy to Clipboard</button>
        </div>
        <p style="font-size:0.85rem; color:#666; margin-top:5px;">
            <i style="color:var(--theme-color);">Tip:</i> Copy these into the 'To' or 'Bcc' field of your email client.
        </p>
    </div>
    
    <!-- Phone Section -->
    <h3>Phone Numbers</h3>
    
    <table id="contactTable" class="display responsive nowrap" style="width:100%">
      <thead>
        <tr>
            <th>Name</th>
            <th>Mobile Phone</th>
            <th>Home Phone</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($contactInfo as $contact): ?>
            <tr>
                <td data-label="Name"><?php echo $contact['name']; ?></td>
                <td data-label="Mobile">
                    <?php 
                        $mob = formatPhone($contact['mobile']);
                        // Clean phone for tel link
                        $mobClean = preg_replace('/[^0-9]/', '', $mob);
                        echo $mob ? "<a href='tel:$mobClean' class='phone-link'>$mob</a>" : "-";
                    ?>
                </td>
                <td data-label="Home">
                    <?php 
                        $home = formatPhone($contact['home']);
                        $homeClean = preg_replace('/[^0-9]/', '', $home);
                        echo $home ? "<a href='tel:$homeClean' class='phone-link'>$home</a>" : "-";
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

</div>

<?php get_footer(); ?>
</body>
</html>