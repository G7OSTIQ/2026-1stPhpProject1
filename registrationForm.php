<?php

require_once 'includes/dbh.php';
require_once 'includes/functions.php';

$error = "";

// this only runs when the Submit button is pressed
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = $_POST["username"];
    $firstName = $_POST["name"];
    $lastName = $_POST["surname"];
    $dob = $_POST["date"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["conformpassword"];

    if($username == "" || $firstName == "" || $lastName == "" || $email == "" || $password == ""){
        $error = "Please fill in all the fields.";
    }
    else if($password != $confirmPassword){
        $error = "The passwords do not match.";
    }
    else{
        try{
            registerUser($conn, $username, $firstName, $lastName, $dob, $email, $password);

            // go to the users page to see the new user
            header("location: includes/users.php");
            exit();
        }
        catch(mysqli_sql_exception $e){
            $error = "That username or email is already taken.";
        }
    }
}

?>

<?php include 'templates/header.php'; ?>

<form action="registrationForm.php" method="POST">
    <div class="container border border-warning rounded-5 mt-8">
        <div class="row my-5">
            <div class="col d-flex justify-content-center">
                <h1>
                    Registration Form
                </h1>
            </div>
        </div>
        <div class="row m-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="input-username" class="form-label">Username:</label>
            </div>
            <div class="col-9">
                <input type="text" id="input-username" name="username" placeholder="scara" class="form-control rounded-3">
            </div>
        </div>
        <div class="row m-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="input-name" class="form-label">Name:</label>
            </div>
            <div class="col-9">
                <input type="text" id="input-name" name="name" placeholder="scara" class="form-control rounded-3">
            </div>
        </div>
        <div class="row m-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="input-surname" class="form-label">Surname:</label>
            </div>
            <div class="col-9">
                <input type="text" id="input-surname" name="surname" placeholder="raiden" class="form-control rounded-3">
            </div>
        </div>
        <div class="row m-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="input-dateofdate" class="form-label">Date of Birth:</label>
            </div>
            <div class="col-9">
                 <input type="date" id="input-dateofdate" name="date" class="form-control rounded-3">
            </div>
        </div>
        <div class="row m-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="input-email" class="form-label">Email:</label>
               
            </div>
            <div class="col-9">
                 <input type="email" id="input-surname" name="email" placeholder="scara@gmail.com"class="form-control rounded-3">
            </div>
        </div>
        <div class="row m-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="input-password" class="form-label">Password:</label>
                
            </div>
            <div class="col-9">
                 <input type="text" id="input-password" name="password" class="form-control rounded-3">
            </div>
        </div>
        <div class="row m-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="input-conformpassword" class="form-label">Confirm Password:</label>
            </div>
            <div class="col-9">
                 <input type="text" id="input-conformpassword" name="conformpassword"class="form-control rounded-3">
            </div>
        </div>
        <div class="row my-5">
            <div class="col d-flex justify-content-center">
                <button type="submit" class="btn-solid theme-danger">Submit</button>
            </div>
        </div>
    </div>
</form>



<?php include 'templates/footer.php'; ?>