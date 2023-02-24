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
        <a class="btn active" href="home.php"> Home </a>
        <?php 
            if (!isset($_SESSION['user_token'])){
        ?>
            <a class = "btn btn" href = "login-user.php">Sign-in</a>
        <?php } else { ?>
            <a class = "btn btn" href= "favorites.php">Favorites</a>
            <a class = "btn btn" href = "<?php echo $profile_url; ?>" >Profile</a>
            <a class = "btn btn" href = "logout-user.php">Logout </a> 
        <?php } ?>
    </div>
    <div class = "container-fluid container-home">
        <div class = "row justify-content-center">
            <div class = "col-sm-8 col-md-8 col-lg-9 form mx-2">
                <h2 class="text-center title">B-Town Student Housing</h2>
            </div>
        </div>
        <div class = "row justify-content-center">
            <div class = "col-sm-8 col-md-8 form col-lg-4 mx-2">
                <div class = "form-control d-flex justify-content-center">
                    <a href="off-campus.php"><img class="img-fluid img-center home-images rounded" src="images/offcampus.png" alt="off-campus.php"></a>
                </div>
                <div>
                    <a class = "form-control button d-flex justify-content-center" href="off-campus.php"><h2 class = text-center>Off-Campus Listings</h2></a>
                </div>
            </div>
            <div class = "col-lg-1"></div>
            <div class = "col-sm-8 col-md-8 col-lg-4 form mx-2">
                <div class="form-control d-flex justify-content-center">
                    <a href="on-campus.php"><img class="img-fluid img-center home-images rounded" src="images/bloomington.jpg" alt="on-campus.php"></a>
                </div>
                <div> 
                    <a class = "form-control button d-flex justify-content-center" href="on-campus.php"><h2 class = text-center>On-Campus Listings</h2></a>
                </div>
            </div>
        </div>
        <div class = "row justify-content-center mt-2">
            <div class = "col-sm-8 col-md-8 col-lg-9 form mx-2">
                <a class = "form-control button d-flex justify-content-center" href="all_listings.php"><h2 class = text-center>Click here to view all listings</h2></a>
            </div>
        </div>
        <div class = "row justify-content-center mt-2">
            <div class = "col-sm-8 col-md-8 col-lg-9 form mx-2">
                <form action="/action_page.php">
                    <label for="fname">First name:</label><br>
                    <input type="text" id="fname" name="fname"><br><br>
                    <input type="submit" value="Submit">
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>