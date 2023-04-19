<?php
require_once "user_data.php";
require_once "config.php";
require_once "login_check.php";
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
            <a class = "btn active" href = "edit-profile.php">Edit Profile</a>
        <?php } else { ?>
            <a class = "btn btn" href= "favorites.php">Favorites </a>
            <a class = "btn btn" href = "<?php echo $profile_url; ?>" >Profile</a>
            <a class = "btn btn" href = "logout-user.php">Logout </a> 
        <?php } ?>
    </div>
    <div class="container container1">
        <div class="form_container">
            <form action = "" method = "POST" autocomplete="">
            <div class="container form justify-content-center">
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">First Name: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type="text" placeholder="<?php echo $user_fname; ?>" required>
                     </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Last Name: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type="text" placeholder="<?php echo $user_lname; ?>" required>
                     </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Email: </h4>
                    </div>
                    <div class="col-9">
                        <input class="form-control" type="text" placeholder="<?php echo $user_email; ?>" required>
                     </div>
                </div>
                <div class = "row  justify-content-center">
                    <div class="col-3 label">
                        <h4 class="listing_desc form-control text-center">Profile Picture</h4>
                    </div>
                    <div class="col-9 form-group">
                        <input class="form-control button" type = "file" name="image[]" required>
                    </div>
                </div>
                <div class = "row  justify-content-center">
                    <div class="col-9 form-group">
                        <input class="form-control button" type = "submit" Value="Finish Editing">
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>