<?php
/**
 * Asset Loader
 * Call load_ness_assets() at the top of your page to inject 
 * CSS, jQuery, DataTables, and Popup logic.
 */

function load_ness_assets() {
    // Force absolute path from web root to ensure images/css load correctly from any subfolder
    $theme_url = '/wp-content/themes/ness';
    
    // Prevent caching during development with timestamp
    $ver = '1.1'; 
    
    echo <<<HTML
    <!-- NESS Modern CSS -->
    <link rel="stylesheet" type="text/css" href="{$theme_url}/common/ness-modern.css?v={$ver}">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    
    <!-- NESS Popup Logic -->
    <script src="{$theme_url}/common/popup.js?v={$ver}"></script>
HTML;
}
?>