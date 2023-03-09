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
        <a class = "btn active" href = "all_listings.php">On-Campus Listings</a>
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
    <div class="container-fluid mt-5">
        <div class = "row justify-content-center">
            <div class="col-8 form">
                <div class="welcome"><h1 class="text-center">All B-Town Listings</h1></div>
            </div>
        </div>
        <div class = "row justify-content-center mt-2">
            <div class = "col-sm-8 col-md-8 col-lg-9 form mx-2">
                <form action="preferences.php">
                    <label for="bedroom" style = "color: white">How many bedrooms?</label>
                    <select id="bedrooms" name="bedrooms">
                        <option value="1">1 Bed</option>
                        <option value="2">2 Bed</option>
                        <option value="3">3 Bed</option>
                        <option value="4">4 Bed</option>
                    </select>
                    <input type="submit">
                </form>
                <form action="preferences.php">
                    <label for="bath" style = "color: white">How many bathrooms?</label>
                    <select id="bathrooms" name="bathrooms">
                        <option value="1">1 bathrooms</option>
                        <option value="2">2 bathrooms</option>
                        <option value="3">3 bathrooms</option>
                        <option value="4">4 bathrooms</option>
                    </select>
                    <input type="submit">
                </form>
                <form action="preferences.php">
                    <label for="bedroom" style = "color: white" >Location</label>
                    <select id="location" name="location">
                        <option value="1">On Campus</option>
                        <option value="2">Off Campus</option>
                    </select>
                    <input type="submit">
                </form>
                <form action="preferences.php">
                    <label for="rent" style = "color: white" >Max Rent</label><br>
                    <input type="int" id="rent" name="rent"><br><br>
                    <input type="submit" value="Submit">
                </form>

            </div>
        </div>
            <!-- <div class="container form justify-content-center">
                <div class="d-flex flex-row">
                    <div class="col-11 p-2 form-control ml-0"><div class="align-middle"><h1 class="text-center">Apartment Name</h1></div></div>
                    <div class="col-1 p-2 form-control ml-1"><img class="img-fluid" src="images/favorite.png"></div>
                </div>
                <div class="row justify-content-center">
                    <div class="row">
                        <div class="col-5 ml-3">
                            <div class="form-control d-flex"><img class="img-fluid" src="images/bloomington.jpg"></div>
                        </div>
                        <div class="col-6 ml-4">
                            <div class = "row">
                                <div class="form-control d-flex">
                                    <h1 class="text-center">$1800-3400</h1>
                                </div>
                            </div>
                            <div class = "row">
                                <div class="form-control d-flex">
                                    <h4 class="text-center">2 Beds</h4>
                                </div>
                            </div>
                            <div class = "row">
                                <div class="form-control d-flex">
                                    <p class="text-center">Description of apartment goes here/ maybe description of company testing to see if this adds a new line or not</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            <?php
                $sql_listings = "SELECT * FROM listing"; 
                $listing_query = mysqli_query($conn, $sql_listings);
                if (mysqli_num_rows($listing_query)>0 ){
                    while($row = mysqli_fetch_assoc($listing_query)){
                        $listing_id = $row["id"];
                        $realtor_id = $row['realtorid'];
                        $listing_name = $row['listingname'];
                        $listing_price = $row['price'];
                        $listing_bedrooms = $row['bedrooms'];
                        $listing_bathrooms = $row['bathrooms'];
                        $listing_squareft = $row['squareft'];
                        $listing_description = $row['description'];
                        $listing_address1 = $row['address1'];
                        $listing_address2 = $row['address2'];
                        $listing_state = $row['state'];
                        $listing_city = $row['city'];
                        $listing_zip = $row['zip'];
                        $listing_type = $row['listingtype'];
                        //realtor grab
                        $sql_realtor = "SELECT * FROM user WHERE id='$realtor_id'";
                        $realtor_query = mysqli_query($conn, $sql_realtor);
                        $realtor = mysqli_fetch_assoc($realtor_query);
                        $realtor_email = $realtor['email']; 
                        //image grab
                        $sql_images = "SELECT * FROM listing_image WHERE listingid = '$listing_id'";
                        $img_result = mysqli_query($conn, $sql_images);
                        if (mysqli_num_rows($img_result)>0){
                            $fetch_img = mysqli_fetch_assoc($img_result);
                            $home_picture = $fetch_img["home_image"];
                            $change_permission = 'uploads/'.$home_picture;
                            chmod($change_permission, 0744);
                        }
                        if ($realtor_email == 'btownstudenthousing@gmail.com'){ 
                        ?>
                            <div class="container form justify-content-center mt-4">
                                <div class="d-flex flex-row">
                                    <div class="col-11 p-2 form-control ml-0"><div class="align-middle"><h1 class="text-center"><?php echo $listing_name;?></h1></div></div>
                                    <div class="col-1 p-2 form-control ml-1"><img class="img-fluid" src="images/favorite.png"></div>
                                </div>
                                <div class="row justify-content-center">
                                    <div class="col-5 mr-4 align-left">
                                        <!-- Changed name to image below -->
                                        <a href="individual-listing.php?name=<?php echo $listing_id;?>"><div class="form-control d-flex"><img class="img-fluid" src="uploads/<?php echo($home_picture);?>"alt="home picture"></div></a>
                                    </div>
                                    <div class="col-6 ml-5">
                                        <div class = "row">
                                            <div class="form-control d-flex">
                                                <h1 class="text-center">$<?php echo $listing_price;?> per month</h1>
                                            </div>
                                        </div>
                                        <div class = "row">
                                                <div class="col-5 form-control"><h4 class="text-center">Bedrooms: <?php echo $listing_bedrooms;?></h4></div>
                                                <div class="col-2"></div>
                                                <div class="col-5 form-control"><h4 class="text-center">Bathrooms: <?php echo $listing_bathrooms;?></h4></div>
                                        </div>
                                        <div class = "row">
                                            <div class="form-control d-flex">
                                                <p class="text-center"><?php echo $listing_description;?></p>
                                            </div>
                                        </div>
                                        <div class="row"> 
                                            <a href="individual-listing.php?name=<?php echo $listing_id;?>" class ="form-control button"><h4 class="text-center">View this listing!</h4></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php }?>
                <?php }?>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>