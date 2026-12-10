<?php

function loadUsers($conn){

    $sql = "SELECT * FROM user;";
    $stmt = mysqli_stmt_init($conn);

    //handle possible errors

    if(!mysqli_stmt_prepare($stmt, $sql)){
        header("location: ../users.php");
        exit();

    }

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}


function loadUser($conn, $userId){
        $sql = "SELECT * FROM user WHERE user_id = ?";
        $stmt = mysqli_stmt_init($conn);


  if(!mysqli_stmt_prepare($stmt, $sql)){
        header("location: ../users.php");
        exit();

    }

    mysqli_stmt_bind_param($stmt, "s", $userId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if($row = mysqli_fetch_assoc($result))
        return $row;
    else
        return false;

}


function registerUser($conn, $username, $firstName, $lastName, $dob, $email, $password){

    $sql = "INSERT INTO user (username, firstName, lastName, dob, email, password, userTypeId) VALUES (?, ?, ?, ?, ?, ?, 2);";
    $stmt = mysqli_stmt_init($conn);

    if(!mysqli_stmt_prepare($stmt, $sql)){
        return false;
    }

    // if no date was picked, save it as NULL
    if($dob == ""){
        $dob = null;
    }

    // never save the real password, save a hashed one
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    mysqli_stmt_bind_param($stmt, "ssssss", $username, $firstName, $lastName, $dob, $email, $hashedPassword);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return true;
}

?>