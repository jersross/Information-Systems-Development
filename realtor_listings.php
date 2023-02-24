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
        <a class = "btn active" href = "realtor_listings.php">Your Listings</a>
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
    <?php 
        $sql_user = "SELECT * FROM user WHERE email='$user_email'";
        $user_query = mysqli_query($conn, $sql_user);
        $user_assoc = mysqli_fetch_assoc($user_query);
        $user_id = $user_assoc(['id']);
        $sql_r_listings = "SELECT * FROM listing WHERE realtorid='$user_id'"; 
        $r_listing_query = mysqli_query($conn, $sql_r_listings);
        if (mysqli_num_rows($r_listing_query)>0 ){
            while($row = mysqli_fetch_assoc($r_listing_query)){
                $r_listing_id = $row["id"];
                $r_realtor_id = $row['realtorid'];
                $r_listing_name = $row['listingname'];
                $r_listing_price = $row['price'];
                $r_listing_bedrooms = $row['bedrooms'];
                $r_listing_bathrooms = $row['bathrooms'];
                $r_listing_squareft = $row['squareft'];
                $r_listing_description = $row['description'];
                $r_listing_address1 = $row['address1'];
                $r_listing_address2 = $row['address2'];
                $r_listing_state = $row['state'];
                $r_listing_city = $row['city'];
                $r_listing_zip = $row['zip'];
                $r_listing_type = $row['listingtype'];
                $r_sql_images = "SELECT image_file FROM listing_image WHERE listingid = '$r_listing_id'";
                $r_img_result = mysqli_query($conn, $r_sql_images);
                if (mysqli_num_rows($r_img_result)>0){
                    $r_fetch_img = mysqli_fetch_object($conn, $r_img_result);
                    $r_home_picture = $r_fetch_img["image_file"][0];
                }?>
                <div class="container form justify-content-center mt-4">
                        <div class="d-flex flex-row">
                            <div class="col-11 p-2 form-control ml-0"><div class="align-middle"><h1 class="text-center"><?php echo $r_listing_name;?></h1></div></div>
                            <div class="col-1 p-2 form-control ml-1"><img class="img-fluid" src="images/favorite.png"></div>
                        </div>
                        <div class="row justify-content-center">
                            <div class="col-5 mr-4 align-left">
                                <div class="form-control d-flex"><a href="individual-listing.php?image=<?php echo $r_listing_id;?>"><img class="img-fluid" src="<?php echo('uploads/'.$r_home_picture);?>"alt="home picture"></a></div>
                            </div>
                            <div class="col-6 ml-5">
                                <div class = "row">
                                    <div class="form-control d-flex">
                                        <h1 class="text-center">$<?php echo $r_listing_price;?></h1>
                                    </div>
                                </div>
                                <div class = "row">
                                    <div class="form-control d-flex">
                                        <h4 class="text-center"><?php echo $r_listing_bedrooms;?> Bedroom Apartment</h4>
                                    </div>
                                </div>
                                <div class = "row">
                                    <div class="form-control d-flex">
                                        <p class="text-center"><?php echo $r_listing_description;?></p>
                                    </div>
                                </div>
                                <div class="row"> 
                                    <a href="individual-listing.php?name=<?php echo $r_listing_id;?>" class ="form-control button"><h4 class="text-center">View this listing!</h4></a>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php }?>
        <?php }?>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>