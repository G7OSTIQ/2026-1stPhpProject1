<?php

    // Database

    /* 
    
    The following are the sesrver and database details. By default, Database Username is 'Root'. ></details>
    */

 $serverName = "localhost";
 $dbName = "dbProject";
 $dbUsername = "root";
$dbPassword = "root";

// This creates a connection to the database using the above config values
$conn = mysqli_connect($serverName,$dbUsername, $dbName, $dbPassword);


//The Following shows an error if there is one (connection could not be opened)
if(!$conn) {

}







?>