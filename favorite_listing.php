<?php
ini_set('display_errors', 1);
require_once 'user_data.php';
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
        <a class="btn btn" href="home.php"> Home </a>
        <a class = "btn btn" href= "map.php">Map </a>
        <a class = "btn active" href = "add_listing.php">Add a Listing!</a>
        <?php 
            if (!isset($_SESSION['user_token'])){
        ?>
            <a class = "btn btn" href = "login-user.php">Sign-in</a>
        <?php } else { ?>
            <a class = "btn btn" href= "favorites.php">Favorites </a>
            <a class = "btn btn" href = "<?php echo $profile_url; ?>" >Profile</a>
            <a class = "btn btn" href = "logout-user.php">Logout </a> 
        <?php } ?>
    </div>
<?php

if(isset($_SESSION['favorite'])){
    $userid = $_POST['realtor_id'];
    $r_company = $_POST['realtor_company'];
    $r_address = $_POST['realtor_primary'];
    $r_address2 = $_POST['realtor_secondary'];
    $r_city = $_POST['realtor_city'];
    $r_state = $_POST['realtor_state'];
    $r_zip = $_POST['realtor_zip'];
    $r_phone = $_POST['realtor_phone'];
    $update_realtor ="UPDATE realtor SET p_address='$r_address', s_address='$r_address2', city='$r_city', state='$r_state', zip='$r_zip', phone='$r_phone', company='$r_company' WHERE userid='$userid'";
    $result=mysqli_query($conn, $update_realtor);
    echo "Your profile has been edited";
    header("Location:realtor-profile.php");
}


 










?>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>