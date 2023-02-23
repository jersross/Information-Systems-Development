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
    <div class="container container2">
        <div class="row justify-content-left">
            <p class="realtor_title"> Realtor Dashboard</p>
        </div>
        <div class="row justify-content-left">
            <p class="realtor_title2"> My Listings </p>
        </div>
        <div class="listing_container">
            <div class="listing_row">
                <div class="row">
                    <img class="listing_image" src="images/DefaultPicture.jpeg" alt="listing image">
                    <div clas="column">
                        <p class="listing_price"> $1200/mo </p>
                        <p class="listing_address"> 111 E 3rd Street </a>
                        <p><a class="listing_address" href="edit-listing.php"> Click to Edit Listing </a></p>
                    </div>
                </div>
            </div>
            <div class="listing_row">
                <div class="row">
                    <img class="listing_image" src="images/DefaultPicture.jpeg" alt="listing image">
                    <div class="column">
                        <p class="listing_price"> $930/mo </p>
                        <p class="listing_address"> 111 N Jordan Ave </p>
                        <p> <a class="listing_address" href="edit-listing.php"> Click to Edit Listing </a></p>
                    </div>
                </div>
            </div>
        </div>
        <?php
            $sql="SELECT * FROM realtor WHERE userid REFERENCES user(id)";
            $result=mysqli_query($con,$sql);
        ?>
        <?php
            while($row=mysqli_fetch_array($result)){
        ?>
        <div class="realtor_container">
            <div class="realtor_text">
                <div class="row">
                    <div class="column">
                        <img class="realtor_image" src="images/DefaultPicture.jpeg" alt="realtor image">
                        <p class="realtor_name"> <?php $row['company'] ?> </p>
                        <p class="realtor_info"> <?php $row['phone'] ?> </p>
                        <p class="realtor_info"> <?php $row['email'] ?></p>
                    </div>
                </div>
        <?php } ?>
                <div class="button_container">
                    <p><a type="button" class="realtor_button" href="add_listings.php"> Add A Lisiting </a></p>
                    <p><a type="button" class="realtor_button" href="edit-realtor.php"> Edit or Delete Profile </a></p>
                </div>
            </div>
        </div>
    </div>
     
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>