<?php

/* 
 * Created: 6 Mar 2018, C. Cantoya 
 * Functions common to assignment scripts
 * 
 * WARNING: On laptop and newer iMac, I would get this error: 
 * 
 *      Warning: mysqli_connect(): (HY000/2002): No such file or directory in...
 * 
 * So I have to use the numeric version of DB_HOST rather than 'localhost'
 * 
 */

function createDatabaseConnection() {
    
    if ($_SERVER['SERVER_NAME'] === 'localhost') {
//      define('DB_HOST', 'localhost');
        define('DB_HOST', '127.0.0.1');
        define('DB_USER', 'nss_code');
        define('DB_PASSWORD', 'myNSS4lief');
        define('DB_NAME', 'my-nss');
    } else {
        define('DB_HOST', 'neseniorsoftballcom.ipagemysql.com');
        define('DB_USER', 'neseenior');
        define('DB_PASSWORD', '3strikes');
        define('DB_NAME', 'nesenior');
    }

    $dbc = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    if (!$dbc) {
        echo "Error: Unable to connect to MySQL " . DB_HOST . "<br>";
        if (mysqli_connect_errno() == 2002) {
            echo "<em>Please insure the MySQL server instance is running<em><br>";
        } else {
            echo "Debugging errno: " . mysqli_connect_errno() . "<br>";
            echo "Debugging error: " . mysqli_connect_error() . "<br>";
        }
        exit(mysqli_connect_errno());
    }
    return $dbc;
}

/**
 * 
 * @param type $fileName
 */
function readEntireCSV($fileName) {
    $row = 1;
    if (($handle = fopen($fileName, "r")) !== FALSE) {
        $lines = NULL;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $row++;
            $lines[] = $data;
        }
        fclose($handle);
//      var_dump($lines);
        return $lines;
    } else {
        exit("$fileName as not found.");
    }
}

function extractFileName() {
    define('FILENAME', 'fileName');
    // Expecting http://example.com/<load program>.php?fileName="<file name>"
    $name = htmlspecialchars($_GET[FILENAME]);
    if (empty($name)) {
        return NULL;
    } else {
        return $name;
    }
}

function findPlayerId($dbc, $lastName, $firstName) {
    $select = "
        SELECT p.player_id
        FROM ness_players p";
    $where = "
        WHERE name_last = '$lastName' ";
    if (!empty($firstName)) {
        $where = $where . "AND name_first LIKE '$firstName%' "; 
    }

    $SQL = "$select $where";
//  echo("SQL = '$SQL'<br>");
    $result = mysqli_query($dbc, $SQL); 
    if (!$result) {
        echo("SELECT player_id error: " . mysqli_error($dbc));
    }
    if (mysqli_num_rows($result) > 1) {
        echo("ERROR: Multiple rows found for this name: $lastName $firstName<br>");
        return NULL;
    } else {
        $row = mysqli_fetch_assoc($result);
        return $row['player_id'];        
    }
}
