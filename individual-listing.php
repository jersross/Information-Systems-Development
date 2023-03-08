<?php
require_once "user_data.php";
require_once "config.php";
$listing_id = $_GET['name'];
//echo $main_realtor_id;
//echo $MAIN_userid;
$sql = "SELECT * FROM listing WHERE id = '$listing_id'";
$result = mysqli_query($conn,$sql);
//setting listing variables
if ($result){
    $fetch = mysqli_fetch_assoc($result);
    $realtor_id = $fetch['realtorid'];
    $listing_name = $fetch['listingname'];
    $listing_price = $fetch['price'];
    $listing_bedrooms = $fetch['bedrooms'];
    $listing_bathrooms = $fetch['bathrooms'];
    $listing_squareft = $fetch['squareft'];
    $listing_description = $fetch['description'];
    $listing_address1 = $fetch['address1'];
    $listing_address2 = $fetch['address2'];
    $listing_state = $fetch['state'];
    $listing_city = $fetch['city'];
    $listing_zip = $fetch['zip'];
    $listing_type = $fetch['listingtype'];
    $sql_img = "SELECT * FROM listing_image WHERE listingid = '$listing_id'";
    $img_result = mysqli_query($conn,$sql_img); 
    if (mysqli_num_rows($img_result)>0){
        $fetch_img = mysqli_fetch_assoc($img_result);
        $home_picture = $fetch_img['home_image']; 
    }
}
//echo $realtor_id;  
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
    <div class="container-fluid mt-5">
        <div class="row justify-content-center">
            <div class = "col-8 form">
                <div class="welcome">
                    <h1 class="text-center"><?php echo $listing_name;?></h1>
                </div>
            </div>
        </div>
        <div class="row justify-content-center mt-4">
            <div class="col-6 form mx-4">
                <div class="form-control"><img class="img-fluid" src = "<?php echo 'uploads/'.$home_picture;?>"></div>
            </div>
            <div class ="col-5 form mx-3">
                <div class = "row form-control ml-0">
                    <h4 class = "text-center"><?php echo $listing_bedrooms ;?> Bedroom(s)</h4>
                </div>
                <div class = "row form-control ml-0">
                    <h4 class = "text-center"><?php echo $listing_bathrooms ;?> Bathroom(s)</h4>
                </div>
                <div class ="row form-control ml-0">
                    <h4 class = "text-center"><?php echo $listing_squareft ;?> Square Feet</h4>
                </div>
                <div class = "row form-control ml-0">
                    <h4 class = "text-center">Type: <?php echo $listing_type ;?></h4>
                </div>
                <div class = "row form-control ml-0">
                    <p class = "text-center"><?php echo $listing_description ;?></p>
                </div>
                <div class = "row form-control ml-0">
                    <h4 class = "text-center"><?php echo $listing_address1.' '.$listing_city.', '.$listing_state.', '.$listing_zip ;?></h4>
                </div>
            </div>
        </div>
        <div class = "row justify-content-center mt-4">
            <div class="col-10 form">
                <a href = "view-images.php?name=<?php echo$listing_id;?>" class = "form-control button"><h2 class="text-center">View More Images Here!</h2></a>
            </div>
        </div>
        <?php
            if(isset($main_realtor_id) and $main_realtor_id==$realtor_id){?>
                <div class = "row justify-content-center mt-4">
                    <div class="col-4 form">
                        <a href="edit-listing.php?name=<?php echo $listing_id;?>" class="form-control button"><h2 class="text-center">Edit Listing</h2></a>
                    </div>
                    <div class = "col-2"></div>
                    <div class = "col-4 form">
                        <a href="delete-listing.php?name=<?php echo $listing_id;?>" class="form-control button"><h2 class="text-center">Delete Listing</h2></a>
                    </div>
                </div>
                <div class = "row justify-content-center mt-4">
                    <div class="col-4 form">
                        <a href="edit-pictures.php?name=<?php echo $listing_id;?>" class="form-control button"><h2 class="text-center">Add Pictures</h2></a>
                    </div>
                    <div class="col-2"></div>
                    <div class="col-4 form">
                        <a href="delete-pictures.php?name=<?php echo $listing_id;?>" class="form-control button"><h2 class="text-center">Delete Pictures</h2></a>
                    </div>
                
            <?php }?>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>


