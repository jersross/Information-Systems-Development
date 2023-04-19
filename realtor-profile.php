<?php
require_once "user_data.php";
require_once "config.php";
require_once "login_check.php";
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
            <a class = "btn active" href = "<?php echo $profile_url; ?>" >Profile</a>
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
        <?php
            $sql="SELECT * FROM user WHERE email = '$user_email'";
            $result=mysqli_query($conn,$sql);
            if ($result){
                $assoc_user = mysqli_fetch_assoc($result);
                $userid = $assoc_user['id'];
                $userimage = $assoc_user['picture'];
                $sql2 = "SELECT * FROM realtor WHERE userid = '$userid'";
                $result2 = mysqli_query($conn, $sql2); 
                $assoc_realtor = mysqli_fetch_assoc($result2);
                $r_company = $assoc_realtor['company'];
                $r_address = $assoc_realtor['p_address'];
                $r_city = $assoc_realtor['city'];
                $r_state = $assoc_realtor['state'];
                $r_zip = $assoc_realtor['zip'];
                $r_phone = $assoc_realtor['phone'];
            }
        ?>
        <div class="realtor_container">
            <div class="realtor_text">
                <div class="row">
                    <div class="column">
                        <img class="realtor_image" src="<?php echo $userimage?>" alt="realtor image">
                        <p class="realtor_name"> <?php echo $r_company; ?> </p>
                        <p class="realtor_info"> <?php echo $r_address; ?> </p>
                        <p class="realtor_info"> <?php echo $r_city; ?> </p>
                        <p class="realtor_info"> <?php echo $r_state; ?> </p>
                        <p class="realtor_info"> <?php echo $r_zip; ?> </p>
                        <p class="realtor_info"> <?php echo $user_email; ?></p>
                        <svg fill="currentColor" width="16" height="16" viewBox="0 0 16 16" id="rvt-icon-check" style="width: 32px; height: 32px;"><path d="m14.914 4-9.47 9.47L1.09 8.393 2.608 7.09l2.948 3.44L13.5 2.585 14.914 4Z"></path></svg>
                    </div>
                </div>
                <div class="button_container">
                    <p><a type="button" class="realtor_button" href="add_listings.php"> Add A Listing </a></p>
                    <p><a type="button" class="realtor_button" href="edit-realtor.php"> Edit or Delete Profile </a></p>
                </div>
            </div>
        </div>
        <? 
        $sql_user = "SELECT * FROM user WHERE email='$user_email'";
        $user_query = mysqli_query($conn, $sql_user);
        $user_assoc = mysqli_fetch_assoc($user_query);
        $user_id = $user_assoc['id'];
        $sql_r_listings = "SELECT * FROM listing WHERE realtorid='$user_id'"; 
        $r_listing_query = mysqli_query($conn, $sql_r_listings);
        if (mysqli_num_rows($r_listing_query)>=0 ){
            while($row = mysqli_fetch_assoc($r_listing_query)){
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
                $sql_images = "SELECT * FROM listing_image WHERE listingid = '$listing_id'";
                $img_result = mysqli_query($conn, $sql_images);
                if (mysqli_num_rows($img_result)>0){
                    $fetch_img = mysqli_fetch_assoc($img_result);
                    $home_picture = $fetch_img["home_image"];
                }?>
                <div class="listing_container">
                    <div class="listing_row">
                        <div class="row">
                            <img class="listing_image" src="uploads/<?php echo($home_picture);?>" alt="listing image">
                            <div clas="column">
                                <p class="listing_name"><?php echo $listing_name ?></p>
                                <p class="listing_price">$<?php echo $listing_price;?>/Month</p>
                                <p class="listing_address"><?php echo $listing_address1; ?>, <?php echo $listing_city;?>, <?php echo $listing_state;?>, <?php echo $listing_zip;?></p>
                                <p class="listing_address"><?php echo $listing_type;?>, <?php echo $listing_bedrooms;?> bed, <?php echo $listing_bathrooms;?> bath, <?php echo $listing_squareft;?> sq. ft.</p>
                                <p><a class="listing_address" href="individual-listing.php?name=<?php echo $listing_id;?>"> Click to View Listing </a></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php }?>
        <?php }?>
    </div>
     
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>