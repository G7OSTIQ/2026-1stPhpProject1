<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1st PHP Project | Home </title>

    <meta http-equiv="cache-control" content="max-age=0" />
    <meta http-equiv="cache-control" content="no-cache" />
    <meta http-equiv="expires" content="0" />
    <meta http-equiv="expires" content="Tue, 01 Jan 1980 1:00:00 GMT" />
    <meta http-equiv="pragma" content="no-cache" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <div class="row">
        <div class="col-6">
            <div class="card" >
                <?php if($image !== ""){?>
            <img src="<?php include $profilePicture; ?>" alt="User Image">
            <?php }?>
            <div class="card-body">
                <h4 class="card-title"><?php include $firstname. " ".$lastname?></h4>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><?php include $dob; ?></li>
                <li class="list-group-item"><?php include $email; ?></li>
                <li class="list-group-item"><?php include $dob; ?></li>
                <li class="list-group-item d-flex"><?php include $userTypeid; ?></li>
                <<li class="list-group-item"><?php echo "25-12-2003" ?></li>
            </ul>
            </div>
        </div>
    </div>
    </div>
</body>

<div><h3><?php include $username</h3></div>



<?php include "templates/footer.php"; ?>

<?php include 'includes/users/users.php'; ?>

