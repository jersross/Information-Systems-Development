<?php require_once "user_data.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="css/styles.css">
    <title>Login Page</title>
</head>
<body class= "body">
    <div class="navbar">
        <span class="navbar-brand mb-0 h1">B-town Student Housing</span>
        <a class="btn btn" href="home.php"> Home </a>
        <a class = "btn btn" href= "map.php">Map </a>
        <?php 
            if (!isset($_SESSION['userid'])){
        ?>
            <a class = "btn active" href = "login-user.php">Login</a>
            <a class = "btn btn" href = "register-user.php">Register Here!</a>
        <?php } else { ?>
            <a class = "btn btn" href= "favorites.php">Favorites </a>
            <a class = "btn" href = "user_profile.php">Profile</a>
            <a class = "btn btn" href = "logout-user.php">Logout </a> 
        <?php } ?>
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 form login-form">
                <form action="login-user.php" method = "POST" autocomplete = "">
                    <h2 class = "text-center">Login Form </h2>
                    <p class = "text-center"> Login with your email and password! </p>
                    <?php
                    if (count($errors) > 0){
                        ?>
                        <div class = "alert alert-danger text-center">
                            <?php
                            foreach($errors as $error){
                                echo $error;
                            }
                            ?>
                        </div>
                        <?php
                    }
                    ?>
                    <div class = "form-group">
                        <input class = "form-control" type = "email" name = "email" placeholder = "Email Address" required value = "<?php echo $email ?>">
                    </div>
                    <div class = "form-group">
                        <input class="form-control" type="password" name = "password" placeholder = "Password" required>
                    </div>
                    <div class="form-group">
                        <input class = "form-control button" type = "submit" name = "login" value = "Login">
                    </div>
                    <div class="link login-link text-center">Not a member yet? Signup! <a href="home.php">Signup now</a></div>
            </div>
        </div>
    </div>
</body>
</html>