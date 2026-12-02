<?php include 'templates/header.php'; ?>

<form id="registrationForm" action="" method="">
    <div class="container border rounded-5 mt-8 px-8 main">
        <div class="row my-5">
            <div class="col d-flex justify-content-center">
                <h1>Registration Form</h1>
            </div>
        </div>
        
        <div class="row my-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="username">Username:</label>
            </div>
            <div class="col-9 form-field">
                <input type="text" id="username" name="username" placeholder="joeborg" class="form-control rounded-3">
            </div>
        </div>

        <div class="row my-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="firstName">Name:</label>
            </div>
            <div class="col-9 form-field">
                <input type="text" id="firstName" name="firstName" placeholder="Joe" class="form-control rounded-3">
            </div>
        </div>

        <div class="row my-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="lastName">Surname:</label>
            </div>
            <div class="col-9 form-field">
                <input type="text" id="lastName" name="lastName" placeholder="Borg" class="form-control rounded-3">
            </div>
        </div>

        <div class="row my-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="dob">Date of Birth:</label>
            </div>
            <div class="col-9 form-field">
                <input type="date" id="dob" name="dob" placeholder="Borg" class="form-control rounded-3">
            </div>
        </div>

        <div class="row my-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="email">Email:</label>
            </div>
            <div class="col-9 form-field">
                <input type="email" id="email" name="email" placeholder="joeborg@gmail.com" class="form-control rounded-3">
            </div>
        </div>

        <div class="row my-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="password">Password:</label>
            </div>
            <div class="col-9 form-field">
                <input type="password" id="password" name="password" class="form-control rounded-3">
            </div>
        </div>

        <div class="row my-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="confirmPassword">Confirm Password:</label>
            </div>
            <div class="col-9 form-field">
                <input type="password" id="confirmPassword" name="confirmPassword" class="form-control rounded-3">
            </div>
        </div>

        <div class="row my-5">
            <div class="col d-flex justify-content-center">
                <button type="submit" class="btn-solid theme-danger">Submit</button>
            </div>
        </div>

        <!-- To add an error div here --> 

    </div>
</form>

<?php include 'templates/footer.php'; ?>