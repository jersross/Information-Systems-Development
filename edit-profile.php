<?php
require_once "user_data.php";
require_once "config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href = "css/styles.css"> 
    <link rel="stylesheet" href = "https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <title>B-Town Student Housing Home Page</title>
</head>
<body class="body">
    <div class="navbar">
        <span class="navbar-brand mb-0 h1">B-Town Student Housing</span>
        <a class = "btn btn" href= "map.php">Map </a>
        <a class="btn btn" href="home.php"> Home </a>
        <?php 
            if (!isset($_SESSION['user_token'])){
        ?>
            <a class = "btn btn" href = "login-user.php">Login</a>
            <a class = "btn btn" href = "register-user.php">Register Here!</a>
        <?php } else { ?>
            <a class = "btn btn" href= "favorites.php">Favorites </a>
            <a class = "btn btn" href = "<?php echo $profile_url; ?>" >Profile</a>
            <a class = "btn btn" href = "logout-user.php">Logout </a> 
        <?php } ?>
    </div>
    <div class="container container1">
        <div class="form_container">
            <form action="" method="POST">
                <div class="profile_row">
                    <p> <a class="profile_text"> First Name: </a><input type="text" name="user_name" required></p>
                </div>
                <div class="profile_row">
                    <p> <a class="profile_text"> Last Name: </a><input type="text" name="user_name" required></p>
                </div>
                <div class="profile_row">
                    <p><a class="profile_text"> Phone Number: </a><input type="text" name="user_phonenumber" required></p>
                </div>
                <div class="profile_row">
                    <p> <a class="profile_text"> Email: </a><input type="text" name="user_email" required></p>
                </div>
                <div class="profile_row">
                    <p> <a class="profile_text"> Gender: </a><input type="text" name="user_gender" required></p>
                </div>
                <div class="profile_row">
                    <button type=button class="profile_button">
                        <input class="profile_button" type="submit" value="Confirm Changes"><br>
                    </button>
                </div>
            </form>
        </div>
        <div class="image_container">
            <img class="ProfilePicture" src="img/DefaultPicture.jpeg" alt="ProfilePicture">
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>