<div class="col-4 mb-4">
    <div class="card">

        <?php if($profilePicture != ""){ ?>
            <img src="<?php echo $profilePicture; ?>" class="card-img-top" alt="Profile Picture">
        <?php } ?>

        <div class="card-body">
            <h4 class="card-title"><?php echo $firstName . " " . $lastName; ?></h4>
            <p class="card-text">@<?php echo $username; ?></p>
        </div>

        <ul class="list-group list-group-flush">
            <li class="list-group-item">ID: <?php echo $userId; ?></li>
            <li class="list-group-item">Email: <?php echo $email; ?></li>

            <?php if($dob != ""){ ?>
                <li class="list-group-item">Date of Birth: <?php echo $dob; ?></li>
            <?php } else { ?>
                <li class="list-group-item">Date of Birth: Not given</li> 
            <?php } ?>

            <li class="list-group-item">User Type:<?php echo $userTypeId; ?></li>
        </ul>

    </div>
</div>
