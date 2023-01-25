<?php
//include config
require_once "connection.php";
// require_once "user_data.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href = "css/styles.css"> 
    <link rel="stylesheet" href = "https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <title>B-town Student Housing Home Page</title>
</head>
<body>
    <div class="navbar">
        <a class="btn active" href="home.php"> Home </a>
        <a class = "btn btn" href= "map.php">Map </a>
        <a class = "btn btn" href = "listings.php">Listings</a>
        <?php 
            if (!isset($_SESSION['userid'])){
        ?>
            <a class = "btn btn" href = "login-user.php">Login</a>
            <a class = "btn btn" href = "register.php">Register Here!</a>
        <?php } else { ?>
            <a class = "btn btn" href= "favorites.php">Favorites </a>
            <a class = "btn btn" href = "user_profile.php">Profile</a>
            <a class = "btn btn" href = "logout-user.php">Logout </a> 
        <?php } ?>
    </div>
    <div class = "Container">
        <div class = "row">
            <div class = "col-6 form">
                <form action = "home.php" method = "POST" autocomplete = "">
                    <h2 class = text-center>Off-Campus Listings!</h2>
            </div>
            <div class = "col-6 form">
                <form action = "home.php" method = "POST" autocomplete = "">
                    <h2 class = text-center>On-Campus Listings!</h2>
            </div>

            
                


</body>
</html>