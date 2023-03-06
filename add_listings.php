<?php
require_once "user_data.php";
require_once "config.php"; 
ini_set('display_errors', 1);
$user_fname = $_SESSION['user_fname'];
$user_profile = $_SESSION['profile_url'];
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
    <div class = "container-fluid mt-5">
        <div class ="row justify-content-center mt-4">
        <?php if(isset($_SESSION['user_fname'])){
                    echo '<div class = "col-8 form"><div class="welcome"><h3 class="text-center">Hello '.$user_fname.'</h3></div></div>';
        } ?> 
        </div>
        <div class ="row justify-content-center mt-4">
            <div class = "col-8 form">
                <div class="heading"><h3 class="text-center">Add a Listing to Your Page!</h3></div>
            </div>
        </div>
        <form action = "add_listing_controller.php" method = "POST" autocomplete = "" enctype="multipart/form-data">
            <div class="container form justify-content-center mt-4">
            <div class = "row justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Listing Name</h4>
                </div>
                <div class="col-9">
                    <input class="form-control" type = "text" name = "listing_name" placeholder = "Enter the name of your listing here" required>
                </div>
            </div>
            <div class = "row justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Price Per Month</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control" type = "number" name = "listing_price" placeholder = "Enter the price per month here, $ not needed" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Number of Bedrooms</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control" type = "number" name = "listing_beds" min="0" max = "10" placeholder="Enter the number of bedrooms here" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Number of Bathrooms</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control" type = "number" name = "listing_baths" min="0" max = "10" placeholder="Enter the number of bathrooms here" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Total Square-feet</h4>
                </div>
                <div class="col-9 form-group">
                <input class="form-control" type = "number" name = "listing_sqft" min="0" max = "10000" placeholder="Enter the total square feet here" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Primary Street Address</h4>
                </div>
                <div class="col-9 form-group">
                <input class="form-control" type = "text" name = "address1" placeholder="Enter primary street address here. Ex) 12345 College Ave" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Secondary Street Address</h4>
                </div>
                <div class="col-9 form-group">
                <input class="form-control" type = "text" name = "address2" placeholder="Enter secondary street address here. Ex) apt 1" required>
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
                <input class="form-control" type = "number" name = "zip" min = "0" max = "100000" placeholder="Enter Zipcode here. Ex) 12345" required>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class = "col-12 label">
                    <div class="form-control"><p class="text-center">If you would like to add your listing to the map, please add the latitute and longitude below! Follow the link below to convert your address into latitude and longitude.<a href="https://www.latlong.net/convert-address-to-lat-long.html">Click Here!</a></p></div>
                </div> 
            </div>
            <div class="row justify-content-center">
                <div class="col-3-label">
                    <h4 class="listing_desc form-control text-center">Latitude</h4>
                </div>
                <div class="col-3 form-group">
                    <input class="form-control" name = "latitude" type = "number" step=".0001" min="-90" max="90" value = "" placeholder="1.0001">
                </div>
                <div class="col-3-label">
                    <h4 class="listing_desc form-control text-center">Longitude</h4>
                </div>
                <div class="col-3 form-group">
                    <input class="form-control" name = "longitude" type = "number" step=".0001" min="-180" max="180" value = "" placeholder="1.0001">
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Description</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control" type = "textarea" name = "listing_description" maxlength="1000" rows="2" placeholder = "Please describe the listing here" required>
                </div>
            </div>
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
                            <label for="studio">Studio</label>
                        </div>
                        <div class="col-2 radio">
                            <input  type = "radio" name = "listing_type" id="condo" value="condo" required>
                            <label for="condo">Condo</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Add Home Image</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control button" type = "file" name="home_image" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-3 label">
                    <h4 class="listing_desc form-control text-center">Add Images</h4>
                </div>
                <div class="col-9 form-group">
                    <input class="form-control button" type = "file" multiple name="image[]" required>
                </div>
            </div>
            <div class = "row  justify-content-center">
                <div class="col-9 form-group">
                    <input class="form-control button" type = "submit" name="submit_listing" Value="Add the listing!">
                </div>
            </div>
        </form>
    </div></div>
    <?php
        // if(isset($_POST['submit_listing'])){
        //     //first pull user from db
        //     header("Location: home.php");
        //     $userid = $_SESSION['user_token']; 
        //     $listing_name = $_POST['listing_name'];
        //     $listing_beds = $_POST['listing_beds'];
        //     $listing_baths = $_POST['listing_baths'];
        //     $listing_sqft = $_POST['listing_sqft'];
        //     $listing_description = "<pre>".$_POST['listing_description']."</pre>";
        //     $listing_type = $_POST['listing_type'];
        //     $sql1 = "INSERT INTO listing (realtorid, listingname, bedrooms, bathrooms, squareft, description, listingtype) AS ('$userid','$listing_name','$listing_beds','$listing_baths', '$listing_sqft','$listing_description','$listing_type')";
        //     $result1 = mysqli_query($conn, $sql1);
        //     if ($result1){
        //         $select_listing = "SELECT * FROM listing WHERE realtorid='$userid'";
        //         $result2 = mysqli_query($conn, $select_listing); 
        //         if(mysqli_num_rows($result2)){
        //             $fetch_listingid = mysqli_fetch_assoc($result2);
        //             $listing_id = $fetch_listingid['id'];
        //         }
        //         $uploadFolder = 'uploads/';
        //         foreach($_FILES['images']['temp_name'] as $key =>$image){
        //             $imageTmpName = $_FILES['images']['temp_name'][$key];
        //             $imageName = $_FILES['images']['name'][$key];
        //             $result = move_uploade_file($imageTmpName, $uploadFolder.$imageName);
        //         }
        //         //save to db
        //         $sql = "INSERT INTO listing_image (listingid, image_file) AS ('$listing_id','$imageName')";
        //         $query = mysqli_query($conn, $sql); 
        //         if ($query){
        //             echo "image saved successfully";
        //         }else{
        //             echo "error in saving images";
        //             //die();
        //         }
        //         if ($result){
        //             echo '<scipt> alert ("listing images uploaded successfully!")</script>';
        //             echo '<script>window.location.href="realtor-profile.php";</script>';
        //         }
        //     }
        //     // $uploadFolder = 'uploads/';
        //     // foreach($_FILES['images']['temp_name'] as $key =>$image){
        //     //     $imageTmpName = $_FILES['images']['temp_name'][$key];
        //     //     $imageName = $_FILES['images']['name'][$key];
        //     //     $result = move_uploade_file($imageTmpName, $uploadFolder.$imageName);
        //     // }
        //     // //save to db
        //     // $sql = "INSERT INTO listing_image (image_file) AS ('$imageName')";
        //     // $query = mysqli_query($conn, $sql); 
        //     // if ($query){
        //     //     echo "image saved successfully";
        //     // }else{
        //     //     echo "error in saving images";
        //     //     die();
        //     // }
        //     // if ($result){
        //     //     echo '<scipt> alert ("listing images uploaded successfully!")</script>';
        //     //     echo '<script>window.location.href="realtor-profile.php";</script>';
        //     // }

        // }
    ?>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>