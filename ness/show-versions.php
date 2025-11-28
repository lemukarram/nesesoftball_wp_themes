<!DOCTYPE html>
<!-- 
  to run locally: http://localhost/wordpress/themes/ness/show-versions.php
  to run on iPage: http://www.neseniorsoftball.com/ness/wp-content/themes/ness/show-versions.php
-->
<html>
    <head>
        <title>Show Versions</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <div>
            <?php
                
                    require('../../../wp-load.php');        
                
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                // DB_ values come from wp-config.php
                $dbc = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
                $mySqlVersion = mysqli_get_server_info($dbc);
            ?>
            <p>Host: <?php echo gethostname(); ?></p>
            <ul>
                <li><p>PHP version: <?php echo phpversion(); ?></p></li>
                <li><p>MySQL version: <?php echo $mySqlVersion; ?></p></li>
                <li><p>WordPress version: <?php echo $wp_version; ?></p></li>
            </ul>
        </div>
    </body>
</html>
