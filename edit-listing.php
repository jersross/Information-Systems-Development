<?php
require_once "user_data.php";
require_once "config.php";
$listing_id = $_GET['name'];
//echo $listing_id;
//echo $main_realtor_id;
//echo $MAIN_userid;
$sql = "SELECT * FROM listing WHERE id = '$listing_id'";
$result = mysqli_query($conn, $sql);
//setting listing variables
if ($result){
    $fetch = mysqli_fetch_assoc($result);
    $realtor_id = $fetch['realtorid'];
    $listing_name = $fetch['listingname'];
    //echo $listing_name; 
    $listing_price = $fetch['price'];
    $listing_bedrooms = $fetch['bedrooms'];
    $listing_bathrooms = $fetch['bathrooms'];
    $listing_squareft = $fetch['squareft'];
    $listing_description = $fetch['description'];
    //str($listing_description); 
    //strip_tags($listing_description);
    $listing_address1 = $fetch['address1'];
    $listing_address2 = $fetch['address2'];
    $listing_state = $fetch['state'];
    $listing_city = $fetch['city'];
    $listing_zip = $fetch['zip'];
    $listing_type = $fetch['listingtype'];
    $sql_img = "SELECT * FROM listing_image WHERE listingid = '$listing_id'";
    $img_result = mysqli_query($conn, $sql_img); 
    if (mysqli_num_rows($img_result)>0){
        $fetch_img = mysqli_fetch_assoc($img_result);
        $home_picture = $fetch_img['image_file']; 
    }
}
//echo $realtor_id;  
//note to self: may have to make add more picture, delete pictures, change home_image pages.A "view image" page tied to the realtor id that would allow the realtor to delete specific images may work.  
//for note, ignore the picture aspect since they are not working anyways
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
        <a class = "btn" href = "off-campus.php">Off-Campus Listings</a>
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
    <div class ="row justify-content-center mt-4">
            <div class = "col-8 form">
                <div class="heading"><h3 class="text-center">Edit your listing!</h3></div>
            </div>
        </div>
        <form action = "edit_listing_controller.php" method = "POST" autocomplete = "" enctype="multipart/form-data">
            <input type="hidden" name = "listing_id" value="<?php echo $listing_id;?>">
            <div class="container form justify-content-center mt-4">
            <div class = "row justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Listing Name</h4>
                </div>
                <div class="col-9">
                    <input class="form-control" type = "text" name = "listing_name" placeholder = "Enter the name of your listing here" value="<?php echo $listing_name;?>" required>
                </div>
            </div>
            <div class = "row justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Price Per Month</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control" type = "number" name = "listing_price" placeholder = "Enter the price per month here, $ not needed" value="<?php echo $listing_price;?>" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Number of Bedrooms</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control" type = "number" name = "listing_beds" min="0" max = "10" placeholder="Enter the number of bedrooms here" value="<?php echo $listing_bedrooms;?>" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Number of Bathrooms</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control" type = "number" name = "listing_baths" min="0" max = "10" placeholder="Enter the number of bathrooms here" value="<?php echo $listing_bathrooms;?>" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Total Square-feet</h4>
                </div>
                <div class="col-9 form-group">
                <input class="form-control" type = "number" name = "listing_sqft" min="0" max = "10000" placeholder="Enter the total square feet here" value="<?php echo $listing_squareft;?>" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Primary Street Address</h4>
                </div>
                <div class="col-9 form-group">
                <input class="form-control" type = "text" name = "address1" placeholder="Enter primary street address here. Ex) 12345 College Ave" value="<?php echo $listing_address1;?>" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Secondary Street Address</h4>
                </div>
                <div class="col-9 form-group">
                <input class="form-control" type = "text" name = "address2" placeholder="Enter secondary street address here. Ex) apt 1" value="<?php echo $listing_address2;?>">
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">State</h4>
                </div>
                <div class="col-9">
                    <div class="form-control">Indiana</div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">City</h4>
                </div>
                <div class="col-9">
                    <div class="form-control">Bloomington</div>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Zip</h4>
                </div>
                <div class="col-9 form-group">
                <input class="form-control" type = "number" name = "zip" min = "0" max = "100000" placeholder="Enter Zipcode here. Ex) 12345" value="<?php echo $listing_zip;?>" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Description</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control" type = "textarea" name = "listing_description" maxlength="1000" rows="2" placeholder = "Please describe the listing here" value="<?php echo strip_tags($listing_description);?>" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Listing Type</h4>
                </div>
                <div class="col-9 form-group radio_buttons">
                    <div class="row">
                        <div class="col-2 radio">
                            <input type = "radio" name = "listing_type" id="apartment" value="apartment"  required
                            <?php
                                if($listing_type == "apartment"){
                                    echo "checked";
                                }
                            ?>
                            >
                            <label for="apartment">Apartment</label>
                        </div>
                        <div class="col-2 radio">
                            <input  type = "radio" name = "listing_type" id="house" value="house" required
                            <?php
                                if($listing_type == "house"){
                                    echo "checked";
                                }
                            ?>
                            >
                            <label for="house">House</label>
                        </div>
                        <div class="col-2 radio">
                            <input  type = "radio" name = "listing_type" id="townhouse" value="townhouse" required
                            <?php
                                if($listing_type == "townhouse"){
                                    echo "checked";
                                }
                            ?>
                            >
                            <label for="townhouse">Townhouse</label>
                        </div>
                        <div class="col-2 radio">
                            <input  type = "radio" name = "listing_type" id="studio" value="studio" required
                            <?php
                                if($listing_type == "studio"){
                                    echo "checked";
                                }
                            ?>
                            >
                            <label for="studio">Studio</label>
                        </div>
                        <div class="col-2 radio">
                            <input  type = "radio" name = "listing_type" id="condo" value="condo" required
                            <?php
                                if($listing_type == "condo"){
                                    echo "checked";
                                }
                            ?>
                            >
                            <label for="condo">Condo</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class = "row justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Add Home Image</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control button" type = "file" name="home_image" value="<?php echo $home_picture;?>" required>
                </div>
            </div>
            <div class = "row justify-content-center">
                <div class="col-9 form-group">
                    <input class="form-control button" type = "submit" name="edit_listing" Value="Edit this listing!">
                </div>
            </div>
            <div class = "row justify-content-center">
                <div class = "col-4">
                    <a href="delete-listing.php?name=<?php echo $listing_id;?>" class="form-control button"><h4 class="form-control text-center">Delete Listing</h4></a>
                </div>
                <div class ="col-1"></div>
                <div class = "col-4">
                    <a href="delete-listing.php?name=<?php echo $listing_id;?>" class="form-control button"><p class="form-control text-center">Delete Listing</></a>
                </div>
            </div>
        </form>
    </div></div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>