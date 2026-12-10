<?php

    // Database

    /* 
    
    The following are the sesrver and database details. By default, Database Username is 'Root'. ></details>
    */

 $serverName = "localhost";
 $dbName = "2026-1stphpproject1";
 $dbUsername = "root";
$dbPassword = "";

// This creates a connection to the database using the above config values
$conn = mysqli_connect($serverName,$dbUsername, $dbPassword, $dbName);


//The Following shows an error if there is one (connection could not be opened)
if(!$conn) {

}







?>