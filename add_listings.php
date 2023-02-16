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
        <a class="btn btn" href="home.php"> Home </a>
        <a class = "btn btn" href= "map.php">Map </a>
        <a class = "btn active" href = "add_listing.php">Add a Listing!</a>
        <?php 
            if (!isset($_SESSION['user_token'])){
        ?>
            <a class = "btn btn" href = "login-user.php">Sign-in</a>
        <?php } else { ?>
            <a class = "btn btn" href= "favorites.php">Favorites </a>
            <a class = "btn btn" href = "user_profile.php">Profile</a>
            <a class = "btn btn" href = "logout-user.php">Logout </a> 
        <?php } ?>
    </div>
    <div class = "container-fluid">
        <form action="" method="POST" autocomplete = "">
            <div class ="row justify-content-center">
                <div class = "col-8 form">
                    <div class="heading"><h1 class="text-center">Add a Listing to Your Page!</h3></div>
                </div>
            </div>
            <div class="container form justify-content-center">
            <div class = "row justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Listing Name</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control" type = "text" name = "listing_name" placeholder = "Enter the name of your listing here" required>
                </div></div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Number of Bedrooms</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control" type = "number" name = "listing_beds" min="0" max = "10" placeholder="Enter the number of bedrooms here" required>
                </div></div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Number of Bathrooms</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control" type = "number" name = "listing_baths" min="0" max = "10" placeholder="Enter the number of bathrooms here" required>
                </div></div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Total Square-feet</h4>
                </div>
                <div class="col-9 form-group">
                <input class="form-control" type = "number" name = "listing_sqft" min="0" max = "10" placeholder="Enter the total square feet here" required>
                </div></div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Description</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control" type = "textarea" name = "listing_description" maxlength="1000" rows="2" placeholder = "Please describe the listing here" required>
                </div></div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Listing Type</h4>
                </div>
                <div class="col-9 form-group radio_buttons">
                    <div class="row">
                        <div class="col-2 radio">
                            <input type = "radio" name = "listing_type" id="apartment" value="apartment" required>
                            <label for="apartment">Apartment</label>
                        </div>
                        <div class="col-2 radio">
                            <input  type = "radio" name = "listing_type" id="house" value="house" required>
                            <label for="house">House</label>
                        </div>
                        <div class="col-2 radio">
                            <input  type = "radio" name = "listing_type" id="townhouse" value="townhouse" required>
                            <label for="townhouse">Townhouse</label>
                        </div>
                        <div class="col-2 radio">
                            <input  type = "radio" name = "listing_type" id="studio" value="studio" required>
                            <label for="townhouse">Studio</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Add Images</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control button" type = "file" multiple name="listing_images" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-9 form-group">
                    <input class="form-control button" type = "submit" name="submit" Value="Add the listing!">
                </div>
            </div>
        </form>
        <!-- <div class = "row justify-content-center">
        </div>
            <div class = "col-5 form">
                <div class="form-group">
                    <input class="form-control" type = "text" name = "listing_name" placeholder = "Enter the name of your listing here" required>
                </div>
                <div class="form-group">
                    <input class="form-control" type = "text" name = "listing_beds" placeholder = "Enter the number of bedrooms here" required>
                </div>
                <div class="form-group">
                    <input class="form-control" type = "text" name = "listing_bath" placeholder = "Enter the number of bathrooms here" required>
                </div>
                <div class="form-group">
                    <input class="form-control" type = "text" name = "listing_sqft" placeholder = "Enter the total square feet here" required>
                </div>
                <div class="form-group">
                    <input class="form-control" type = "text" name = "listing_description" placeholder = "Please describe the listing here" required>
                </div>
                <div class="form-group">
                    <input class="form-control" type = "text" name = "listing_type" placeholder = "Apartment / House / Townhouse etc.." required>
                </div>
            </div>
            </div>
        </div> -->
    </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>