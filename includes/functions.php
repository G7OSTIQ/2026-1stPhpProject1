<?php

functions loadUsers($conn){

    $sql = "SELECT * FROM user;";
    $stmt = mysqli_stmt_init($conn);

    //handle possible errors

    if(!mysqli_stmt_prepare($stmt, $sql));{
        header("location: ../users.php");
        exit();

    }

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}


functions loadUsers($conn, $userId){
        $sql = "SELECT * FROM user WHERE user_id = ?";
        $stmt = mysqli_stmt_init($conn);
        
  }

  if(!mysqli_stmt_prepare($stmt, $sql));{
        header("location: ../users.php");
        exit();

    }

    mysqli_stmt_bind_param($stmt, "s", $userid);
    mysqli_stmt_execute($stmt);

    if($row = mysqli_fetch_assoc($result))
        return $row;
    else
        return false;
    


?>