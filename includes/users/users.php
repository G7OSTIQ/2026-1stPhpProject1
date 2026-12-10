<?php

require_once $_SERVER['DOCUMENT_ROOT'] . "/2026-1stPhpProject1/includes/dbh.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/2026-1stPhpProject1/includes/functions.php";

//require_once "./dbh.php";
//require_once "../functions.php";

$users = loadUsers($conn);

//foreach($users)

while($row = mysqli_fetch_assoc($users)){

    $userId = $row["id"];
    $username = $row["username"];
    $firstName = $row["firstName"];
    $lastName = $row["lastName"];
    $dob = $row["dob"];
    $email = $row["email"];
    $profilePicture = $row["profilePicture"];
    $userTypeId = $row["userTypeId"];

    //echo "<div><h3>"{$username}</h3></div>


    include $_SERVER['DOCUMENT_ROOT'] . "/2026-1stPhpProject1/templates/userCard.php";




    //hwmake a form for users
 }

?>