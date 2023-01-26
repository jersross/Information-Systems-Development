<?php
require_once "user_data.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="css/styles.css">
    <script src="//netdna.bootstrapcdn.com/bootstrap/3.0.0/js/bootstrap.min.js"></script>
	<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	<script src="https://accounts.google.com/gsi/client" async defer></script>
	<meta name="google-signin-client_id" content="GOOGLE_SIGNIN_CLIENT_ID" >
    <title>Login Page</title>
</head>
<body class= "body">
    <div class="navbar">
        <span class="navbar-brand mb-0 h1">B-Town Student Housing</span>
        <a class = "btn btn" href= "map.php">Map </a>
        <a class="btn btn" href="home.php"> Home </a>
        <?php 
            if (!isset($_SESSION['userid'])){
        ?>
            <a class = "btn" href = "login-user.php">Login</a>
            <a class = "btn active" href = "register-user.php">Register Here!</a>
        <?php } else { ?>
            <a class = "btn btn" href= "favorites.php">Favorites </a>
            <a class = "btn" href = "user_profile.php">Profile</a>
            <a class = "btn btn" href = "logout-user.php">Logout </a> 
        <?php } ?>
    </div>
    <div class="container-fluid container-home">
        <div class="row justify-content-center">
            <div class="col-lg-4 form login-box mx-5">
                
                <form action="login-user.php" method = "POST" autocomplete = "">
                    <h2 class = "text-center login">B-Town Student Housing</h2>
                    <h4 class = "text-center login">Register with Google</h4>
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
                    <a class="form-control button login text-center" href="register-user.php">Already a member? Login here!</a>
                    <script src="https://accounts.google.com/gsi/client" async defer></script>
                    <div id="g_id_onload"
                        data-client_id="YOUR_GOOGLE_CLIENT_ID"
                        data-login_uri="https://your.domain/your_login_endpoint"
                        data-auto_prompt="false">
                    </div>
                    <div class="g_id_signin login"
                        data-type="standard"
                        data-size="large"
                        data-theme="outline"
                        data-text="sign_in_with"
                        data-shape="rectangular"
                        data-logo_alignment="left">
                    </div>
            </div>
        </div>
    </div>
</body>
</html>