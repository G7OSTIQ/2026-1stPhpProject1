<?php

require = $_SERVER['DOCUMENT_ROOT']

//require_once "./dbh.php";
//require_once "../functions.php";

$users = loadUsers($conn);

//foreach($users)

while($row = mysqli_fetch_assoc($users)){

    print_r($row);
    $userId = $row["id"];
    $username = $row["username"];
    $firstName = $row["firstname"];
    $lastname = $row["lastname"];
    $dob = $row["dob"];
    $email = $row["email"];
    $password = $row["password"];
    $profilePicture = $row["profilePicture"];
    $userTypeid = $row["userTypeid"];

    //echo "<div><h3>"{$username}</h3></div>


    echo

    <?php include "templates/userCard.php"; ?>


    

    //hwmake a form for users
 }

?>