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
<body class= "body">
    <div class="navbar">
        <span class="navbar-brand mb-0 h1">B-Town Student Housing</span>
        <a class = "btn btn" href= "map.php">Map </a>
        <a class="btn btn" href="home.php"> Home </a>
        <a class = "btn btn" href = "all_listings.php">All Listings</a>
        <?php 
            if (!isset($_SESSION['user_token'])){
        ?>
            <a class = "btn btn" href = "login-user.php">Sign-in</a>
        <?php } else { ?>
            <a class = "btn btn" href= "favorites.php">Favorites </a>
            <a class = "btn active" href = "<?php echo $profile_url; ?>" >Profile</a>
            <a class = "btn btn" href = "logout-user.php">Logout </a> 
        <?php } ?>
    </div>
    <?php
            $sql="SELECT * FROM user WHERE email = '$user_email'";
            $result=mysqli_query($conn,$sql);
            if ($result){
                $assoc_user = mysqli_fetch_assoc($result);
                $userid = $assoc_user['id'];
                $sql2 = "SELECT * FROM realtor WHERE userid = '$userid'";
                $result2 = mysqli_query($conn, $sql2); 
                $u_name = $assoc_user['full_name'];
                $u_email = $assoc_user['email'];
                $u_picture = $assoc_user['picture'];
            }
        ?>
    <div class="container container2">
    <div class="row justify-content-left">
        <p class="realtor_title"> Realtor Dashboard</p>
    </div>
    <div class="row justify-content-left">
        <p class="realtor_title2"> My Listings </p>
    </div>
        <div class="realtor_container">
            <div class="realtor_text">
                <div class="row">
                    <div class="column">
                        <img class="realtor_image" src= "<?php echo $u_picture ?> " alt="user image">
                        <p class="realtor_name"> <?php echo $u_name ?> </p>
                        <p class="realtor_email"> <?php echo $u_email ?> </p>
                    </div>
                </div>
                <div class="button_container">
                    <p><a type="button" class="user_button" href="edit-profile.php"> Edit or Delete Profile </a></p>
                </div>
            </div>
        </div>
    </div>
     
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>